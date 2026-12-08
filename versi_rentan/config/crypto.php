<?php

$dataKey = (string) env('APP_DATA_KEY', '');

if ($dataKey !== '' && ! preg_match('/^[0-9a-fA-F]{64}$/', $dataKey)) {
    throw new RuntimeException('APP_DATA_KEY harus berupa 64 karakter heksadesimal (256 bit).');
}

return [
    /*
    |--------------------------------------------------------------------------
    | Kunci Enkripsi Data Sensitif (AES-256-GCM)
    |--------------------------------------------------------------------------
    |
    | Kunci 256 bit dalam format 64 karakter heksadesimal dari variabel
    | lingkungan APP_DATA_KEY. Kunci ini terpisah dari APP_KEY milik Laravel.
    |
    */
    'data_key' => $dataKey,
];
