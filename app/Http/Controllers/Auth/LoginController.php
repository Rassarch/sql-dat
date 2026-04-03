<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use function PHPSTORM_META\map;

/**
 *
 * @mixin \Illuminate\Foundation\Auth\AuthenticatesUsers
 */

class LoginController extends Controller
{
    use AuthenticatesUsers;

     /**
     * Where to redirect users after login.
     *
     * @var string
     */

    /**
     * Override method authenticated untuk log aktivitas
     */
    protected function authenticated(Request $request, $user)
    {
        LogAktivitas::create([
            'user_id'    => $user->id,
            'aksi'  => 'Login',
            'deskripsi'  => 'User ' . $user->name . ' login ke sistem',
            'ip_address' => $request->ip(),
        ]);

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'petugas':
                return redirect()->route('petugas.dashboard');
            default:
                return redirect()->route('peminjam.dashboard');
        }
    }

    protected function loggedOut(Request $request)
    {
        \App\Models\LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => 'LOGOUT',
            'deskripsi' => 'User ' . Auth::user()->name . ' logout dari sistem',
            'ip_address' => request()->ip(),
        ]);
        Auth::guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
