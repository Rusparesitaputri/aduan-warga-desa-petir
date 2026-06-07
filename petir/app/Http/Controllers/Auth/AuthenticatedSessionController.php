<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login masuk.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi kredensial (Email & Password)
        $request->authenticate();

        // 2. Regenerasi session untuk keamanan (mencegah Session Fixation)
        $request->session()->regenerate();

        // 3. Logika Redirect Berdasarkan Role
        // Asumsi: Kamu punya kolom 'role' di tabel users
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        // Default redirect untuk user biasa (Masyarakat)
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Proses logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    if (auth()->user()->role == 'admin') {

    return redirect()->route('admin.dashboard');

}

return redirect()->route('dashboard');
}