<?php

/*
| Varian hio / dupa dengan profil wangi.
| Dipakai oleh IncenseProductSeeder (dipanggil migrasi 2026_12_16_100000 dan ProductSeeder).
| Format: [nama, deskripsi, harga, stok, gambar, keluarga wangi, catatan wangi, intensitas 1-3, lama bakar (menit)]
| Produk yang namanya sudah ada hanya dilengkapi profil wanginya (kalau masih kosong).
*/

return [
    // Produk lama: dilengkapi profil wangi
    ['Hio Gaharu Wangi Lembut (Isi 300)', null, null, null, null, 'kayu', 'Gaharu (agarwood) yang dalam dan hangat dengan sedikit rasa manis, wangi klasik sembahyang.', 2, 50],
    ['Hio Cendana Australia Premium', null, null, null, null, 'kayu', 'Cendana Australia yang creamy, lembut, dan hangat, asapnya halus untuk ibadah harian.', 2, 45],

    // Varian baru
    ['Hio Melati Putih (Isi 200)', 'Hio berbahan serbuk kayu dan ekstrak melati, asap tipis dan tidak menyengat. Cocok untuk sembahyang pagi.', 65000, 60, 'hio-melati.jpg', 'bunga', 'Melati segar yang manis dan bersih, seperti taman di pagi hari.', 1, 40],
    ['Hio Mawar Merah (Isi 200)', 'Hio wangi mawar untuk altar rumah, memberi suasana hangat dan lembut.', 65000, 60, 'hio-mawar.jpg', 'bunga', 'Mawar merah yang manis-lembut dengan sentuhan madu.', 2, 40],
    ['Hio Teratai Suci (Isi 150)', 'Hio teratai yang melambangkan kesucian, sering dipakai saat sembahyang Ce It dan Cap Go.', 78000, 50, 'hio-teratai.jpg', 'bunga', 'Teratai lembut beraroma bedak dan air yang menenangkan.', 1, 45],
    ['Hio Cempaka Kuning (Isi 200)', 'Hio cempaka (champaca) dengan wangi bunga eksotis yang tahan lama di ruangan.', 70000, 50, 'hio-cempaka.jpg', 'bunga', 'Cempaka eksotis yang manis dan hangat, seperti bunga dan buah matang.', 2, 40],
    ['Hio Kayu Manis Hangat (Isi 200)', 'Hio rempah dengan kayu manis asli, memberi rasa hangat di ruangan saat musim hujan.', 72000, 50, 'hio-kayumanis.jpg', 'rempah', 'Kayu manis yang hangat, sedikit pedas, dengan manis karamel.', 3, 45],
    ['Hio Kemenyan Arab (Isi 100)', 'Hio kemenyan (benzoin) tradisional untuk sembahyang besar dan klenteng.', 95000, 40, 'hio-kemenyan.jpg', 'resin', 'Resin kemenyan yang kuat, berasap, dan balsamik, khas klenteng.', 3, 60],
    ['Hio Cendana Gaharu Campur (Isi 100)', 'Racikan premium cendana dan gaharu untuk Imlek dan hari besar.', 145000, 30, 'hio-campur.jpg', 'kayu', 'Perpaduan cendana yang creamy dan gaharu yang dalam, mewah dan tahan lama.', 2, 60],
    ['Hio Lavender Tenang (Isi 150)', 'Hio lavender beraroma herbal, cocok untuk meditasi dan sembahyang malam.', 68000, 50, 'hio-lavender.jpg', 'herbal', 'Lavender herbal yang segar dan menenangkan.', 1, 40],
    ['Hio Pandan Wangi (Isi 200)', 'Hio pandan dengan wangi yang akrab dan ringan, asap sedikit, aman untuk ruangan kecil.', 60000, 60, 'hio-pandan.jpg', 'herbal', 'Pandan yang manis dan segar, bersih dan ringan.', 1, 40],
];
