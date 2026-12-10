<?php

/*
|--------------------------------------------------------------------------
| Identitas Toko (UMKM)
|--------------------------------------------------------------------------
| ⚠️ ISI SENDIRI: semua nilai di bawah masih contoh/demo.
| Ganti dengan data asli toko UMKM kalian (misalnya toko Shopee hiosupplies.id).
| Bisa juga diatur lewat file .env tanpa mengubah file ini.
*/

return [
    'nama' => env('TOKO_NAMA', 'Cahaya Sembahyang'),
    'tagline' => env('TOKO_TAGLINE', 'Premium Spiritual Supplies'),
    'tahun_berdiri' => (int) env('TOKO_TAHUN_BERDIRI', 1994),
    'alamat' => env('TOKO_ALAMAT', 'Jl. Pancoran No. 42, Glodok, Taman Sari, Jakarta Barat 11120'),
    'telepon' => env('TOKO_TELEPON', '(021) 692-8472'),
    // Nomor WhatsApp format internasional TANPA tanda + atau spasi, contoh: 6281234567890
    'whatsapp' => env('TOKO_WHATSAPP', '6281234567890'),
    'email' => env('TOKO_EMAIL', 'halo@cahayasembahyang.com'),
    'instagram' => env('TOKO_INSTAGRAM', ''),
    'shopee' => env('TOKO_SHOPEE', 'https://shopee.co.id/hiosupplies.id'),
    'ongkir_gratis_min' => (int) env('TOKO_ONGKIR_GRATIS_MIN', 500000),

    // Hitung mundur Imlek berikutnya (Imlek 2578 Kongzili = Sabtu, 6 Februari 2027)
    'imlek' => [
        'tanggal' => env('TOKO_IMLEK_TANGGAL', '2027-02-06T00:00:00+07:00'),
        'label' => env('TOKO_IMLEK_LABEL', 'Imlek 2578 Kongzili'),
        'shio' => env('TOKO_IMLEK_SHIO', 'Tahun Kambing Api'),
    ],
];
