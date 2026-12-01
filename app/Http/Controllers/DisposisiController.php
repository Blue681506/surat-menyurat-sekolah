<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    // Menampilkan daftar disposisi
    public function index()
    {
        $query = Disposisi::with([
            'suratMasuk',
            'pengirim',
            'penerima'
        ]);

        // Guru hanya melihat disposisi miliknya
        if (auth()->user()->role === 'guru') {
            $query->where('id_penerima', auth()->id());
        }

        $disposisi = $query->latest()->get();

        return view('disposisi.index', compact('disposisi'));
    }

    // Form tambah disposisi hanya untuk Kepala Sekolah
    public function create()
    {
        if (auth()->user()->role !== 'kepsek') {
            abort(403, 'Hanya Kepala Sekolah yang dapat membuat disposisi.');
        }

        $suratMasuk = SuratMasuk::latest()->get();

        $penerima = User::where('role', 'guru')
            ->where('status', 'aktif')
            ->get();

        return view('disposisi.create', compact(
            'suratMasuk',
            'penerima'
        ));
    }

    // Menyimpan disposisi hanya untuk Kepala Sekolah
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'kepsek') {
            abort(403, 'Hanya Kepala Sekolah yang dapat membuat disposisi.');
        }

        $validated = $request->validate([
            'id_surat_m' => 'required|exists:surat_masuk,id_surat_m',
            'id_penerima' => [
                'required',
                'exists:users,id_user',
                function ($attribute, $value, $fail) {
                    $penerima = User::find($value);

                    if (!$penerima || $penerima->role !== 'guru' || $penerima->status !== 'aktif') {
                        $fail('Penerima harus merupakan Guru yang aktif.');
                    }
                },
            ],
            'isi_disposisi' => 'required|string',
            'tgl_disposisi' => 'required|date',
            'batas_tindak_lanjut' => 'nullable|date|after_or_equal:tgl_disposisi',
        ]);

        $validated['id_pengirim'] = auth()->id();
        $validated['status_tindak_lanjut'] = 'belum';

        Disposisi::create($validated);

        return redirect()
            ->route('disposisi.index')
            ->with('success', 'Disposisi berhasil disimpan!');
    }

    // Memperbarui tindak lanjut oleh Guru
    public function updateTindakLanjut(Request $request, $id)
    {
        $disposisi = Disposisi::findOrFail($id);

        // Guru hanya boleh mengubah disposisi miliknya
        if (
            auth()->user()->role !== 'guru' ||
            $disposisi->id_penerima != auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses.');
        }

        $validated = $request->validate([
            'status_tindak_lanjut' => 'required|in:proses,selesai',
            'catatan_tindak_lanjut' => 'nullable|string',
        ]);

        $disposisi->update($validated);

        return redirect()
            ->route('disposisi.index')
            ->with('success', 'Tindak lanjut berhasil diperbarui!');
    }
}
