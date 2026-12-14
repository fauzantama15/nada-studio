<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        User::create([
            'username' => 'admin',
            'nama' => 'Fauzan Tama Filiang',
            'password' => Hash::make('admin123'),
        ]);

        $data = [
            ['gitar_elektrik', 'Gitar Elektrik Semi Hollow', 'Gitar', 'Baik', 'Tersedia', 'Fender', 150000],
            ['gitar_akustik', 'Gitar Akustik FG800', 'Gitar', 'Baik', 'Tersedia', 'Yamaha', 75000],
            ['bass_elektrik', 'Bass Elektrik SR300E', 'Bass', 'Baik', 'Disewakan', 'Ibanez', 120000],
            ['synth_analog', 'Synth Analog 61 Tuts', 'Keyboard', 'Baik', 'Tersedia', 'Oberheim', 200000],
            ['piano_digital', 'Digital Piano FP30X', 'Keyboard', 'Baik', 'Tersedia', 'Roland', 250000],
            ['drum_akustik', 'Drum Set AQ2 Stage', 'Drum', 'Baik', 'Tersedia', 'Sonor', 450000],
            ['drum_elektrik', 'TD17KVX Drum Kit', 'Drum', 'Perlu Servis', 'Diperbaiki', 'Roland', 300000],
            ['amplifier', 'Combo Twin Reverb', 'Amplifier', 'Perlu Servis', 'Tersedia', 'Fender', 180000],
            ['mikrofon', 'Vokal Dinamis SM58', 'Mikrofon', 'Baik', 'Tersedia', 'Shure', 50000],
            ['cajon', 'Cajon Flamenco', 'Perkusi', 'Baik', 'Tersedia', 'Meinl', 60000],
            ['pedal', 'Phase Shifter PH3', 'Aksesori', 'Baik', 'Tersedia', 'Boss', 45000],
            ['kabel_instrumen', 'Kabel Instrumen 6 Meter', 'Aksesori', 'Rusak Ringan', 'Nonaktif', 'Planet Waves', 25000],
            ['mikrofon', 'Vokal Karbon C1', 'Mikrofon', 'Baik', 'Disewakan', 'Behringer', 55000],
            ['pedal', 'Overdrive ST9', 'Aksesori', 'Rusak Ringan', 'Diperbaiki', 'Ibanez', 40000],
            ['cajon', 'Cajon Snare Birch', 'Perkusi', 'Baik', 'Tersedia', 'Tama', 65000],
            ['gitar_akustik', 'Gitar Klasik C40', 'Gitar', 'Baik', 'Tersedia', 'Yamaha', 60000],
            ['synth_analog', 'Mini Synth 37 Tuts', 'Keyboard', 'Baik', 'Disewakan', 'Korg', 175000],
            ['drum_elektrik', 'Sampling Pad SPD30', 'Perkusi', 'Rusak Berat', 'Nonaktif', 'Roland', 90000],
        ];

        foreach ($data as $i => [$berkas, $nama, $jenis, $kondisi, $status, $merk, $harga]) {
            Alat::create([
                'kode_alat' => 'ALT'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
                'gambar' => 'alat/'.$berkas.'.jpg',
                'nama_alat' => $nama,
                'jenis' => $jenis,
                'kondisi' => $kondisi,
                'status' => $status,
                'merk' => $merk,
                'harga_sewa' => $harga,
            ]);
        }
    }
}
