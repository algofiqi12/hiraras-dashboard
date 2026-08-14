<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Traits\HandlesFileUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use HandlesFileUploads;

    /**
     * Tampilkan halaman kelola user (Admin Only).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::latest()->get();
            return response()->json([
                'data' => $users
            ]);
        }

        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    /**
     * Simpan user baru (Kasir/Admin).
     */
    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFile($request->file('foto'), 'users');
        }

        User::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengguna baru berhasil ditambahkan!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    /**
     * Update data user.
     */
    public function update(UserUpdateRequest $request, User $user)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->uploadFile($request->file('foto'), 'users', $user->foto);
        }

        $user->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * Hapus user.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak bisa menghapus akun Anda sendiri!'
                ], 422);
            }
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $this->deleteFileIfExists($user->foto);

        $user->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus!'
            ]);
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
