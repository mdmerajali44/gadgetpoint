<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function category()
    {
        return view('admin.category');
    }


    public function adminprofile()
    {
        return view('admin.profile.profile');
    }

    public function editProfile()
    {
        $admin = auth('admin')->user();

        return view('admin.profile.edit', compact('admin'));
    }

    public function updateProfile(Request $request)
        {
            $admin = auth('admin')->user();

            $validated = $request->validate([
                'full_name' => [
                    'required',
                    'string',
                    'max:100',
                ],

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

                'phone' => [
                    'required',
                    'string',
                    'max:20',
                ],

                'gender' => [
                    'required',
                    Rule::in(['Male', 'Female', 'Other']),
                ],

                'date_of_birth' => [
                    'nullable',
                    'date',
                ],

                'address' => [
                    'nullable',
                    'string',
                ],

                'role' => [
                    'required',
                    Rule::in(['Super Admin', 'Admin', 'Manager']),
                ],

                'status' => [
                    'required',
                    Rule::in(['Active', 'Inactive']),
                ],

                'profile_image' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ]);

            if ($request->hasFile('profile_image')) {
                $image = $request->file('profile_image');

                $imageName = time() . '_' . $image->getClientOriginalName();

                $image->move(
                    public_path('uploads/admin'),
                    $imageName
                );

                $validated['profile_image'] = $imageName;
            }

            $admin->update($validated);

            return redirect()
                ->route('admin.adminprofile')
                ->with('success', 'Profile updated successfully.');
        }

    public function editPassword()
    {
        return view('admin.profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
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
        ], [
            'current_password.required' => 'Current password is required.',
            'password.required' => 'New password is required.',
            'password.min' => 'New password must be at least 8 characters.',
            'password.confirmed' => 'New password and confirm password do not match.',
            'password.different' => 'New password must be different from current password.',
        ]);

        $admin = auth('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()
                ->withInput()
                ->with('error', 'Current password is incorrect.');
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return redirect()
            ->route('admin.password.edit')
            ->with('success', 'Password changed successfully.');
    }



    








}
