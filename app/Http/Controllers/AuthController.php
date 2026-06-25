<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function landing()
    {
        return view('auth.login');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'role' => $user->role
            ]);

            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('user.dashboard');
        }

        return redirect()->route('login')
            ->with('error', 'Invalid email or password.');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email',
                'password' => [
                    'required',
                    'confirmed',
                    'min:6',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                ],
                'admin_code' => 'nullable',
            ],
            [
                'email.unique' => 'This email is already registered.',
                'password.min' => 'Password must be at least 6 characters.',
                'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
            ]
        );

        $role = 'user';

        if ($request->admin_code != null && $request->admin_code != '') {
            if ($request->admin_code == 'LIBRARY2026ADMIN') {
                $role = 'admin';
            } else {
                return redirect()->route('register')
                    ->withInput()
                    ->with('error', 'Invalid admin verification code.');
            }
        }

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('login')
            ->with('success', 'Account created successfully.');
    }

    public function forgot()
    {
        return view('auth.forgot');
    }

    public function forgotSubmit(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email|exists:users,email',
                'password' => [
                    'required',
                    'confirmed',
                    'min:6',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                ],
            ],
            [
                'email.exists' => 'No account found with that email.',
                'password.min' => 'Password must be at least 6 characters.',
                'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, and one number.',
            ]
        );

        DB::table('users')
            ->where('email', $request->email)
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now()
            ]);

        return redirect()->route('login')
            ->with('success', 'Password updated successfully.');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login')
            ->with('success', 'Logged out successfully.');
    }
}