<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'kode_alat', 'gambar', 'nama_alat', 'jenis',
        'kondisi', 'status', 'merk', 'harga_sewa',
    ];

    public const JENIS = [
        'Gitar', 'Bass', 'Keyboard', 'Drum', 'Perkusi',
        'Amplifier', 'Mikrofon', 'Aksesori',
    ];

    public const KONDISI = ['Baik', 'Perlu Servis', 'Rusak Ringan', 'Rusak Berat'];

    public const STATUS = ['Tersedia', 'Disewakan', 'Diperbaiki', 'Nonaktif'];

    protected function casts(): array
    {
        return ['harga_sewa' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $alat) {
            if (blank($alat->kode_alat)) {
                $urut = (int) (static::max('id') ?? 0) + 1;
                $alat->kode_alat = 'ALT'.str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function scopeSiapSewa(Builder $query): Builder
    {
        return $query->where('status', 'Tersedia');
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when(filled($kata), function (Builder $q) use ($kata) {
            $q->where(function (Builder $inner) use ($kata) {
                $inner->where('nama_alat', 'like', "%{$kata}%")
                    ->orWhere('merk', 'like', "%{$kata}%")
                    ->orWhere('kode_alat', 'like', "%{$kata}%");
            });
        });
    }

    public function getRuteAttribute(): string
    {
        return route('publik.detail', $this->kode_alat);
    }

    public function getGambarUrlAttribute(): string
    {
        return filled($this->gambar) && \Storage::disk('public')->exists($this->gambar)
            ? asset('storage/'.$this->gambar)
            : asset('img/placeholder.svg');
    }

    public function getStatusNadaAttribute(): string
    {
        return match ($this->status) {
            'Tersedia' => 'baik',
            'Disewakan' => 'info',
            'Diperbaiki' => 'waspada',
            default => 'redup',
        };
    }

    public function getKondisiNadaAttribute(): string
    {
        return match ($this->kondisi) {
            'Baik' => 'baik',
            'Perlu Servis' => 'waspada',
            'Rusak Ringan' => 'waspada',
            default => 'bahaya',
        };
    }
}