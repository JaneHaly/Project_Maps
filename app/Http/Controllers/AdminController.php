<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email',
                           'ends_with:@mhs.unesa.ac.id,@unesa.ac.id'],
            'password' => ['required', 'string', 'min:8', 'regex:/[0-9]/', 'confirmed'],
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = new User($data);
        $user->role = 'admin'; // diisi server, bukan dari form
        $user->save();

        return back()->with('status', 'Admin baru berhasil ditambahkan.');
    }
}
