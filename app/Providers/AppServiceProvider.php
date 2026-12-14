<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Wasmer Edge menyajikan /app sebagai baca saja, jadi semua yang perlu
        // ditulis dialihkan ke volume /data. Di lokal /data tidak ada.
        if (is_dir('/data')) {
            $storage = '/data/storage';
            foreach (['framework/views', 'framework/sessions', 'framework/cache', 'logs', 'app/public'] as $dir) {
                is_dir("$storage/$dir") || mkdir("$storage/$dir", 0775, true);
            }
            $this->app->useStoragePath($storage);

            // Gambar bawaan ada di /app yang baca saja; salin sekali ke volume
            // supaya disk public bisa menerima unggahan baru.
            $seed = base_path('storage/app/public');
            if (is_dir($seed)) {
                foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($seed, \FilesystemIterator::SKIP_DOTS)) as $file) {
                    if (! $file->isFile()) {
                        continue;
                    }
                    $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($seed) + 1));
                    $target = "$storage/app/public/$rel";
                    is_dir(dirname($target)) || mkdir(dirname($target), 0775, true);
                    file_exists($target) || copy($file->getPathname(), $target);
                }
            }

            // SQLite di volume supaya perubahan data dari admin tersimpan.
            $db = '/data/database.sqlite';
            file_exists($db) || copy(database_path('seed.sqlite'), $db);
            config(['database.connections.sqlite.database' => $db]);
        }
    }

    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/components'));
    }
}