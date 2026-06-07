<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Notification;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PROFILE PAGE
    |--------------------------------------------------------------------------
    */
    public function edit()
    {
        return view('profile.edit');
    }

    /*
    |--------------------------------------------------------------------------
    | PASSWORD PAGE
    |--------------------------------------------------------------------------
    */
    public function password()
    {
        return view('profile.password');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE (FIXED)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        // UPDATE DATA USER
        $user->name = $request->name;
        $user->email = $request->email;
        $user->address = $request->address;

        // UPDATE AVATAR
        if ($request->hasFile('avatar')) {

            // hapus avatar lama (biar tidak numpuk file)
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // WAJIB SIMPAN KE DATABASE (INI YANG SEBELUMNYA KAMU LUPA)
        $user->save();

        return back()->with('status', 'Profil berhasil diperbarui');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        $user->password = bcrypt($request->password);
        $user->save();

        Notification::create([
            'user_id' => $user->id,
            'title'   => 'Password Diubah',
            'message' => 'Password akun kamu berhasil diperbarui.',
        ]);

        return back()->with('status', 'Password berhasil diubah');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        Notification::create([
            'user_id' => Auth::id(),
            'title'   => 'Logout',
            'message' => 'Kamu berhasil keluar dari akun.',
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('status', 'Berhasil logout');
    }
}