<?php
require_once 'includes/init.php';
$pesan = $_SESSION['pesan'] ?? null; unset($_SESSION['pesan']);
$filter = $_GET['kategori'] ?? 'Semua';
$kategori = ['Semua'];
foreach ($katalog as $p) { if (!in_array($p->getKategori(), $kategori)) $kategori[] = $p->getKategori(); }
?>
<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kasir Minimarket</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head><body>
<nav class="topbar py-3 mb-4"><div class="container d-flex justify-content-between align-items-center">
  <h1 class="h4 m-0"><span class="logo">MINIMARKET</span> Kasir</h1>
  <small><?= date('d-m-Y') ?> &middot; Transaksi hari ini: <?= count($_SESSION['riwayat'] ?? []) ?></small>
</div></nav>

<div class="container pb-5">
<?php if ($pesan): ?><div class="alert alert-<?= $pesan[0] ?>"><?= htmlspecialchars($pesan[1]) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="mb-3 d-flex gap-2 flex-wrap">
      <?php foreach ($kategori as $k): ?>
        <a href="?kategori=<?= urlencode($k) ?>" class="btn btn-sm <?= $k === $filter ? 'btn-hijau' : 'btn-outline-dark' ?>"><?= $k ?></a>
      <?php endforeach; ?>
    </div>
    <div class="row g-3">
    <?php foreach ($katalog as $p): if ($filter !== 'Semua' && $p->getKategori() !== $filter) continue; ?>
      <div class="col-6 col-md-4"><div class="produk">
        <div class="ikon mb-2"><?= $p->getIkon() ?></div>
        <div class="fw-semibold"><?= $p->getNama() ?></div>
        <div class="harga"><?= rupiah($p->getHarga()) ?></div>
        <small class="<?= $p->getStok() < 5 ? 'text-danger' : 'text-muted' ?>">Stok: <?= $p->getStok() ?></small>
        <form action="aksi.php" method="post" class="d-flex gap-1 mt-2">
          <input type="hidden" name="aksi" value="tambah"><input type="hidden" name="id" value="<?= $p->getId() ?>">
          <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm" style="width:64px">
          <button class="btn btn-sm btn-hijau flex-grow-1" <?= $p->getStok() < 1 ? 'disabled' : '' ?>><?= $p->getStok() < 1 ? 'Habis' : 'Tambah' ?></button>
        </form>
      </div></div>
    <?php endforeach; ?>
    </div>
  </div>

  <div class="col-lg-4"><div class="panel">
    <div class="head p-3">Keranjang (<?= $keranjang->jumlahItem() ?> item)</div>
    <div class="p-3">
    <?php if ($keranjang->kosong()): ?>
      <p class="text-muted m-0">Belum ada barang. Pilih barang di sebelah kiri.</p>
    <?php else: ?>
      <?php foreach ($keranjang->getItems() as $id => $it): ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
          <div><?= $it['produk']->getIkon() ?> <?= $it['produk']->getNama() ?><br>
            <small class="text-muted"><?= $it['qty'] ?> x <?= rupiah($it['produk']->getHarga()) ?></small></div>
          <form action="aksi.php" method="post" class="text-end">
            <strong><?= rupiah($it['produk']->getHarga() * $it['qty']) ?></strong><br>
            <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-link btn-sm text-danger p-0">Hapus</button>
          </form>
        </div>
      <?php endforeach; ?>
      <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><span class="total"><?= rupiah($keranjang->hitungSubtotal()) ?></span></div>
      <small class="text-muted">Diskon 5% mulai Rp50.000, 10% mulai Rp100.000.</small>
      <form action="aksi.php" method="post" class="mt-3">
        <input type="hidden" name="aksi" value="bayar">
        <label class="form-label mb-1">Metode bayar</label>
        <select name="metode" class="form-select mb-2">
          <option value="tunai">Tunai</option><option value="debit">Debit (+Rp1.000)</option><option value="qris">QRIS (+Rp500)</option>
        </select>
        <label class="form-label mb-1">Uang bayar (Rp)</label>
        <input type="number" name="bayar" class="form-control mb-3" min="0" required>
        <button class="btn btn-hijau w-100 mb-2">Bayar &amp; cetak struk</button>
      </form>
      <form action="aksi.php" method="post"><input type="hidden" name="aksi" value="reset"><button class="btn btn-outline-danger btn-sm w-100">Kosongkan keranjang</button></form>
    <?php endif; ?>
    </div>
  </div></div>
</div>

<?php if (!empty($_SESSION['riwayat'])): ?>
  <h2 class="h5 mt-5">Riwayat transaksi</h2>
  <table class="table table-sm bg-white"><thead><tr><th>No. struk</th><th>Waktu</th><th class="text-end">Total</th></tr></thead><tbody>
  <?php $i = count($_SESSION['riwayat']) - 1; while ($i >= 0): $r = $_SESSION['riwayat'][$i]; ?>
    <tr><td><?= $r['no'] ?></td><td><?= $r['waktu'] ?></td><td class="text-end"><?= rupiah($r['total']) ?></td></tr>
  <?php $i--; endwhile; ?>
  </tbody></table>
<?php endif; ?>
</div></body></html>
