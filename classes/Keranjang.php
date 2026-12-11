<?php
// CLASS Keranjang: menyimpan barang yang akan dibeli
class Keranjang
{
    private array $items = []; // [id => ['produk' => Produk, 'qty' => int]]

    // Method tambah + validasi (if). Mengembalikan pesan error atau null jika sukses
    public function tambah(Produk $produk, int $qty): ?string
    {
        if ($qty < 1) {
            return "Jumlah harus minimal 1.";
        }
        $id = $produk->getId();
        $qtySekarang = isset($this->items[$id]) ? $this->items[$id]['qty'] : 0;

        if (!$produk->stokCukup($qtySekarang + $qty)) {
            return "Stok {$produk->getNama()} tidak cukup (sisa {$produk->getStok()}).";
        }
        $this->items[$id] = ['produk' => $produk, 'qty' => $qtySekarang + $qty];
        return null;
    }

    public function hapus(int $id): void { unset($this->items[$id]); }
    public function kosongkan(): void { $this->items = []; }
    public function getItems(): array { return $this->items; }
    public function kosong(): bool { return count($this->items) === 0; }

    // Method hitung subtotal dengan PERULANGAN foreach
    public function hitungSubtotal(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['produk']->getHarga() * $item['qty'];
        }
        return $total;
    }

    public function jumlahItem(): int
    {
        $n = 0;
        foreach ($this->items as $item) { $n += $item['qty']; }
        return $n;
    }
}
