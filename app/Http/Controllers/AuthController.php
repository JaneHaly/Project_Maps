<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Auth::attempt mencocokkan password dengan hash bcrypt di tabel users
        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate(); // cegah session fixation

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('peta'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email', ],
            'password' => ['required', 'string', 'min:8' , 'regex:/[0-9]/'],
        ],[
            'email.ends_with' => 'Email harus berasal dari domain @mhs.unesa.ac.id atau @unesa.ac.id.',
            'password.min' => 'Kata sandi harus memiliki minimal 8 karakter.',
            'password.numeric' => 'Kata sandi harus berupa angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $data['password'] = Hash::make($data['password']);

        Auth::login(User::create($data), true);
        $request->session()->regenerate();

        return redirect()->route('peta');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}