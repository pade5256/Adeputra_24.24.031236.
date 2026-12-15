<?php
// LAB 9 — Exception (bagian PHPUnit dikerjakan lokal, kirim tautan repositori)
// Spesifikasi:
//  - NilaiTidakValidException & SaldoTidakCukupException extends Exception
//  - Siswa(): setNilai(int) melempar NilaiTidakValidException jika di luar 0–100
//  - Rekening(float $saldo): tarik(float) melempar SaldoTidakCukupException; getSaldo(): float

// TODO: dua custom exception

class Siswa
{
    // TODO
}

class Rekening
{
    // TODO
}

// Coba setelah selesai (hapus tanda komentar):
// try {
//     (new Siswa())->setNilai(150);
// } catch (NilaiTidakValidException $e) {
//     echo 'Tertangkap: ' . $e->getMessage();
// }
