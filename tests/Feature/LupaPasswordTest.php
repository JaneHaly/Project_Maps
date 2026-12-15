<?php

namespace Tests\Feature;

use App\Mail\PasswordOtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LupaPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_gmail_can_request_otp(): void
    {
        Mail::fake();

        User::factory()->create(['email' => 'nama@gmail.com']);

        $response = $this->post(route('password.send-otp'), [
            'email' => 'nama@gmail.com',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        Mail::assertSent(PasswordOtpMail::class, fn (PasswordOtpMail $mail) => $mail->hasTo('nama@gmail.com'));

        $this->assertDatabaseHas('password_reset_otps', ['email' => 'nama@gmail.com']);
    }

    public function test_invalid_email_format_is_rejected(): void
    {
        Mail::fake();

        $response = $this->post(route('password.send-otp'), [
            'email' => 'bukan-email',
        ]);

        $response->assertSessionHasErrors('email');

        Mail::assertNothingSent();
    }

    public function test_unregistered_email_is_rejected(): void
    {
        Mail::fake();

        $response = $this->post(route('password.send-otp'), [
            'email' => 'tidak-terdaftar@gmail.com',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email belum terdaftar pada Campus Map UNESA.',
        ]);

        Mail::assertNothingSent();
    }

    public function test_registered_email_is_case_insensitive(): void
    {
        Mail::fake();

        User::factory()->create(['email' => 'nama@gmail.com']);

        $response = $this->post(route('password.send-otp'), [
            'email' => 'NAMA@GMAIL.COM',
        ]);

        $response->assertSessionHasNoErrors();

        Mail::assertSent(PasswordOtpMail::class, fn (PasswordOtpMail $mail) => $mail->hasTo('nama@gmail.com'));

        $this->assertDatabaseHas('password_reset_otps', ['email' => 'nama@gmail.com']);
    }

    public function test_registered_email_with_surrounding_spaces_is_accepted(): void
    {
        Mail::fake();

        User::factory()->create(['email' => 'nama@gmail.com']);

        $response = $this->post(route('password.send-otp'), [
            'email' => '  nama@gmail.com  ',
        ]);

        $response->assertSessionHasNoErrors();

        Mail::assertSent(PasswordOtpMail::class, fn (PasswordOtpMail $mail) => $mail->hasTo('nama@gmail.com'));
    }
}
