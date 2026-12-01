<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class ArsipSuratController extends Controller
{
    public function index()
    {
        $suratMasuk = SuratMasuk::latest()->get();

        $suratKeluar = SuratKeluar::where('status', 'arsip')
            ->latest()
            ->get();

        return view('arsip.index', compact(
            'suratMasuk',
            'suratKeluar'
        ));
    }
}
