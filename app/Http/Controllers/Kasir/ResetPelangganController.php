<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetPelangganController extends Controller
{
    // Menampilkan halaman pencarian & reset password akun pelanggan
    public function index(Request $request)
    {
        $nomorHp   = trim((string) $request->input('nomor_hp', ''));
        $pelanggan = null;
        $tidakDitemukan = false;

        if ($nomorHp !== '') {
            // Bersihkan karakter non-angka (misal spasi atau strip)
            $nomorBersih = preg_replace('/[^0-9]/', '', $nomorHp);

            // Cari akun dengan role 'Pelanggan' berdasarkan username (Nomor HP)
            $pelanggan = User::whereRaw('LOWER(role) = ?', ['pelanggan'])
                ->where(function ($q) use ($nomorHp, $nomorBersih) {
                    $q->where('username', $nomorHp);
                    if ($nomorBersih !== '') {
                        $q->orWhere('username', $nomorBersih);
                    }
                })
                ->first();

            if (!$pelanggan) {
                $tidakDitemukan = true;
            }
        }

        return view('kasir.reset-pelanggan.index', compact(
            'nomorHp',
            'pelanggan',
            'tidakDitemukan'
        ));
    }

    // Mengatur ulang password pelanggan menjadi password sementara
    // dan memaksa pelanggan mengganti sandi saat login berikutnya.
    public function reset(User $user)
    {
        // Pastikan hanya akun dengan role Pelanggan yang bisa di-reset oleh Kasir
        if (strtolower($user->role) !== 'pelanggan') {
            return back()->with('error', 'Kasir hanya diperbolehkan mereset password akun Pelanggan.');
        }

        // Generate password sementara 6 karakter (huruf besar & angka agar mudah dibaca pelanggan)
        $passwordSementara = strtoupper(Str::random(6));

        $user->update([
            'password'           => Hash::make($passwordSementara),
            'mustChangePassword' => true,
        ]);

        return redirect()
            ->route('kasir.reset-pelanggan.index', ['nomor_hp' => $user->username])
            ->with('reset_berhasil', [
                'nomor_hp' => $user->username,
                'password' => $passwordSementara,
            ]);
    }
}
