<?php

namespace App\Http\Controllers;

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
    public function login()
    {
        // TODO: Authentication logic will be implemented per branch
        return redirect('/');
    }

    /**
     * Handle logout request.
     * 
     * Authentication logic will be implemented per branch.
     */
    public function logout()
    {
        // TODO: Authentication logic will be implemented per branch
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

