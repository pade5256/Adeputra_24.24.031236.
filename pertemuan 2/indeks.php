<?php

// LAB 3 — Enkapsulasi

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    // Constructor
    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
        $this->saldo = 0;
    }

    // Setor uang
    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;

        $this->riwayat[] = "Setor: " . $jumlah;

        return true;
    }

    // Tarik uang
    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;

        $this->riwayat[] = "Tarik: " . $jumlah;

        return true;
    }

    // Transfer uang
    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        if ($tujuan === $this) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer keluar: " . $jumlah;
        $tujuan->riwayat[] = "Transfer masuk: " . $jumlah;

        return true;
    }

    // Mendapatkan saldo
    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Mendapatkan riwayat transaksi
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}


// =====================================
// CLASS SISWA
// =====================================

class Siswa
{
    private int $nilai = 0;

    // Mengatur nilai
    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }

        $this->nilai = $nilai;

        return true;
    }

    // Mengambil nilai
    public function getNilai(): int
    {
        return $this->nilai;
    }
}


// =====================================
// PENGUJIAN PROGRAM
// =====================================

$a = new Rekening('001', 'Andi');
$b = new Rekening('002', 'Budi');

$a->setor(100000);

echo "Saldo Andi: " . $a->getSaldo() . "\n";

$a->tarik(20000);

echo "Saldo setelah tarik: " . $a->getSaldo() . "\n";

$a->transfer($b, 30000);

echo "Saldo Andi: " . $a->getSaldo() . "\n";
echo "Saldo Budi: " . $b->getSaldo() . "\n";

// Pengujian siswa
$siswa = new Siswa();

$siswa->setNilai(90);

echo "Nilai siswa: " . $siswa->getNilai() . "\n";

?>


