<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            if (Auth::user()->suspended) {
                Auth::logout();
                return back()->withErrors(['email' => 'This account is suspended.']);
            }
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'The credentials do not match our records.']);
    }

    public function showRegister(Request $request)
    {
        $role = $request->query('role', 'customer');
        return view('auth.register', ['role' => in_array($role, ['customer', 'provider']) ? $role : 'customer']);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'location' => ['nullable', 'string', 'max:255'],
            'role' => ['required', Rule::in(['customer', 'provider'])],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
        $user = User::create([
            ...$data,
            'password' => Hash::make($data['password']),
        ]);
        if ($user->role === 'provider') {
            ProviderProfile::create(['user_id' => $user->id]);
        }
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
