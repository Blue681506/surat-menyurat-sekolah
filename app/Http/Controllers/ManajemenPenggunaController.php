<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManajemenPenggunaController extends Controller
{
    // Menampilkan daftar pengguna
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $pengguna = User::orderBy('id_user', 'desc')->get();

        return view('manajemen_pengguna.index', compact('pengguna'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        $this->hanyaAdmin();

        return view('manajemen_pengguna.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $this->hanyaAdmin();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,tu,kepsek,guru',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        User::create($validated);

        return redirect()
            ->route('manajemen-pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit($id)
    {
        $this->hanyaAdmin();

        $user = User::findOrFail($id);

        return view('manajemen_pengguna.edit', compact('user'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, $id)
    {
        $this->hanyaAdmin();

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,tu,kepsek,guru',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Jangan mengubah password jika kolom dikosongkan
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        // Admin tidak boleh menonaktifkan akunnya sendiri
        if (
            $user->id_user == auth()->id() &&
            $validated['status'] === 'nonaktif'
        ) {
            return back()
                ->withInput()
                ->withErrors(['status' => 'Kamu tidak dapat menonaktifkan akun sendiri.']);
        }

        // Melindungi Admin terakhir
        if (
            $user->role === 'admin' &&
            $user->status === 'aktif' &&
            (
                $validated['role'] !== 'admin' ||
                $validated['status'] !== 'aktif'
            )
        ) {
            $jumlahAdminAktif = User::where('role', 'admin')
                ->where('status', 'aktif')
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return back()
                    ->withInput()
                    ->withErrors(['role' => 'Admin aktif terakhir tidak boleh diubah atau dinonaktifkan.']);
            }
        }

        $user->update($validated);

        return redirect()
            ->route('manajemen-pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy($id)
    {
        $this->hanyaAdmin();

        $user = User::findOrFail($id);

        if ($user->id_user == auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === 'admin' && $user->status === 'aktif') {
            $jumlahAdminAktif = User::where('role', 'admin')
                ->where('status', 'aktif')
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return back()->with('error', 'Admin aktif terakhir tidak boleh dihapus.');
            }
        }

        $user->delete();

        return redirect()
            ->route('manajemen-pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    // Pemeriksaan hak akses
    private function hanyaAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Hanya Admin yang dapat mengelola pengguna.'
        );
    }
}
