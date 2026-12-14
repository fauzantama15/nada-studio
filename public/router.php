<?php

/**
 * Router untuk `php -S` di Wasmer Edge. Tanpa ini PHP built-in server
 * mengembalikan 404 untuk URL berekstensi (.jpg, .pdf) yang bukan berkas
 * statis, sehingga rute Laravel seperti /storage/{path} tidak pernah kena.
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__.$path;

if ($path !== '/' && is_file($file)) {
    return false; // biarkan server menyajikan berkas statis
}

require __DIR__.'/index.php';
