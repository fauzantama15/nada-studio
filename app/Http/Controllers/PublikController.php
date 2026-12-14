<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublikController extends Controller
{
    public function beranda(Request $request): View
    {
        $kata = $request->string('cari')->trim()->value();

        $ringkasan = [
            'total' => Alat::count(),
            'siap' => Alat::siapSewa()->count(),
            'jenis' => Alat::distinct()->count('jenis'),
            'merk' => Alat::distinct()->count('merk'),
        ];

        return view('publik.beranda', [
            'kata' => $kata,
            'ringkasan' => $ringkasan,
            'sorot' => Alat::siapSewa()->orderByDesc('harga_sewa')->first(),
            'unggulan' => Alat::siapSewa()->latest()->take(3)->get(),
            'jenisList' => Alat::select('jenis')->distinct()->orderBy('jenis')->pluck('jenis'),
            'jumlahPerJenis' => Alat::selectRaw('jenis, count(*) as jumlah')->groupBy('jenis')->pluck('jumlah', 'jenis'),
        ]);
    }

    public function katalog(Request $request): View
    {
        $kata = $request->string('cari')->trim()->value();
        $jenis = $request->string('jenis')->trim()->value();
        $status = $request->string('status')->trim()->value();

        $daftar = Alat::query()
            ->cari($kata)
            ->when(filled($jenis), fn ($q) => $q->where('jenis', $jenis))
            ->when(filled($status), fn ($q) => $q->where('status', $status))
            ->orderBy('nama_alat')
            ->paginate(9)
            ->withQueryString();

        return view('publik.katalog', [
            'daftar' => $daftar,
            'kata' => $kata,
            'jenis' => $jenis,
            'status' => $status,
        ]);
    }

    public function detail(Alat $alat): View
    {
        return view('publik.detail', [
            'alat' => $alat,
            'serupa' => Alat::where('jenis', $alat->jenis)
                ->whereKeyNot($alat->getKey())
                ->take(3)
                ->get(),
        ]);
    }

    public function tentang(): View
    {
        return view('publik.tentang', [
            'ringkasan' => [
                'total' => Alat::count(),
                'siap' => Alat::siapSewa()->count(),
                'jenis' => Alat::distinct()->count('jenis'),
                'merk' => Alat::distinct()->count('merk'),
            ],
        ]);
    }
}