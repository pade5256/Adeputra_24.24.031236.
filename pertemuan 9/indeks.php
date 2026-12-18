
<?php

// LAB 9 — Exception

// 1. Custom Exception
class NilaiTidakValidException extends Exception
{
}

class SaldoTidakCukupException extends Exception
{
}

// 2. Class Siswa
class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException(
                "Nilai harus berada di antara 0 sampai 100."
            );
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

// 3. Class Rekening
class Rekening
{
    public function __construct(private float $saldo)
    {
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak cukup untuk melakukan penarikan."
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// 4. Percobaan Exception Siswa
try {
    (new Siswa())->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Tertangkap: ' . $e->getMessage();
}

echo "\n";

// 5. Percobaan Exception Rekening
try {
    $rekening = new Rekening(100000);
    $rekening->tarik(150000);
    echo "Sisa saldo: Rp" . $rekening->getSaldo();
} catch (SaldoTidakCukupException $e) {
    echo 'Tertangkap: ' . $e->getMessage();
}

?>
