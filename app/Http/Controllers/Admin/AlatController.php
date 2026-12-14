<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlatRequest;
use App\Models\Alat;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlatController extends Controller
{
    public function beranda(): View
    {
        $perJenis = Alat::selectRaw('jenis, count(*) as jumlah')->groupBy('jenis')->orderByDesc('jumlah')->get();
        $perStatus = Alat::selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('admin.beranda', [
            'total' => Alat::count(),
            'siap' => Alat::siapSewa()->count(),
            'disewakan' => (int) ($perStatus['Disewakan'] ?? 0),
            'perluPerhatian' => Alat::whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat', 'Perlu Servis'])->count(),
            'perJenis' => $perJenis,
            'perStatus' => $perStatus,
            'kondisiRawan' => Alat::whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat', 'Perlu Servis'])->latest()->take(5)->get(),
            'terbaru' => Alat::latest()->take(5)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $kata = $request->string('cari')->trim()->value();
        $urut = $request->string('urut')->trim()->value() ?: 'terbaru';

        $daftar = Alat::query()
            ->cari($kata)
            ->when(filled($request->input('jenis')), fn ($q) => $q->where('jenis', $request->input('jenis')))
            ->when(filled($request->input('status')), fn ($q) => $q->where('status', $request->input('status')))
            ->when($urut === 'nama', fn ($q) => $q->orderBy('nama_alat'))
            ->when($urut === 'harga', fn ($q) => $q->orderByDesc('harga_sewa'))
            ->when($urut === 'terbaru', fn ($q) => $q->latest())
            ->paginate(10)
            ->withQueryString();

        return view('admin.alat.index', [
            'daftar' => $daftar,
            'kata' => $kata,
            'urut' => $urut,
        ]);
    }

    public function create(): View
    {
        return view('admin.alat.form', [
            'alat' => new Alat(['kondisi' => 'Baik', 'status' => 'Tersedia', 'harga_sewa' => 0]),
            'judul' => 'Tambah Alat',
        ]);
    }

    public function store(AlatRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('gambar');
        $data['gambar'] = $this->simpanGambar($request);

        $alat = Alat::create($data);

        return redirect()->route('admin.alat.index')
            ->with('sukses', "Alat {$alat->nama_alat} berhasil ditambahkan.");
    }

    public function show(Alat $alat): View
    {
        return view('admin.alat.show', ['alat' => $alat]);
    }

    public function edit(Alat $alat): View
    {
        return view('admin.alat.form', [
            'alat' => $alat,
            'judul' => 'Ubah Alat',
        ]);
    }

    public function update(AlatRequest $request, Alat $alat): RedirectResponse
    {
        $data = $request->safe()->except('gambar');

        if ($gambar = $this->simpanGambar($request)) {
            $this->hapusGambar($alat->gambar);
            $data['gambar'] = $gambar;
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')
            ->with('sukses', "Data {$alat->nama_alat} berhasil diperbarui.");
    }

    public function destroy(Alat $alat): RedirectResponse
    {
        $nama = $alat->nama_alat;
        $this->hapusGambar($alat->gambar);
        $alat->delete();

        return redirect()->route('admin.alat.index')
            ->with('sukses', "Alat {$nama} berhasil dihapus.");
    }

    public function pdf(Request $request): Response
    {
        $daftar = Alat::query()
            ->cari($request->string('cari')->trim()->value())
            ->when(filled($request->input('jenis')), fn ($q) => $q->where('jenis', $request->input('jenis')))
            ->when(filled($request->input('status')), fn ($q) => $q->where('status', $request->input('status')))
            ->orderBy('nama_alat')
            ->get();

        $html = view('admin.alat.pdf', [
            'daftar' => $daftar,
            'dicetak' => now(),
            'filter' => collect($request->only('cari', 'jenis', 'status'))->filter()->all(),
        ])->render();

        $dompdf = new Dompdf(new Options(['isRemoteEnabled' => false, 'defaultFont' => 'DejaVu Sans']));
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $nama = 'laporan-alat-'.now()->format('Ymd-His').'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nama.'"',
        ]);
    }

    protected function simpanGambar(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        return $request->file('gambar')->store('alat', 'public');
    }

    protected function hapusGambar(?string $berkas): void
    {
        if (filled($berkas)) {
            Storage::disk('public')->delete($berkas);
        }
    }
}