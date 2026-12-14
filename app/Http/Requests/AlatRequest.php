<?php

namespace App\Http\Requests;

use App\Models\Alat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'nama_alat' => ['required', 'string', 'min:3', 'max:120'],
            'jenis' => ['required', Rule::in(Alat::JENIS)],
            'kondisi' => ['required', Rule::in(Alat::KONDISI)],
            'status' => ['required', Rule::in(Alat::STATUS)],
            'merk' => ['required', 'string', 'min:2', 'max:80'],
            'harga_sewa' => ['required', 'integer', 'min:0', 'max:100000000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_alat' => 'nama alat',
            'jenis' => 'jenis',
            'kondisi' => 'kondisi',
            'status' => 'status',
            'merk' => 'merk',
            'harga_sewa' => 'harga sewa',
            'gambar' => 'gambar',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.min' => 'Nama alat minimal 3 karakter.',
            'jenis.required' => 'Pilih salah satu jenis alat.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'merk.required' => 'Merk alat wajib diisi.',
            'harga_sewa.required' => 'Harga sewa wajib diisi.',
            'harga_sewa.integer' => 'Harga sewa berupa angka tanpa titik.',
            'gambar.image' => 'Berkas gambar tidak valid.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}