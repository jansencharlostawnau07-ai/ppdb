<?php

return [

    'admin_emails' => env('PPDB_ADMIN_EMAILS', ''),

    'nomor_rekening' => '6617710032',
    'nama_rekening' => 'YPSB SMA STO PAULUS',
    'bank' => 'BNI',

    'biaya' => [
        'dpp' => 8000000,
        'spp_juli_2027' => 725000,
        'batas_pelunasan' => '2027-07-31',
    ],

    'diskon' => [
        'Y' => 25, // YPSB
        'S' => 15, // Suster
        'U' => 10, // Umum
    ],

    'gelombang' => [
        '1' => ['mulai' => '2026-10-01', 'selesai' => '2026-12-18'],
        '2' => ['mulai' => '2027-01-04', 'selesai' => '2027-03-31'],
    ],

    'status' => ['pending', 'diverifikasi', 'diterima', 'ditolak'],

    'throttle' => [
        'login' => 5,
        'daftar' => 10,
        'cek' => 20,
        'sukses_kartu_kwitansi' => 60,
    ],
];
