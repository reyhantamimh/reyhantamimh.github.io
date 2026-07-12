<?php

/**
 * =========================================================================
 *  DATA PORTOFOLIO
 * =========================================================================
 *  Ini adalah SATU-SATUNYA file yang perlu Anda edit untuk mengganti isi
 *  website. Anda tidak perlu menyentuh file di folder /classes atau
 *  index.php sama sekali.
 *
 *  1. Ganti data di $profileData dengan data diri Anda.
 *  2. Tambah / hapus / ubah item di dalam $projectsData untuk mengatur
 *     daftar portofolio Anda. Copy salah satu blok array, lalu ubah
 *     isinya sesuai karya Anda.
 * =========================================================================
 */

$profileData = [
    'name'    => 'Reyhan Tamim Harahap',
    'role'    => 'Passionate about Web Development and Mobile App Development.',
    'tagline' => 'Mengembangkan aplikasi web dan mobile melalui pembelajaran dan proyek nyata.',
    'bio'     => 'Saya adalah mahasiswa S1 Teknik Informatika Universitas Trilogi yang memiliki ketertarikan pada pengembangan aplikasi web, mobile, dan desain UI/UX. 
    Saya senang membangun solusi digital yang tidak hanya berfungsi dengan baik, tetapi juga memberikan pengalaman pengguna yang nyaman. 
    Saat ini saya terus mengembangkan kemampuan melalui berbagai proyek akademik dan proyek pribadi untuk memperdalam keterampilan di bidang software development. ',
               
    'skills'  => ['PHP', 'JavaScript', 'HTML & CSS', 'Unity', 'Android Studio', 'Dart', 'MySQL'],
    // Cukup isi Email di sini saja (tidak perlu field email terpisah).
    // Boleh ditulis dengan atau tanpa awalan "mailto:" — sistem akan
    // menambahkannya otomatis supaya link Email langsung membuka
    // aplikasi email saat diklik.
    //
    // SETIAP ITEM SOSIAL WAJIB DITULIS DALAM BENTUK:
    //      'Label' => [
    //          'url'  => '...',                          // tautan tujuan
    //          'icon' => 'assets/images/icons/nama.png',  // logo yang dipakai
    //      ],
    //
    // Taruh file gambar logonya di folder assets/images/icons/, lalu
    // sesuaikan nama file pada 'icon'. Untuk menambah item sosial baru,
    // copy salah satu blok di bawah ini lalu ubah isinya.
    'socials' => [
        'Email' => [
            'url'  => 'mailto:reyhantamim.harahap@gmail.com',
            'icon' => 'assets/images/icons/email.png',
        ],
        'GitHub' => [
            'url'  => 'https://github.com/reyhantamimh',
            'icon' => 'assets/images/icons/github.png',
        ],
        'LinkedIn' => [
            'url'  => 'https://linkedin.com/in/username',
            'icon' => 'assets/images/icons/linkedin.png',
        ],
        // Ganti "username" di bawah dengan username Instagram Anda.
        'Instagram' => [
            'url'  => 'https://instagram.com/reyhantmm',
            'icon' => 'assets/images/icons/instagram.png',
        ],
    ],
    // Foto ini dipakai otomatis di 2 tempat: sebagai potret berlapis
    // (foto tajam + bayangan duotone bertitik) di hero, DAN di bagian
    // Profil di bawahnya. Cukup isi sekali di sini, tidak perlu 2 file.
    // Kosongkan 'photo' jika belum punya foto — bagian Profil akan
    // otomatis menampilkan inisial nama, dan hero tampil tanpa foto.
    // Contoh isi: 'assets/images/foto-saya.jpg'
    // Rekomendasi: foto potret (vertikal/setengah badan), wajah terlihat
    // jelas, resolusi minimal ~800x1000px. Ukuran file besar tetap aman —
    // tata letak sudah dikunci proporsional dan tidak akan meluber.
    'photo'   => 'assets/images/profil/profil3.png',
];

/**
 * Setiap baris di bawah ini adalah satu karya/proyek.
 * Format tiap item:
 *   'title'       => Judul proyek
 *   'category'    => Kategori (bebas, mis. 'Web', 'Mobile', 'Desain')
 *   'year'        => Tahun pengerjaan (format string, mis. '2025')
 *   'description' => Deskripsi singkat proyek
 *   'tags'        => Daftar teknologi/tool yang dipakai
 *   'images'      => Path gambar, bisa 0, 1, atau 2 foto, mis.
 *                     ['assets/images/karya-1.png', 'assets/images/karya-1b.png']
 *                     Kosongkan array ini ('images' => []) jika belum ada foto.
 *                     Jika diisi 2 foto, akan muncul tombol kecil di pojok
 *                     kanan bawah untuk berpindah ke foto kedua.
 *   'link'        => URL demo/repo (boleh null jika tidak ada)
 */
$projectsData = [
    [
        'title'       => 'Aplikasi Kasir MarketKu',
        'category'    => 'Mobile',
        'year'        => '',
        'description' => 'Aplikasi mobile untuk mencatat stok barang, transaksi digital, dan catatan pemasukan.',               
        'tags'        => ['Android Studio', 'Flutter', 'SQLite'],
        'images'      => ['assets/images/marketku/MarketKu1.jpeg','assets/images/marketku/MarketKu2.jpeg','assets/images/marketku/MarketKu3.jpeg',
                         'assets/images/marketku/MarketKu4.jpeg','assets/images/marketku/MarketKu5.jpeg'],
        'link'        => 'https://github.com/reyhantamimh/Marketku',
    ],
    [
        'title'       => 'Aplikasi 3D Properti ReyProps',
        'category'    => 'Mobile',
        'year'        => '',
        'description' => 'AR visualisasi 3D sebuah rumah atau bangunan dengan marker.',
        'tags'        => ['Unity', 'Vuforia', 'SketchUp', '3D'],
        'images'      => ['assets/images/reyprops/reyprops1.jpeg','assets/images/reyprops/reyprops2.png'],
        'link'        => 'https://github.com/reyhantamimh/3D-AR-Properti',
    ],
     [
        'title'       => 'Aplikasi Game Puzzle Go Block!',
        'category'    => 'Mobile',
        'year'        => '',
        'description' => 'Game Puzzle dengan papan 8x8 memiliki fitur menarik seperti bom, laser,dan meteor.',
        'tags'        => ['Python', 'Puzzle', 'Strategy'],
        'images'      => ['assets/images/goblock/menu.png','assets/images/goblock/gameplay.png'],
        'link'        => 'https://github.com/reyhantamimh/Go-Block-',
    ],
    
];

return [
    'profile'  => $profileData,
    'projects' => $projectsData,
];
