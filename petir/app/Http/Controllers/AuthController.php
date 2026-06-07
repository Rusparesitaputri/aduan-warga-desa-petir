<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        /*
        |--------------------------------------------------------------------------
        | EMAIL TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$user) {

            return back()->withErrors([
                'email' => 'Email tidak ditemukan',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PASSWORD BCRYPT
        |--------------------------------------------------------------------------
        */

        if (Hash::check($request->password, $user->password)) {

            Auth::login($user);

            /*
            |--------------------------------------------------------------------------
            | LOGIN ADMIN
            |--------------------------------------------------------------------------
            */

            if ($user->role === 'admin') {

                return redirect()->route('admin.dashboard');
            }

            /*
            |--------------------------------------------------------------------------
            | LOGIN USER
            |--------------------------------------------------------------------------
            */

            return redirect()->route('dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | PASSWORD SALAH
        |--------------------------------------------------------------------------
        */

        return back()->withErrors([
            'password' => 'Password salah',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6|confirmed',
            'avatar'                => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $avatar = null;

        /*
        |--------------------------------------------------------------------------
        | UPLOAD AVATAR
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('avatar')) {

            $avatar = $request->file('avatar')
                ->store('avatars', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE USER
        |--------------------------------------------------------------------------
        */

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'avatar'   => $avatar,
            'role'     => 'user',
            'address' => $request->address, // WAJIB
        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT KE LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}