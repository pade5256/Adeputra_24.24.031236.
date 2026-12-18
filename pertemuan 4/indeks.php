
<?php

declare(strict_types=1);

// LAB 4 — Static, const, fitur PHP 8

// =====================================
// CLASS MAHASISWA
// =====================================

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}


// =====================================
// ENUM SEMESTER
// =====================================

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}


// =====================================
// ENUM PREDIKAT
// =====================================

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}


// =====================================
// PENGUJIAN PROGRAM
// =====================================

$m1 = new Mahasiswa("001", "Ade Putra");
$m2 = new Mahasiswa("002", "Andi");
$m3 = new Mahasiswa("003", "Budi");

echo "===== DATA MAHASISWA =====\n";

echo "NIM: " . $m1->nim . "\n";
echo "Nama: " . $m1->nama . "\n";

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";

echo "Jumlah Mahasiswa: " .
    Mahasiswa::getJumlah() . "\n";

echo "\n===== SEMESTER =====\n";

$semester = Semester::Ganjil;

echo "Semester: " . $semester->value . "\n";

echo "\n===== PREDIKAT =====\n";

$predikat = Predikat::Cumlaude;

echo "Predikat: " . $predikat->label() . "\n";

?>

