<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Snappy PDF / Image Configuration
    |--------------------------------------------------------------------------
    |
    | Binary:
    |    Path ke executable wkhtmltopdf di sistem Anda.
    |    Windows default: C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe
    |    Linux   default: /usr/local/bin/wkhtmltopdf
    |
    | Download wkhtmltopdf: https://wkhtmltopdf.org/downloads.html
    |
    */

    'pdf' => [
        'enabled' => true,
        'binary'  => env('WKHTML_PDF_BINARY', 'C:/PROGRA~1/WKHTML~1/bin/WKHTML~2.EXE'),
        'timeout' => 30,
        'options' => [
            // Izinkan akses file lokal (diperlukan untuk aset inline)
            'enable-local-file-access' => true,
            // Encoding
            'encoding'                 => 'UTF-8',
            // Margin — nol karena sertifikat pakai full-bleed border
            'margin-top'    => 0,
            'margin-right'  => 0,
            'margin-bottom' => 0,
            'margin-left'   => 0,
            // Orientasi landscape
            'orientation'   => 'Landscape',
            // Ukuran kertas A4
            'page-size'     => 'A4',
            // Nonaktifkan header/footer bawaan wkhtmltopdf
            'no-outline'    => true,
            // Tingkatkan kualitas render
            'dpi'           => 150,
            'image-dpi'     => 150,
            'image-quality' => 95,
            // JavaScript — dinonaktifkan agar lebih cepat & aman
            'disable-javascript' => true,
        ],
        'env' => [],
    ],

    'image' => [
        'enabled' => true,
        'binary'  => env('WKHTML_IMG_BINARY', 'C:/PROGRA~1/WKHTML~1/bin/WKHTML~1.EXE'),
        'timeout' => false,
        'options' => [],
        'env'     => [],
    ],

];
