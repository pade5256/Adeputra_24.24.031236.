
<?php

// LAB 7 — Trait

// =====================================
// TRAIT TIMESTAMPABLE
// =====================================

trait Timestampable
{
    protected ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

// =====================================
// CLASS BUKU
// =====================================

class Buku
{
    use Timestampable;

    public function __construct(string $judul)
    {
        $this->touch();
    }
}

// =====================================
// CLASS ANGGOTA
// =====================================

class Anggota
{
    use Timestampable;

    public function __construct(string $nama)
    {
        $this->touch();
    }
}

// =====================================
// PROGRAM UTAMA
// =====================================

$buku = new Buku("3726 mdpl");
$anggota = new Anggota("Ade Putra");

// Menampilkan hasil
echo "===== DATA BUKU =====\n";
echo "Dibuat: " . $buku->getCreatedAt() . "\n";

echo "\n===== DATA ANGGOTA =====\n";
echo "Dibuat: " . $anggota->getCreatedAt() . "\n";

?>
