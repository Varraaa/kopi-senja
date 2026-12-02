<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class LupaPasswordController extends Controller
{
    private const BERLAKU_MENIT = 15;

    // Langkah 1: pelanggan meminta kode reset. Jawaban selalu sama agar email terdaftar tidak bisa ditebak.
    public function kirimKode(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        $user = User::where('role', 'Pelanggan')->where('email', $data['email'])->first();

        if ($user) {
            $kode = (string) random_int(100000, 999999);

            // Simpan kode dalam bentuk hash (satu kode aktif per email)
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => Hash::make($kode), 'created_at' => now()]
            );

            // Kirim lewat SMTP lokal (Mailpit)
            Mail::raw(
                "Kode reset password Kedai Kopi Senja: {$kode}\n"
                . 'Berlaku ' . self::BERLAKU_MENIT . " menit. Abaikan email ini jika Anda tidak memintanya.",
                fn ($m) => $m->to($user->email)->subject('Kode Reset Password - Kedai Kopi Senja')
            );
        }

        return response()->json(['pesan' => 'Jika email terdaftar, kode reset telah dikirim.']);
    }

    // Langkah 2: pelanggan mengirim kode + password baru
    public function reset(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'kode'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $baris = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        $valid = $baris
            && Carbon::parse($baris->created_at)->addMinutes(self::BERLAKU_MENIT)->isFuture()   // belum kedaluwarsa
            && Hash::check($data['kode'], $baris->token);                                        // kode cocok

        $user = $valid
            ? User::where('role', 'Pelanggan')->where('email', $data['email'])->first()
            : null;

        if (! $user) {
            return response()->json(['pesan' => 'Kode tidak valid atau sudah kedaluwarsa.'], 422);
        }

        $user->update(['password' => $data['password'], 'mustChangePassword' => false]);   // cast 'hashed' meng-hash otomatis
        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();      // kode sekali pakai

        return response()->json(['pesan' => 'Password berhasil diubah. Silakan login.']);
    }
}
