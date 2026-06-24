<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class ChangePasswordController extends Controller
{
    /**
     * Menampilkan form ubah password.
     */
    public function index()
    {
        return view('pages.change-password');
    }

    /**
     * Memproses perubahan password.
     */
    public function update(Request $request)
    {
        // dd($request->all());
        
        // Ambil user berdasarkan ID yang dikirim dari form
        $user = User::findOrFail($request->user_id);

        // Periksa apakah password lama cocok sebelum validasi lainnya
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        // Validasi input
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.letters' => 'Password baru harus mengandung setidaknya satu huruf.',
            'new_password.numbers' => 'Password baru harus mengandung setidaknya satu angka.',
        ]);

        // Update password berdasarkan ID pengguna
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}
