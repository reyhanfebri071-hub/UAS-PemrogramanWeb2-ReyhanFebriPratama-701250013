<?php
require_once 'includes/init.php';
$t = $_SESSION['struk'] ?? null;
if (!$t) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk <?= $t->getNoStruk() ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet"></head>
<body><div class="container py-4"><div class="struk mx-auto p-4 border shadow-sm">
  <h1 class="h4 text-center fw-bold m-0">MINIMARKET</h1>
  <p class="text-center small m-0">Struk Pembayaran</p>
  <hr>
  <div class="small">No: <?= $t->getNoStruk() ?><br>Tanggal: <?= $t->getWaktu() ?><br>Metode: <?= $t->getMetode() ?></div>
  <hr>
  <?php foreach ($t->getItems() as $it): ?>
    <div><?= $it['produk']->getNama() ?></div>
    <div class="d-flex justify-content-between small"><span><?= $it['qty'] ?> x <?= rupiah($it['produk']->getHarga()) ?></span><span><?= rupiah($it['produk']->getHarga() * $it['qty']) ?></span></div>
  <?php endforeach; ?>
  <hr>
  <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= rupiah($t->getSubtotal()) ?></span></div>
  <?php if ($t->getDiskon() > 0): ?><div class="d-flex justify-content-between"><span>Diskon</span><span>-<?= rupiah($t->getDiskon()) ?></span></div><?php endif; ?>
  <?php if ($t->getBiayaAdmin() > 0): ?><div class="d-flex justify-content-between"><span>Biaya admin</span><span><?= rupiah($t->getBiayaAdmin()) ?></span></div><?php endif; ?>
  <div class="d-flex justify-content-between fw-bold"><span>Total</span><span><?= rupiah($t->getTotal()) ?></span></div>
  <div class="d-flex justify-content-between"><span>Uang bayar</span><span><?= rupiah($t->getBayar()) ?></span></div>
  <div class="d-flex justify-content-between fw-bold"><span>Kembalian</span><span><?= rupiah($t->getKembalian()) ?></span></div>
  <hr><p class="text-center fw-bold m-0">Terima Kasih Telah Berbelanja!</p>
  <div class="no-print d-grid gap-2 mt-3">
    <button onclick="window.print()" class="btn btn-hijau">Cetak struk</button>
    <a href="index.php" class="btn btn-outline-dark">Kembali ke kasir</a>
  </div>
</div></div></body></html>
