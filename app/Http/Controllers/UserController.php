<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    // Mengambil semua list user
    public function index()
    {
        return response()->json(User::all());
    }

    // Menambah user baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,superadmin'],
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'user' => $user
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'role' => ['required', 'in:admin,superadmin'],
        ]);

        $user->update($request->only('username', 'email', 'role'));

        return response()->json(['message' => 'Data user berhasil diperbarui']);
    }



    // Menghapus User
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi agar superadmin tidak menghapus dirinya sendiri
        if (auth()->id() == $id) {
            return response()->json(['message' => 'Tidak bisa menghapus akun sendiri!'], 403);
        }

        $user->delete();
        return response()->json(['message' => 'User berhasil dihapus']);
    }
}
