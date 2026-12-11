<?php
// CLASS Produk: satu barang di minimarket (Encapsulation: property private + getter)
class Produk
{
    private int $id;
    private string $nama;
    private int $harga;
    private int $stok;
    private string $ikon;
    private string $kategori;

    public function __construct(int $id, string $nama, int $harga, int $stok, string $ikon, string $kategori)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->ikon = $ikon;
        $this->kategori = $kategori;
    }

    public function getId(): int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getHarga(): int { return $this->harga; }
    public function getStok(): int { return $this->stok; }
    public function getIkon(): string { return $this->ikon; }
    public function getKategori(): string { return $this->kategori; }

    // Method: cek apakah stok cukup untuk jumlah yang diminta
    public function stokCukup(int $jumlah): bool
    {
        return $jumlah <= $this->stok;
    }
}
