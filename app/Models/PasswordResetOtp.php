<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetOtp extends Model
{
    // Nama tabel database
    protected $table = 'password_reset_otps';

    // Kolom yang boleh diisi
    protected $fillable = [
        'email',
        'otp_hash',
        'attempts',
        'expires_at',
        'verified_at'
    ];

    // Menyembunyikan hash OTP dari serialisasi model
    protected $hidden = [
        'otp_hash'
    ];

    // Mengatur tipe data tanggal
    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime'
    ];
}
