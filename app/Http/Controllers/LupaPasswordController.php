<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

use App\Models\User;
use App\Models\PasswordResetOtp;
use App\Mail\PasswordOtpMail;

class LupaPasswordController extends Controller
{
    // =====================================
    // MENAMPILKAN HALAMAN LUPA PASSWORD
    // =====================================

    public function index()
    {
        return view('lupapassword.index');
    }


    // =====================================
    // MENGIRIM KODE OTP KE EMAIL
    // =====================================

    public function sendOtp(Request $request)
    {
        // Memeriksa format email mahasiswa
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'regex:/^[A-Z0-9._%+\-]+@mhs\.unesa\.ac\.id$/i'
            ]
        ]);

        $email = strtolower(trim($validated['email']));

        // Membatasi permintaan OTP
        $key = 'password-otp-send:' . sha1($email);

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'email' => "Terlalu banyak permintaan. Coba lagi dalam {$seconds} detik."
            ])->withInput();
        }

        RateLimiter::hit($key, 60);

        // Memeriksa apakah email terdaftar
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email belum terdaftar pada Campus Map UNESA.'
            ])->withInput();
        }

        // Membuat OTP enam digit
        $otp = (string) random_int(100000, 999999);

        // Menyimpan OTP dalam bentuk hash
        $record = PasswordResetOtp::updateOrCreate(
            ['email' => $email],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(5),
                'verified_at' => null
            ]
        );

        try {

            // Mengirim email menggunakan Gmail SMTP
            Mail::to($email)->send(
                new PasswordOtpMail($otp, 5)
            );

            // Menyimpan email ke session
            session([
                'password_reset_email' => $email
            ]);

            // Menghapus status verifikasi sebelumnya
            session()->forget([
                'password_reset_verified_email',
                'password_reset_verified_at'
            ]);

            return back()->with(
                'status',
                'Kode verifikasi berhasil dikirim ke email Anda.'
            );

        } catch (\Throwable $e) {

            // Menghapus OTP jika pengiriman email gagal
            $record->delete();

            report($e);

            return back()->withErrors([
                'email' => 'Email gagal dikirim. Silakan coba kembali.'
            ]);
        }
    }


    // =====================================
    // MEMVERIFIKASI KODE OTP
    // =====================================

    public function verifyOtp(Request $request)
    {
        // Mengambil email dari session
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('password.forgot')
                ->withErrors([
                    'email' => 'Silakan meminta kode verifikasi terlebih dahulu.'
                ]);
        }

        // Memeriksa format OTP
        $validated = $request->validate([
            'otp' => ['required', 'digits:6']
        ]);

        $otp = $validated['otp'];

        // Mencari OTP berdasarkan email
        $record = PasswordResetOtp::where('email', $email)->first();

        if (!$record) {
            return back()->withErrors([
                'otp' => 'Kode verifikasi tidak ditemukan.'
            ]);
        }

        // Memeriksa apakah OTP sudah kedaluwarsa
        if ($record->expires_at->isPast()) {

            $record->delete();

            session()->forget('password_reset_email');

            return back()->withErrors([
                'otp' => 'Kode verifikasi sudah kedaluwarsa. Silakan meminta kode baru.'
            ]);
        }

        // Membatasi percobaan verifikasi
        if ($record->attempts >= 5) {

            $record->delete();

            session()->forget('password_reset_email');

            return back()->withErrors([
                'otp' => 'Batas percobaan tercapai. Silakan meminta kode baru.'
            ]);
        }

        // Memastikan OTP belum pernah digunakan
        if ($record->verified_at !== null) {
            return redirect()->route('password.reset.form');
        }

        // Membandingkan OTP dengan hash di database
        if (!Hash::check($otp, $record->otp_hash)) {

            $record->increment('attempts');

            if ($record->attempts >= 5) {
                $record->delete();

                session()->forget('password_reset_email');

                return back()->withErrors([
                    'otp' => 'Batas percobaan tercapai. Silakan meminta kode baru.'
                ]);
            }

            return back()->withErrors([
                'otp' => 'Kode verifikasi salah. Silakan periksa kembali.'
            ]);
        }

        // Menandai OTP berhasil diverifikasi
        $record->update([
            'verified_at' => now()
        ]);

        // Memberikan izin sementara untuk reset password
        session([
            'password_reset_verified_email' => $email,
            'password_reset_verified_at' => now()->timestamp
        ]);

        session()->forget('password_reset_email');

        return redirect()->route('password.reset.form');
    }


    // =====================================
    // MENAMPILKAN HALAMAN PASSWORD BARU
    // =====================================

    public function showResetForm()
    {
        $email = session('password_reset_verified_email');
        $verifiedAt = session('password_reset_verified_at');

        // Memeriksa status verifikasi
        if (
            !$email ||
            !$verifiedAt ||
            now()->timestamp - (int) $verifiedAt > 600
        ) {
            session()->forget([
                'password_reset_verified_email',
                'password_reset_verified_at'
            ]);

            return redirect()
                ->route('password.forgot')
                ->withErrors([
                    'email' => 'Sesi verifikasi berakhir. Silakan ulangi proses pemulihan akun.'
                ]);
        }

        // Memastikan OTP benar-benar sudah diverifikasi
        $record = PasswordResetOtp::where('email', $email)
            ->whereNotNull('verified_at')
            ->first();

        if (!$record) {
            return redirect()->route('password.forgot');
        }

        return view('lupapassword.reset-password');
    }
}
