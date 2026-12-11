<?php
require_once 'includes/init.php';

$aksi = $_POST['aksi'] ?? '';
$pesan = null;

switch ($aksi) {
    case 'tambah':
        $id = (int) ($_POST['id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);
        if (!isset($katalog[$id])) {
            $pesan = ['danger', 'Barang tidak ditemukan.'];
        } else {
            $err = $keranjang->tambah($katalog[$id], $qty);
            $pesan = $err ? ['danger', $err] : ['success', $katalog[$id]->getNama() . ' masuk keranjang.'];
        }
        break;

    case 'hapus':
        $keranjang->hapus((int) $_POST['id']);
        break;

    case 'reset':
        $keranjang->kosongkan();
        break;

    case 'bayar':
        $metode = $_POST['metode'] ?? 'tunai';
        $bayar = (int) ($_POST['bayar'] ?? 0);
        if ($keranjang->kosong()) {
            $pesan = ['danger', 'Keranjang masih kosong.'];
        } elseif (!in_array($metode, ['tunai', 'debit', 'qris'], true)) {
            $pesan = ['danger', 'Metode pembayaran tidak valid.'];
        } else {
            $trx = new Transaksi($keranjang, $metode, $bayar);
            if (!$trx->cukup()) {
                $pesan = ['danger', 'Uang bayar kurang ' . rupiah($trx->getTotal() - $bayar) . '.'];
            } else {
                foreach ($keranjang->getItems() as $id => $item) { // kurangi stok
                    $_SESSION['stok'][$id] = $item['produk']->getStok() - $item['qty'];
                }
                $_SESSION['struk'] = $trx;
                $_SESSION['riwayat'][] = ['no' => $trx->getNoStruk(), 'waktu' => $trx->getWaktu(), 'total' => $trx->getTotal()];
                $keranjang->kosongkan();
                header('Location: struk.php');
                exit;
            }
        }
        break;
}

$_SESSION['pesan'] = $pesan;
header('Location: index.php');
exit;
