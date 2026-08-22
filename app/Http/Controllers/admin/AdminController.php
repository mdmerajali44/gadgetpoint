<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $reviews = Review::query()
            ->select(['rating', 'is_approved', 'created_at'])
            ->get();

        $totalReviews = $reviews->count();
        $averageRating = round((float) $reviews->avg('rating'), 1);

        $ratingDistribution = collect(range(1, 5))
            ->map(fn (int $rating) => $reviews->where('rating', $rating)->count())
            ->values();

        $monthlyLabels = collect();
        $monthlyReviewCounts = collect();
        $monthlyAverageRatings = collect();

        for ($monthsAgo = 5; $monthsAgo >= 0; $monthsAgo--) {
            $month = now()->subMonths($monthsAgo);
            $monthlyReviews = $reviews->filter(function ($review) use ($month) {
                return $review->created_at
                    && $review->created_at->year === $month->year
                    && $review->created_at->month === $month->month;
            });

            $monthlyLabels->push($month->format('M Y'));
            $monthlyReviewCounts->push($monthlyReviews->count());
            $monthlyAverageRatings->push(round((float) $monthlyReviews->avg('rating'), 1));
        }

        $dashboardRatingData = [
            'distribution' => $ratingDistribution->values()->all(),
            'monthlyLabels' => $monthlyLabels->values()->all(),
            'monthlyReviewCounts' => $monthlyReviewCounts->values()->all(),
            'monthlyAverageRatings' => $monthlyAverageRatings->values()->all(),
        ];

        return view('admin.dashboard', compact(
            'totalReviews',
            'averageRating',
            'ratingDistribution',
            'monthlyLabels',
            'monthlyReviewCounts',
            'monthlyAverageRatings',
            'dashboardRatingData'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Category
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return view('admin.category');
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Profile
    |--------------------------------------------------------------------------
    */

    public function adminprofile()
    {
        $admin = auth('admin')->user();
        $profileStats = $this->profileStats($admin->id);

        return view('admin.profile.profile', compact('admin', 'profileStats'));
    }

    private function profileStats(int $adminId): array
    {
        $ownedProductIds = Product::query()
            ->where('admin_id', $adminId)
            ->pluck('id');

        $orderedProductIds = OrderItem::query()
            ->whereIn('product_id', $ownedProductIds)
            ->whereNotNull('product_id')
            ->distinct()
            ->pluck('product_id');

        return [
            'products' => $ownedProductIds->diff($orderedProductIds)->count(),
            'categories' => Category::query()
                ->where('admin_id', $adminId)
                ->count(),
            'orders' => OrderItem::query()
                ->whereIn('product_id', $ownedProductIds)
                ->distinct('order_id')
                ->count('order_id'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Profile
    |--------------------------------------------------------------------------
    */

    public function editProfile()
    {
        $admin = auth('admin')->user();

        return view(
            'admin.profile.edit',
            compact('admin')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */

    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();

        $isSuperAdmin =
            $admin->role === 'Super Admin';

        /*
        |--------------------------------------------------------------------------
        | Common Validation Rules
        |--------------------------------------------------------------------------
        | এই তথ্যগুলো সব Admin পরিবর্তন করতে পারবে।
        */

        $rules = [
            'full_name' => [
                'required',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'admins',
                    'username'
                )->ignore($admin->id),
            ],

            'email' => [
                'required',
                'email',
                'max:100',

                Rule::unique(
                    'admins',
                    'email'
                )->ignore($admin->id),
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'gender' => [
                'required',

                Rule::in([
                    'Male',
                    'Female',
                    'Other',
                ]),
            ],

            'date_of_birth' => [
                'nullable',
                'date',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Super Admin Validation Rules
        |--------------------------------------------------------------------------
        | Role এবং Status শুধু Super Admin পরিবর্তন করতে পারবে।
        */

        if ($isSuperAdmin) {
            $rules['role'] = [
                'required',

                Rule::in([
                    'Super Admin',
                    'Admin',
                    'Manager',
                ]),
            ];

            $rules['status'] = [
                'required',

                Rule::in([
                    'Active',
                    'Inactive',
                ]),
            ];
        }

        $validated = $request->validate($rules);

        /*
        |--------------------------------------------------------------------------
        | Protect Role and Status
        |--------------------------------------------------------------------------
        | সাধারণ Admin বা Manager browser request পরিবর্তন করে Role অথবা
        | Status পাঠালেও database-এ update হবে না।
        */

        if (!$isSuperAdmin) {
            unset(
                $validated['role'],
                $validated['status']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Profile Image Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('profile_image')) {
            $image = $request->file(
                'profile_image'
            );

            $imageName =
                time()
                . '_'
                . $image->getClientOriginalName();

            $image->move(
                public_path('uploads/admin'),
                $imageName
            );

            $validated['profile_image'] =
                $imageName;
        }

        /*
        |--------------------------------------------------------------------------
        | Update Profile
        |--------------------------------------------------------------------------
        */

        $admin->update($validated);

        return redirect()
            ->route('admin.adminprofile')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Password
    |--------------------------------------------------------------------------
    */

    public function editPassword()
    {
        return view(
            'admin.profile.change-password'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $request->validate(
            [
                'current_password' => [
                    'required',
                    'string',
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                    'different:current_password',
                ],
            ],
            [
                'current_password.required' =>
                    'Current password is required.',

                'password.required' =>
                    'New password is required.',

                'password.min' =>
                    'New password must be at least 8 characters.',

                'password.confirmed' =>
                    'New password and confirm password do not match.',

                'password.different' =>
                    'New password must be different from current password.',
            ]
        );

        $admin = auth('admin')->user();

        if (
            !Hash::check(
                $request->current_password,
                $admin->password
            )
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Current password is incorrect.'
                );
        }

        $admin->password = Hash::make(
            $request->password
        );

        $admin->save();

        return redirect()
            ->route('admin.password.edit')
            ->with(
                'success',
                'Password changed successfully.'
            );
    }
}
