
<?php

declare(strict_types=1);

// LAB 5 — Inheritance & Overriding

// =====================================
// CLASS INDUK: PEGAWAI
// =====================================

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {}

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return $this->nama . ": Rp" .
            number_format($this->hitungGaji(), 0, ',', '.');
    }
}

// =====================================
// CLASS GURU
// =====================================

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() +
            ($this->jamMengajar * 50000);
    }
}

// =====================================
// CLASS STAF
// =====================================

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() +
            $this->tunjangan;
    }
}

// =====================================
// CLASS HONORER
// =====================================

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, $gajiPerJam);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok * $this->jamKerja;
    }
}

// =====================================
// CLASS SEKOLAH (KOMPOSISI)
// =====================================

class Sekolah
{
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }
}

// =====================================
// PROGRAM UTAMA
// =====================================

$sekolah = new Sekolah();

// Membuat objek pegawai
$guru = new Guru("Ade Putra", 4000000, 24);
$staf = new Staf("Ade Putra", 3500000, 500000);
$honorer = new Honorer("Ade Putra", 50000, 80);

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan informasi
echo "===== DATA PEGAWAI =====\n";

echo $guru->info() . "\n";
echo $staf->info() . "\n";
echo $honorer->info() . "\n";

echo "----------------------------\n";

echo "Total Gaji: Rp" .
    number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

?>
