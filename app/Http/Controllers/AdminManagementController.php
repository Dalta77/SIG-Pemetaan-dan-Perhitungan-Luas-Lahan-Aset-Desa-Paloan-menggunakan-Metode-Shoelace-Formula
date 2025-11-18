<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminManagementController extends Controller
{
    /**
     * Halaman daftar admin (Kepala Desa)
     */
    public function index()
    {
        $admins = User::where('role', 'admin')
            ->orderBy('name', 'asc')
            ->paginate(10);

        return view('kepala.admins.index', compact('admins'));
    }

    /**
     * Form tambah admin baru
     */
    public function create()
    {
        return view('kepala.admins.create');
    }

    /**
     * Simpan admin baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Upload foto
        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profiles', 'public');
        }

        User::create([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'profile_photo' => $photoPath,
        ]);

        return redirect()->route('kepala.admins.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    /**
     * Form edit admin
     */
    public function edit($id)
    {
        $admin = User::findOrFail($id);

        return view('kepala.admins.edit', compact('admin'));
    }

    /**
     * Update data admin
     */
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Upload foto baru
        if ($request->hasFile('profile_photo')) {

            // hapus foto lama
            if ($admin->profile_photo) {
                Storage::disk('public')->delete($admin->profile_photo);
            }

            $admin->profile_photo = $request->file('profile_photo')
                ->store('profiles', 'public');
        }

        $admin->name = $request->name;
        $admin->email = $request->email;

        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('kepala.admins.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * Hapus admin
     */
    public function destroy($id)
    {
        $admin = User::findOrFail($id);

        if ($admin->profile_photo) {
            Storage::disk('public')->delete($admin->profile_photo);
        }

        $admin->delete();

        return redirect()->route('kepala.admins.index')
            ->with('success', 'Admin berhasil dihapus.');
    }
}
