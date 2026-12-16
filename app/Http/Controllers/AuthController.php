<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validate the submitted credentials
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Attempt authentication (checks the email and the hashed password)
        if (Auth::attempt($credentials)) {
            // 3. New session id after login, to prevent session fixation
            $request->session()->regenerate();

            // 4. Go to the page the user wanted, or the course list
            return redirect()->intended(route('courses.index'));
        }

        // 5. Same message whether the email or the password is wrong,
        //    so the form does not reveal which emails are registered
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Only the validated fields are used, and the role is set here by the
        // application. A "role=admin" field sent by the browser is ignored.
        // The password is hashed by the 'hashed' cast on the User model.
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'role'     => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('courses.index')
            ->with('success', "Welcome, {$user->name}! Your account has been created.");
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Destroy the old session and issue a new CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }
}
