<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    // Menampilkan daftar surat keluar
    public function index()
    {
        $suratKeluar = SuratKeluar::latest()->get();

        return view('surat_keluar.index', compact('suratKeluar'));
    }

    // Menampilkan formulir tambah surat keluar
    public function create()
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        return view('surat_keluar.create');
    }

    // Menyimpan surat keluar
    public function store(Request $request)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $request->validate([
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'tgl_surat' => 'required|date',
            'file_surat' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $filePath = $request->file('file_surat')
            ->store('surat-keluar', 'public');

        SuratKeluar::create([
            'no_surat' => null,
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'tgl_surat' => $request->tgl_surat,
            'file_surat' => $filePath,
            'status' => 'draft',
            'created_by' => Auth::user()->id_user,
        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    // Menampilkan formulir edit surat keluar
    public function edit($id)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $surat = SuratKeluar::findOrFail($id);

        if (!in_array($surat->status, ['draft', 'revisi'])) {
            abort(403, 'Surat ini tidak dapat diedit.');
        }

        return view('surat_keluar.edit', compact('surat'));
    }

    // Memperbarui surat keluar
    public function update(Request $request, $id)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $surat = SuratKeluar::findOrFail($id);

        if (!in_array($surat->status, ['draft', 'revisi'])) {
            abort(403, 'Surat ini tidak dapat diedit.');
        }

        $request->validate([
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'tgl_surat' => 'required|date',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = [
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'tgl_surat' => $request->tgl_surat,
        ];

        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')
                ->store('surat-keluar', 'public');

            if ($surat->file_surat) {
                Storage::disk('public')->delete($surat->file_surat);
            }

            $data['file_surat'] = $filePath;
        }

        $surat->update($data);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diperbarui.');
    }

    // Mengajukan surat keluar kepada Kepala Sekolah
    public function ajukan($id)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $surat = SuratKeluar::findOrFail($id);

        if (!in_array($surat->status, ['draft', 'revisi'])) {
            return back()->with('error', 'Surat tidak dapat diajukan.');
        }

        $surat->update([
            'status' => 'diajukan',
            'catatan_revisi' => null,
        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat berhasil diajukan kepada Kepala Sekolah.');
    }

    // Menyetujui surat dan membuat nomor surat otomatis
    public function setujui($id)
    {
        abort_unless(Auth::user()->role === 'kepsek', 403);

        DB::transaction(function () use ($id) {
            $surat = SuratKeluar::where('id_surat_k', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($surat->status !== 'diajukan') {
                abort(422, 'Surat belum diajukan atau sudah diproses.');
            }

            $tanggal = \Carbon\Carbon::parse($surat->tgl_surat);

            $tahun = $tanggal->format('Y');
            $bulan = $tanggal->format('m');

            $romawi = [
                '01' => 'I',
                '02' => 'II',
                '03' => 'III',
                '04' => 'IV',
                '05' => 'V',
                '06' => 'VI',
                '07' => 'VII',
                '08' => 'VIII',
                '09' => 'IX',
                '10' => 'X',
                '11' => 'XI',
                '12' => 'XII',
            ];

            $nomorTerakhir = SuratKeluar::whereNotNull('no_surat')
                ->whereYear('tgl_surat', $tahun)
                ->orderByRaw(
                    'CAST(SUBSTRING_INDEX(no_surat, "/", 1) AS UNSIGNED) DESC'
                )
                ->value('no_surat');

            $nomorUrut = $nomorTerakhir
                ? ((int) explode('/', $nomorTerakhir)[0]) + 1
                : 1;

            $noSurat = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT)
                . '/SMK/ESURAT/'
                . $romawi[$bulan]
                . '/'
                . $tahun;

            $surat->update([
                'no_surat' => $noSurat,
                'status' => 'disetujui',
                'catatan_revisi' => null,
            ]);
        });

        return redirect()
            ->route('surat-keluar.index')
            ->with(
                'success',
                'Surat berhasil disetujui dan nomor surat berhasil dibuat otomatis.'
            );
    }

    // Meminta revisi surat keluar
    public function revisi(Request $request, $id)
    {
        abort_unless(Auth::user()->role === 'kepsek', 403);

        $request->validate([
            'catatan_revisi' => 'required|string|max:1000',
        ]);

        $surat = SuratKeluar::findOrFail($id);

        if ($surat->status !== 'diajukan') {
            return back()->with('error', 'Surat belum diajukan atau sudah diproses.');
        }

        $surat->update([
            'status' => 'revisi',
            'catatan_revisi' => $request->catatan_revisi,
        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat dikembalikan kepada TU untuk direvisi.');
    }

    // Menandai surat sudah dikirim
    public function kirim($id)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $surat = SuratKeluar::findOrFail($id);

        if ($surat->status !== 'disetujui') {
            return back()->with('error', 'Hanya surat yang sudah disetujui yang dapat dikirim.');
        }

        $surat->update([
            'status' => 'dikirim',
        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Status surat berhasil diubah menjadi Dikirim.');
    }

    // Mengarsipkan surat yang sudah dikirim
    public function arsipkan($id)
    {
        abort_unless(in_array(Auth::user()->role, ['tu', 'admin']), 403);

        $surat = SuratKeluar::findOrFail($id);

        if ($surat->status !== 'dikirim') {
            return back()->with('error', 'Hanya surat yang sudah dikirim yang dapat diarsipkan.');
        }

        $surat->update([
            'status' => 'arsip',
        ]);

        return redirect()
            ->route('surat-keluar.index')
            ->with('success', 'Surat berhasil dimasukkan ke arsip.');
    }
}
