<?php

// Memanggil seluruh class.
require_once __DIR__ . '/src/Models/Media.php';
require_once __DIR__ . '/src/Models/Anime.php';
require_once __DIR__ . '/src/Models/Manga.php';
require_once __DIR__ . '/src/Models/User.php';
require_once __DIR__ . '/src/Services/MediaLibrary.php';

// Menggunakan namespace.
use FlipPlay\Models\Anime;
use FlipPlay\Models\Manga;
use FlipPlay\Models\User;
use FlipPlay\Services\MediaLibrary;

echo "====================================\n";
echo "       FLIPPLAY BACKEND ENGINE      \n";
echo "====================================\n";

// 1. Membuat objek media.
$anime1 = new Anime(
    'Attack on Titan',
    'Action',
    25,
    'Completed'
);

$anime2 = new Anime(
    'Haikyuu!!',
    'Sports',
    25,
    'Completed'
);

$manga1 = new Manga(
    'One Piece',
    'Adventure',
    1100,
    'Ongoing'
);

// 2. Membuat objek library.
$library = new MediaLibrary();

// 3. Menambahkan media ke library.
echo "\n=== MENAMBAHKAN MEDIA ===\n";

$library->addMedia($anime1);
$library->addMedia($anime2);
$library->addMedia($manga1);

// 4. Menampilkan seluruh media.
$library->showAll();

// 5. Mencari media berdasarkan judul.
echo "\n=== PENCARIAN MEDIA ===\n";

$keyword = 'Haikyuu';

$foundMedia = $library->searchByTitle($keyword);

if ($foundMedia !== null) {
    echo "Media ditemukan:\n";
    echo $foundMedia->getDetail() . "\n";
} else {
    echo "Media '{$keyword}' tidak ditemukan.\n";
}

// 6. Membuat pengguna.
$user = new User('Rama');

// 7. Menambahkan media ke koleksi pengguna.
echo "\n=== TAMBAH KE KOLEKSI ===\n";

$user->addToCollection($anime1);
$user->addToCollection($manga1);

// Simulasi menambahkan media yang sama.
$user->addToCollection($anime1);

// 8. Menampilkan koleksi pengguna.
$user->showCollection();

echo "\n====================================\n";
echo "      SIMULASI FLIPPLAY SELESAI     \n";
echo "====================================\n";

