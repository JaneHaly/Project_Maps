<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    // Menampilkan halaman Profile
    public function index()
    {
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    // Memperbarui nama pengguna
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::findOrFail(Auth::id());

        $user->update($data);

        return redirect()
            ->route('profile.index')
            ->with('status', 'Nama profil berhasil diperbarui.');
    }
}
