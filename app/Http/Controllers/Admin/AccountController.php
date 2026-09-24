<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function edit()
    {
        return view('admin.account.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).+$/',
            ],
        ], [
            'password.regex' => 'Password baru harus mengandung minimal satu huruf besar, satu huruf kecil, dan satu angka.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        // Mengganti hash password. Middleware 'auth.session' yang sudah
        // terpasang di rute admin akan otomatis mendeteksi perubahan hash ini
        // dan mengeluarkan sesi di perangkat/browser lain pada request
        // berikutnya mereka — tidak perlu panggilan tambahan apa pun.
        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::record('Mengubah password akun sendiri (sesi di perangkat lain otomatis keluar).');

        return back()->with('success', 'Password berhasil diperbarui. Sesi login di perangkat lain otomatis keluar.');
    }
}
