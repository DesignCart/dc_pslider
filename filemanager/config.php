<?php
/**
 * DC Filemanager - konfiguracja.
 * Katalog obrazow: /img/dc_filemenager (w PrestaShop), inaczej lokalny fallback.
 */
$rootDir = (defined('_PS_ROOT_DIR_') ? _PS_ROOT_DIR_ . '/img/dc_filemenager' : __DIR__ . '/img/dc_filemanager');
return [
    'root_dir'  => $rootDir,
    'max_size'  => 3 * 1024 * 1024, // 3 MB
    'allowed'   => ['jpg', 'jpeg', 'webp', 'png'],
    'mimes'     => [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'webp' => ['image/webp'],
        'png'  => ['image/png'],
    ],
];
