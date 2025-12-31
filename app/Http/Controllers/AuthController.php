<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Handle login request.
     *
     * Authentication logic will be implemented per branch.
     */
    public function login(Request $request)
    {
         // 1. Validate input
         $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt authentication
        if (Auth::attempt($credentials)) {

            // 3. Prevent session fixation
            $request->session()->regenerate();

            // Storing some extra infos in the session
            $request->session()->put('favorite_music', 'Jazz');

            // 4. User is now authenticated via session
            return redirect()->intended('/');
        }
        // 5. Authentication failed
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request.
     *
     * Authentication logic will be implemented per branch.
     */
    public function logout(Request $request)
    {
        // 1. Remove user from session
        Auth::logout();

        // 2. Invalidate session data
        $request->session()->invalidate();

        // 3. Regenerate CSRF token
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * Show the welcome page.
     */
    public function welcome()
    {
        return view('welcome');
    }
}

