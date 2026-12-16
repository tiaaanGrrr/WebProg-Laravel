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

    /*
    | Paket Custom & Simulasi Altar
    | "kebutuhan" = kelompok perlengkapan sembahyang. Satu kebutuhan bisa mencakup beberapa kategori produk.
    | Diskon paket custom tergantung berapa banyak kebutuhan berbeda yang dipilih pembeli.
    */
    'kebutuhan' => [
        'meja' => ['label' => 'Meja Altar', 'kategori' => ['Meja Altar'], 'icon' => 'bi-table', 'wajib' => false,
            'saran' => 'Meja khusus membuat altar lebih rapi dan terhormat.'],
        'hiolo' => ['label' => 'Hiolo / Tempat Dupa', 'kategori' => ['Aksesoris Rupang'], 'icon' => 'bi-cup', 'wajib' => true,
            'saran' => 'Hio perlu ditancapkan di hiolo berisi abu agar aman dan rapi.'],
        'hio' => ['label' => 'Hio / Dupa', 'kategori' => ['Hio & Incense'], 'icon' => 'bi-fire', 'wajib' => true,
            'saran' => 'Hio adalah perlengkapan utama untuk memulai sembahyang.'],
        'lilin' => ['label' => 'Lilin', 'kategori' => ['Lilin Sembahyang'], 'icon' => 'bi-lightbulb', 'wajib' => true,
            'saran' => 'Sepasang lilin merah di kiri-kanan altar melambangkan penerangan.'],
        'persembahan' => ['label' => 'Tempat Persembahan', 'kategori' => ['Perlengkapan Persembahan'], 'icon' => 'bi-basket', 'wajib' => false,
            'saran' => 'Piring buah dan cangkir teh untuk menata persembahan.'],
        'kertas' => ['label' => 'Kertas Sembahyang', 'kategori' => ['Kertas Sembahyang'], 'icon' => 'bi-file-earmark', 'wajib' => false,
            'saran' => 'Kertas emas/perak dibakar sebagai penghormatan kepada leluhur.'],
        'minyak' => ['label' => 'Minyak Pelita', 'kategori' => ['Minyak Sembahyang'], 'icon' => 'bi-droplet', 'wajib' => false,
            'saran' => 'Minyak untuk pelita yang dinyalakan terus di altar.'],
    ],

    'paket_custom' => [
        // [minimal jumlah kebutuhan berbeda => diskon %], dibaca dari yang terbesar
        'diskon' => [3 => 5, 4 => 8, 5 => 12],
        'maks_item' => 30,
    ],

    /*
    | Profil wangi dupa / hio (ditampilkan di katalog & detail produk, bisa diubah admin per produk)
    */
    'aroma' => [
        'keluarga' => [
            'kayu' => ['label' => 'Kayu', 'icon' => 'bi-tree', 'ciri' => 'Hangat, dalam, dan menenangkan'],
            'bunga' => ['label' => 'Bunga', 'icon' => 'bi-flower1', 'ciri' => 'Manis, lembut, dan segar'],
            'rempah' => ['label' => 'Rempah', 'icon' => 'bi-cup-hot', 'ciri' => 'Hangat dan sedikit pedas'],
            'resin' => ['label' => 'Resin', 'icon' => 'bi-cloud-haze2', 'ciri' => 'Kuat, berasap, khas klenteng'],
            'herbal' => ['label' => 'Herbal', 'icon' => 'bi-wind', 'ciri' => 'Segar, ringan, dan bersih'],
        ],
        'intensitas' => [1 => 'Lembut', 2 => 'Sedang', 3 => 'Kuat'],
    ],
];
