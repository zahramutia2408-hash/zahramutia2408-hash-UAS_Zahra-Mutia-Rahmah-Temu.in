<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // TAMPILAN PROFIL

    //Menampilkan profil sesuai role
    public function show()
    {
        $user = auth()->user();

        // Jika yang login adalah admin
        if ($user->role === 'admin') {
            return view('admin.profile', compact('user'));
        }

        // Jika yang login adalah pengguna
        return view('user.profile.show', compact('user'));
    }

    // Menampilkan formulir edit profil sesuai role
    public function edit()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return view('admin.profile-edit', compact('user'));
        }

        return view('user.profile.edit', compact('user'));
    }

    // UBAH PROFIL
    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        $user = auth()->user();

        // validasi dijalankan server (gagal = kembali ke form)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:30',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto baru jika ada
        if ($request->hasFile('photo')) {

            // Hapus foto lama jika tersedia
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('profile-photos', 'public');
        } else {
            // Tidak ada foto baru, jadi foto lama
            unset($validated['photo']);
        }

        $user->update($validated);

        // Arahkan kembali sesuai role akun
        if ($user->role === 'admin') {
            return redirect()->route('admin.profile.show')
                ->with('success', 'Profil admin berhasil diperbarui.');
        }

        return redirect()->route('user.profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}