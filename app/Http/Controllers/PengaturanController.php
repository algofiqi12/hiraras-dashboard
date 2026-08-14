<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaturanUpdateRequest;
use App\Traits\HandlesFileUploads;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    use HandlesFileUploads;

    /**
     * Tampilkan halaman pengaturan profil.
     */
    public function index()
    {
        $user = auth()->user();
        return view('pengaturan.index', compact('user'));
    }

    /**
     * Update profil pengguna yang sedang login.
     */
    public function update(PengaturanUpdateRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        if (!empty($data['new_password'])) {
            $data['password'] = Hash::make($data['new_password']);
        }
        unset($data['current_password'], $data['new_password'], $data['new_password_confirmation']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFile($request->file('foto'), 'users', $user->foto);
        }

        $user->update($data);

        return redirect()->route('pengaturan.index')->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
