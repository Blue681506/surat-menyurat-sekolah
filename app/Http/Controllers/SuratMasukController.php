<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    // Memeriksa hak akses Admin dan TU
    private function hanyaAdminDanTU()
    {
        if (!in_array(auth()->user()->role, ['admin', 'tu'])) {
            abort(403, 'Kamu tidak memiliki akses untuk mengelola surat masuk.');
        }
    }

    // Menampilkan daftar surat masuk
    public function index()
    {
        $suratMasuk = SuratMasuk::latest()->get();

        return view('surat_masuk.index', compact('suratMasuk'));
    }

    // Menampilkan formulir tambah surat masuk
    public function create()
    {
        $this->hanyaAdminDanTU();

        return view('surat_masuk.create');
    }

    // Menyimpan data surat masuk
    public function store(Request $request)
    {
        $this->hanyaAdminDanTU();

        $validated = $request->validate([
            'no_surat' => 'required|string|max:255',
            'tgl_terima' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $file = $request->file('file_surat')
            ->store('surat_masuk', 'public');

        SuratMasuk::create([
            'no_surat' => $validated['no_surat'],
            'tgl_terima' => $validated['tgl_terima'],
            'pengirim' => $validated['pengirim'],
            'perihal' => $validated['perihal'],
            'file_surat' => $file,
            'keterangan' => $validated['keterangan'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    // Menampilkan detail surat masuk
    public function show($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        return view('surat_masuk.show', compact('suratMasuk'));
    }

    // Menampilkan formulir edit surat masuk
    public function edit($id)
    {
        $this->hanyaAdminDanTU();

        $suratMasuk = SuratMasuk::findOrFail($id);

        return view('surat_masuk.edit', compact('suratMasuk'));
    }

    // Memperbarui data surat masuk
    public function update(Request $request, $id)
    {
        $this->hanyaAdminDanTU();

        $suratMasuk = SuratMasuk::findOrFail($id);

        $validated = $request->validate([
            'no_surat' => 'required|string|max:255',
            'tgl_terima' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = [
            'no_surat' => $validated['no_surat'],
            'tgl_terima' => $validated['tgl_terima'],
            'pengirim' => $validated['pengirim'],
            'perihal' => $validated['perihal'],
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('file_surat')) {
            // Hapus file lama
            if ($suratMasuk->file_surat) {
                Storage::disk('public')->delete($suratMasuk->file_surat);
            }

            // Simpan file baru
            $data['file_surat'] = $request->file('file_surat')
                ->store('surat_masuk', 'public');
        }

        $suratMasuk->update($data);

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diperbarui.');
    }

    // Menghapus data surat masuk
    public function destroy($id)
    {
        $this->hanyaAdminDanTU();

        $suratMasuk = SuratMasuk::findOrFail($id);

        // Hapus file surat dari penyimpanan
        if ($suratMasuk->file_surat) {
            Storage::disk('public')->delete($suratMasuk->file_surat);
        }

        $suratMasuk->delete();

        return redirect()
            ->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus.');
    }
}
