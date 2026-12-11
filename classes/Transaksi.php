<?php
// CLASS Transaksi: proses pembayaran + data struk
class Transaksi
{
    private string $noStruk;
    private string $waktu;
    private array $items;
    private int $subtotal;
    private int $diskon = 0;
    private int $biayaAdmin = 0;
    private int $total;
    private int $bayar;
    private string $metode;

    public function __construct(Keranjang $keranjang, string $metode, int $bayar)
    {
        $this->noStruk = 'TRX-' . date('ymdHis');
        $this->waktu = date('d-m-Y H:i:s');
        $this->items = $keranjang->getItems();
        $this->subtotal = $keranjang->hitungSubtotal();
        $this->metode = $metode;
        $this->bayar = $bayar;
        $this->hitung();
    }

    // LOGIKA 1 (if-elseif): diskon berdasarkan total belanja
    // LOGIKA 2 (switch-case): biaya admin berdasarkan metode bayar
    private function hitung(): void
    {
        if ($this->subtotal >= 100000) {
            $this->diskon = (int) ($this->subtotal * 0.10);
        } elseif ($this->subtotal >= 50000) {
            $this->diskon = (int) ($this->subtotal * 0.05);
        }

        switch ($this->metode) {
            case 'debit': $this->biayaAdmin = 1000; break;
            case 'qris':  $this->biayaAdmin = 500;  break;
            default:      $this->biayaAdmin = 0; // tunai
        }
        $this->total = $this->subtotal - $this->diskon + $this->biayaAdmin;
    }

    // LOGIKA 3 (validasi): uang bayar harus cukup
    public function cukup(): bool { return $this->bayar >= $this->total; }
    public function getKembalian(): int { return $this->bayar - $this->total; }

    public function getNoStruk(): string { return $this->noStruk; }
    public function getWaktu(): string { return $this->waktu; }
    public function getItems(): array { return $this->items; }
    public function getSubtotal(): int { return $this->subtotal; }
    public function getDiskon(): int { return $this->diskon; }
    public function getBiayaAdmin(): int { return $this->biayaAdmin; }
    public function getTotal(): int { return $this->total; }
    public function getBayar(): int { return $this->bayar; }
    public function getMetode(): string { return strtoupper($this->metode); }
}
