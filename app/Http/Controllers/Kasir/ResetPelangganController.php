<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

            // Cari akun dengan role 'pelanggan' berdasarkan kolom nomorHp
            $pelanggan = User::whereRaw('LOWER(role) = ?', ['pelanggan'])
                ->where(function ($q) use ($nomorHp, $nomorBersih) {
                    $q->where('nomorHp', $nomorHp);
                    if ($nomorBersih !== '') {
                        $q->orWhere('nomorHp', $nomorBersih);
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

        // Password sementara 8 karakter (memenuhi aturan minimal 8), huruf besar & angka
        // Karakter yang mudah tertukar (O/0, I/1/L) dibuang agar mudah dibacakan ke pelanggan
        $alfabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $passwordSementara = '';
        for ($i = 0; $i < 8; $i++) {
            $passwordSementara .= $alfabet[random_int(0, strlen($alfabet) - 1)];
        }

        $user->update([
            'password'           => Hash::make($passwordSementara),
            'mustChangePassword' => true,
        ]);

        return redirect()
            ->route('kasir.reset-pelanggan.index', ['nomor_hp' => $user->nomorHp])
            ->with('reset_berhasil', [
                'nomor_hp' => $user->nomorHp,
                'password' => $passwordSementara,
            ]);
    }

    // O5: staf menambah/mengubah email pelanggan (boleh dikosongkan)
    public function ubahEmail(Request $request, User $user)
    {
        if (strtolower($user->role) !== 'pelanggan') {
            return back()->with('error', 'Email hanya dapat diatur untuk akun Pelanggan.');
        }

        $data = $request->validate([
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
        ], [
            'email.email'  => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $user->update(['email' => $data['email'] ?: null]);   // kosong -> NULL

        return back()->with('success', 'Email pelanggan berhasil disimpan.');
    }
}
