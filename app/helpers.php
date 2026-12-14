<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(string|Carbon|null $waktu, string $pola = 'D MMMM YYYY'): string
    {
        return Carbon::parse($waktu)->locale('id')->isoFormat($pola);
    }
}