<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:6|confirmed', // password_confirmation required in request
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/login')->with('success', 'Registered successfully.');
        //return response()->json(['message' => 'Registration successful', 'user' => $user]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Get admin credentials from .env
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        // Check if credentials match admin email/password (plaintext match for demo; see note below)
        if ($credentials['email'] === $adminEmail && $credentials['password'] === $adminPassword) {
            // Create admin session (no database user)
            session(['is_admin_logged_in' => true, 'admin_email' => $adminEmail]);
            return response()->json(['message' => 'Admin login successful', 'user' => ['email' => $adminEmail, 'role' => 'admin']]);
        }

        // Otherwise, normal user login using DB
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $request->session()->regenerate();

        //return response()->json(['message' => 'Login successful', 'user' => Auth::user()]);
return redirect()->route('home');

    //     // ✅ ADD THIS PART — check vendor status
    //     $user = Auth::user();
    //     $vendor = \App\Models\VendorRequest::where('user_id', $user->id)->first();

    // if ($vendor && $vendor->status === 'approved') {
    //     return redirect('/vendor/create_store'); // ✅ Route to your create_store page
    // }

    // // If vendor is not approved yet
    //     return redirect('/vendor/pending'); // 👈 fallback page (still waiting for approval)

    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Password reset link sent']);
        }

        return response()->json(['message' => 'Unable to send password reset link'], 400);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password reset successful']);
        }

        return response()->json(['message' => 'Failed to reset password'], 400);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
