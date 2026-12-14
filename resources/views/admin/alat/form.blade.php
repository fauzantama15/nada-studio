@extends('layouts.admin')

@section('judul', $judul)
@section('keterangan', $alat->exists ? 'Perbarui data '.$alat->kode_alat.'.' : 'Lengkapi kolom bertanda bintang.')
@section('aksi')
    <a href="{{ route('admin.alat.index') }}" class="tbl tbl-garis tbl-kecil">Kembali ke daftar</a>
@endsection

@section('konten')
@if ($errors->any())
    <div class="notif salah" role="alert" style="align-items:flex-start">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="margin-top:2px"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.5"/></svg>
        <span>
            <b>Ada {{ $errors->count() }} kolom yang perlu diperbaiki.</b>
            <span class="d-block" style="margin-top:2px">Periksa pesan pada masing-masing kolom di bawah.</span>
        </span>
    </div>
@endif

<form action="{{ $alat->exists ? route('admin.alat.update', $alat) : route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($alat->exists)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-kepala"><h2>Identitas alat</h2></div>
                <div class="panel-isi">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="rubrik" for="nama_alat">Nama alat <span class="wajib">*</span></label>
                            <input id="nama_alat" type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" class="masuk @error('nama_alat') salah @enderror" placeholder="Contoh: Gitar Elektrik Semi Hollow" required aria-describedby="galat-nama">
                            @error('nama_alat') <span class="pesan-salah" id="galat-nama">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="rubrik" for="merk">Merk <span class="wajib">*</span></label>
                            <input id="merk" type="text" name="merk" value="{{ old('merk', $alat->merk) }}" class="masuk @error('merk') salah @enderror" placeholder="Contoh: Fender" required aria-describedby="galat-merk">
                            @error('merk') <span class="pesan-salah" id="galat-merk">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="rubrik" for="jenis">Jenis <span class="wajib">*</span></label>
                            <select id="jenis" name="jenis" class="masuk @error('jenis') salah @enderror" required>
                                <option value="">Pilih jenis</option>
                                @foreach (\App\Models\Alat::JENIS as $pilihan)
                                    <option value="{{ $pilihan }}" @selected(old('jenis', $alat->jenis) === $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                            @error('jenis') <span class="pesan-salah">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="rubrik" for="kondisi">Kondisi <span class="wajib">*</span></label>
                            <select id="kondisi" name="kondisi" class="masuk @error('kondisi') salah @enderror" required>
                                @foreach (\App\Models\Alat::KONDISI as $pilihan)
                                    <option value="{{ $pilihan }}" @selected(old('kondisi', $alat->kondisi) === $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                            @error('kondisi') <span class="pesan-salah">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="rubrik" for="status">Status <span class="wajib">*</span></label>
                            <select id="status" name="status" class="masuk @error('status') salah @enderror" required>
                                @foreach (\App\Models\Alat::STATUS as $pilihan)
                                    <option value="{{ $pilihan }}" @selected(old('status', $alat->status) === $pilihan)>{{ $pilihan }}</option>
                                @endforeach
                            </select>
                            @error('status') <span class="pesan-salah">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="rubrik" for="harga_sewa">Harga sewa per hari <span class="wajib">*</span></label>
                            <div class="d-flex align-items-center gap-2">
                                <span style="color:var(--ink-faint);font-size:14px">Rp</span>
                                <input id="harga_sewa" type="number" name="harga_sewa" min="0" step="1000" value="{{ old('harga_sewa', $alat->harga_sewa) }}" class="masuk @error('harga_sewa') salah @enderror" required aria-describedby="bantu-harga">
                            </div>
                            <span id="bantu-harga" class="d-block mt-1" style="font-size:12.5px;color:var(--ink-faint)">Tulis angka saja, tanpa titik pemisah.</span>
                            @error('harga_sewa') <span class="pesan-salah">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="rubrik" for="kode_alat">ID alat</label>
                            <input id="kode_alat" type="text" class="masuk" value="{{ $alat->kode_alat ?: 'Dibuat otomatis' }}" disabled>
                            <span class="d-block mt-1" style="font-size:12.5px;color:var(--ink-faint)">Format ALT diikuti tiga angka urut.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-kepala"><h2>Gambar alat</h2></div>
                <div class="panel-isi">
                    <div style="border-radius:12px;overflow:hidden;border:1px solid var(--line);background:#0f0f14;aspect-ratio:1;margin-bottom:16px">
                        <img id="pratinjau" src="{{ $alat->gambar_url }}" alt="Pratinjau gambar alat" style="width:100%;height:100%;object-fit:cover">
                    </div>
                    <label class="rubrik" for="gambar">Pilih berkas</label>
                    <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="masuk @error('gambar') salah @enderror" style="padding:10px;font-size:13px" aria-describedby="bantu-gambar">
                    <span id="bantu-gambar" class="d-block mt-2" style="font-size:12.5px;color:var(--ink-faint)">{{ $alat->exists ? 'Biarkan kosong bila gambar tidak diganti.' : 'Kosongkan bila gambar belum tersedia.' }} JPG, PNG, atau WEBP, ukuran maksimal 2 MB.</span>
                    @error('gambar') <span class="pesan-salah">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="d-flex flex-column gap-2 mt-4">
                <button type="submit" class="tbl tbl-utama tbl-lebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                    {{ $alat->exists ? 'Simpan perubahan' : 'Simpan alat' }}
                </button>
                <a href="{{ route('admin.alat.index') }}" class="tbl tbl-garis tbl-lebar">Batalkan</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('skrip')
<script>
    const masukan = document.getElementById('gambar');
    const pratinjau = document.getElementById('pratinjau');
    masukan.addEventListener('change', function () {
        const berkas = this.files && this.files[0];
        if (!berkas) return;
        pratinjau.src = URL.createObjectURL(berkas);
    });
</script>
@endpush