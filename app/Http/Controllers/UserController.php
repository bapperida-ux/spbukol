<?php

namespace App\Http\Controllers;

use App\Models\User; // <-- Import User model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // <-- Import Hash untuk password

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user. (READ)
     */
    public function index()
    {
        $users = User::latest()->paginate(10); // Ambil semua user, urut terbaru
        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat user baru. (CREATE)
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Menyimpan user baru ke database. (CREATE)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,operator',
        ]);

        // Buat user baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'role' => $request->role,
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit user. (UPDATE)
     */
    public function edit(User $user) // Route Model Binding
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Mengupdate data user di database. (UPDATE)
     */
    public function update(Request $request, User $user)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|string|in:admin,operator',
            'password' => 'nullable|string|min:8|confirmed', // Password opsional
        ]);

        // Update data user
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Cek jika ada password baru
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus user dari database. (DELETE)
     */
    public function destroy(User $user)
    {
        // Hapus user
        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus.');
    }
}