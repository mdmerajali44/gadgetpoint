<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::latest()->paginate(10);

        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'full_name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                'unique:admins,username',
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:admins,email',
            ],
            'phone' => ['required', 'string', 'max:20'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'gender' => [
                'required',
                Rule::in(['Male', 'Female', 'Other']),
            ],
            'date_of_birth' => ['nullable', 'date'],
            'employee_id' => [
                'required',
                'string',
                'max:50',
                'unique:admins,employee_id',
            ],
            'role' => [
                'required',
                Rule::in(['Super Admin', 'Admin', 'Manager']),
            ],
            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],
            'joining_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');

            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move(
                public_path('uploads/admin'),
                $imageName
            );

            $validated['profile_image'] = $imageName;
        }

        $validated['password'] = Hash::make($validated['password']);

        Admin::create($validated);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'নতুন Admin সফলভাবে তৈরি হয়েছে।');
    }

    public function show(Admin $admin)
    {
        $profileStats = $this->profileStats($admin);

        return view('admin.admins.show', compact('admin', 'profileStats'));
    }

    private function profileStats(Admin $admin): array
    {
        $ownedProductIds = Product::query()
            ->where('admin_id', $admin->id)
            ->pluck('id');

        $orderedProductIds = OrderItem::query()
            ->whereIn('product_id', $ownedProductIds)
            ->whereNotNull('product_id')
            ->distinct()
            ->pluck('product_id');

        return [
            'products' => $ownedProductIds->diff($orderedProductIds)->count(),
            'categories' => Category::query()
                ->where('admin_id', $admin->id)
                ->count(),
            'orders' => OrderItem::query()
                ->whereIn('product_id', $ownedProductIds)
                ->distinct('order_id')
                ->count('order_id'),
        ];
    }

    public function edit(Admin $admin)
    {
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admins', 'username')->ignore($admin->id),
            ],

            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],

            'phone' => ['required', 'string', 'max:20'],

            'gender' => [
                'required',
                Rule::in(['Male', 'Female', 'Other']),
            ],

            'date_of_birth' => ['nullable', 'date'],

            'employee_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('admins', 'employee_id')->ignore($admin->id),
            ],

            'role' => [
                'required',
                Rule::in(['Super Admin', 'Admin', 'Manager']),
            ],

            'status' => [
                'required',
                Rule::in(['Active', 'Inactive']),
            ],

            'joining_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('profile_image')) {
            if (
                $admin->profile_image &&
                File::exists(
                    public_path('uploads/admin/' . $admin->profile_image)
                )
            ) {
                File::delete(
                    public_path('uploads/admin/' . $admin->profile_image)
                );
            }

            $image = $request->file('profile_image');

            $imageName = time() . '_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move(
                public_path('uploads/admin'),
                $imageName
            );

            $validated['profile_image'] = $imageName;
        }

        $admin->update($validated);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Admin profile সফলভাবে update হয়েছে।');
    }

    public function toggleStatus(Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            return back()->with(
                'error',
                'আপনি নিজের account Inactive করতে পারবেন না।'
            );
        }

        $admin->status = $admin->status === 'Active'
            ? 'Inactive'
            : 'Active';

        $admin->save();

        return back()->with(
            'success',
            'Admin status সফলভাবে পরিবর্তন হয়েছে।'
        );
    }

    public function destroy(Admin $admin)
    {
        if ($admin->id === auth('admin')->id()) {
            return back()->with(
                'error',
                'আপনি নিজের account delete করতে পারবেন না।'
            );
        }

        if (
            $admin->profile_image &&
            File::exists(
                public_path('uploads/admin/' . $admin->profile_image)
            )
        ) {
            File::delete(
                public_path('uploads/admin/' . $admin->profile_image)
            );
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Admin সফলভাবে delete হয়েছে।');
    }
}
