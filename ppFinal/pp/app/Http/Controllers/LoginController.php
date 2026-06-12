<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    // After successful login, redirect based on role

    protected $redirectTo = '/home';
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');  // define this route in web.php
        } elseif ($user->role === 'seller') {
            return redirect()->route('vendor.create_store');
        } else {
            return redirect()->route('home');
        }
    }
}
