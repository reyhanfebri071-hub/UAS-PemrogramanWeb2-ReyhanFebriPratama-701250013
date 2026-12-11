<?php
require_once __DIR__ . '/../classes/Produk.php';
require_once __DIR__ . '/../classes/Keranjang.php';
require_once __DIR__ . '/../classes/Transaksi.php';
session_start();

function rupiah(int $n): string { return 'Rp' . number_format($n, 0, ',', '.'); }

// Data barang (id, nama, harga, stok, ikon, kategori)
$data = [
    [1, 'Indomie Goreng', 3500, 40, '🍜', 'Makanan'],
    [2, 'Air Mineral 600ml', 4000, 50, '💧', 'Minuman'],
    [3, 'Roti Tawar', 16000, 12, '🍞', 'Makanan'],
    [4, 'Susu UHT 250ml', 7500, 24, '🥛', 'Minuman'],
    [5, 'Telur (butir)', 2500, 60, '🥚', 'Makanan'],
    [6, 'Teh Botol', 5000, 30, '🧃', 'Minuman'],
    [7, 'Kopi Sachet', 2000, 80, '☕', 'Minuman'],
    [8, 'Sabun Mandi', 4500, 20, '🧼', 'Rumah Tangga'],
    [9, 'Keripik Kentang', 11000, 15, '🥔', 'Makanan'],
    [10, 'Minyak Goreng 1L', 18000, 10, '🛢️', 'Rumah Tangga'],
];

// Bangun katalog (PERULANGAN foreach), stok diambil dari session bila sudah berkurang
$katalog = [];
foreach ($data as [$id, $nama, $harga, $stok, $ikon, $kat]) {
    $stokNow = $_SESSION['stok'][$id] ?? $stok;
    $katalog[$id] = new Produk($id, $nama, $harga, $stokNow, $ikon, $kat);
}

if (!isset($_SESSION['keranjang'])) { $_SESSION['keranjang'] = new Keranjang(); }
$keranjang = $_SESSION['keranjang'];
