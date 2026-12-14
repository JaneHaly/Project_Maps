<?php

namespace App\Http\Controllers;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    public function show(Request $request, Google2FA $google2fa)
    {
        $user = $request->user();
        $qr = $secret = null;

        // Belum aktif: tampilkan QR code untuk dipindai
        if (! $user->google2fa_ts) {
            if (! $user->google2fa_secret) {
                $user->forceFill([
                    'google2fa_secret' => Crypt::encryptString($google2fa->generateSecretKey()),
                ])->save();
            }

            $secret = Crypt::decryptString($user->google2fa_secret);
            $url = $google2fa->getQRCodeUrl('UNESA Campus Maps', $user->email, $secret);
            $writer = new Writer(new ImageRenderer(new RendererStyle(220), new SvgImageBackEnd()));
            $qr = $writer->writeString($url);
        }

        return view('two-factor', compact('qr', 'secret'));
    }

    public function verify(Request $request, Google2FA $google2fa)
    {
        $request->validate(['code' => ['required', 'string']]);

        $user = $request->user();
        $code = trim($request->code);
        $firstTime = ! $user->google2fa_ts;

        // verifyKeyNewer menolak kode yang sudah pernah dipakai
        $ts = $user->google2fa_secret && preg_match('/^\d{6}$/', $code)
            ? $google2fa->verifyKeyNewer(
                Crypt::decryptString($user->google2fa_secret), $code, $user->google2fa_ts ?? 0)
            : false;

        if ($ts !== false) {
            $user->forceFill(['google2fa_ts' => $ts])->save();
        } elseif ($firstTime || ! $this->useRecoveryCode($user, $code)) {
            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        if ($firstTime) {
            $codes = collect(range(1, 8))->map(fn () => Str::random(10))->all();
            $user->forceFill([
                'google2fa_recovery' => json_encode(array_map(fn ($c) => Hash::make($c), $codes)),
            ])->save();
            $request->session()->flash('recovery_codes', $codes);
        }

        $request->session()->regenerate();
        $request->session()->put('2fa_passed', $user->id);

        return redirect()->route('admin.dashboard');
    }

    private function useRecoveryCode($user, string $code): bool
    {
        $hashes = json_decode($user->google2fa_recovery ?? '[]', true);

        foreach ($hashes as $i => $hash) {
            if (Hash::check($code, $hash)) {
                unset($hashes[$i]); // sekali pakai
                $user->forceFill(['google2fa_recovery' => json_encode(array_values($hashes))])->save();

                return true;
            }
        }

        return false;
    }
}
