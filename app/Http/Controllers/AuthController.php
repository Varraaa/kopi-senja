<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampil halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Login: hanya Manajer dan Kasir
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Pengaman: web hanaya untuk Manajer dan Kasir
            if (! in_array(strtolower(Auth::user()->role), ['kasir', 'manajer'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' => 'Akun ini tidak dapat login di web.',
                ])->onlyInput('username');
            }

            $request->session()->regenerate();

            return $this->redirectBerdasarkanRole(Auth::user()->role);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // Tampil form ganti password
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    // Menyimpan password baru
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'string', 'current_password'],
            'password'      => ['required', 'string', 'min:8', 'confirmed', 'different:password_lama'],
        ], [
            'password_lama.required'         => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required'              => 'Password baru wajib diisi.',
            'password.min'                   => 'Password baru minimal 8 karakter.',
            'password.confirmed'             => 'Konfirmasi password tidak cocok.',
            'password.different'             => 'Password baru harus berbeda dari password lama.',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'password'             => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        return $this->redirectBerdasarkanRole($user->role)
            ->with('success', 'Password berhasil diperbarui.');
    }

    // Logout, hapus sesi login lalu kembali ke halaman login
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    // Helper: arahkan pengguna ke dashboard sesuai perannya
    private function redirectBerdasarkanRole(string $role)
    {
        return match (strtolower($role)) {
            'manajer' => redirect()->route('manajer.dashboard'),
            'kasir'   => redirect()->route('kasir.pesanan.create'),
            default   => redirect()->route('login'),
        };
    }
}