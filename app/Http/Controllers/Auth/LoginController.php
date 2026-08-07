<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $email    = trim($request->input('email'));
        $password = $request->input('password');

        // ১. ইমেইল দিয়ে ডাটাবেসে ইউজার খোঁজা
        $admin = Admin::where('email', $email)->first();

        if (!$admin) {
            return back()->withInput($request->only('email'))->with('error', 'এই ইমেইল দিয়ে কোনো অ্যাকাউন্ট পাওয়া যায়নি!');
        }

        // ২. পাসওয়ার্ড যাচাই (সব ধরনের হ্যাশ ও প্লেইন পাসওয়ার্ড সমর্থন করবে)
        $dbPassword = $admin->makeVisible('password')->password;

        $isMatched = Hash::check($password, $dbPassword) 
                     || password_verify($password, $dbPassword) 
                     || $password === $dbPassword;

        if (!$isMatched) {
            return back()->withInput($request->only('email'))->with('error', 'আপনার দেওয়া পাসওয়ার্ডটি ভুল!');
        }

        // ৩. অ্যাকাউন্ট Active কিনা চেক
        if ($admin->status !== 'Active') {
            return back()->withInput($request->only('email'))->with('error', 'আপনার অ্যাকাউন্টটি Inactive অবস্থায় আছে!');
        }

        // ৪. পাসওয়ার্ড হ্যাশ না থাকলে বা পুরোনো থাকলে অটোমেটিক নতুন সিকিউর হ্যাশ বানিয়ে সেভ করবে
        if (Hash::needsRehash($dbPassword)) {
            $admin->password = Hash::make($password);
            $admin->save();
        }

        // ৫. সরাসরি লগইন করানো
        Auth::guard('admin')->login($admin, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/admin/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}