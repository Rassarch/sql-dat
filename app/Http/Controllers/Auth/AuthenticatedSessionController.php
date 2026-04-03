<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\LogAktivitas; // Pastikan ini di-import

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // --- LOG AKTIVITAS LOGIN ---
        LogAktivitas::create([
            'user_id'    => $user->id,
            'aksi'  => 'Login',
            'deskripsi'  => 'User ' . $user->name . ' login ke sistem',
            'ip_address' => $request->ip(),
        ]);

        // --- LOGIKA REDIRECT BERDASARKAN ROLE ---
        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'petugas') {
            return redirect()->intended(route('petugas.dashboard'));
        }

        return redirect()->intended(route('peminjam.dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Nyatet log sebelum Auth::logout() biar data user masih ada
        if ($user) {
            LogAktivitas::create([
                'user_id'    => $user->id,
                'aksi'  => 'Logout',
                'deskripsi'  => 'User ' . $user->name . ' logout dari sistem',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
