<?php
declare(strict_types=1);

// LAB 5 — Inheritance & overriding

class Pegawai
{
    public function __construct(
        public string $nama,
        protected float $gajiPokok
    ) {
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return sprintf(
            "[%s] %s | Gaji: Rp%s",
            static::class,
            $this->nama,
            number_format($this->hitungGaji(), 0, ',', '.')
        );
    }
}

class Guru extends Pegawai
{
    public const TARIF_PER_JAM = 50000.0;

    public function __construct(
        string $nama,
        float $gajiPokok,
        public int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * self::TARIF_PER_JAM);
    }
}

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        public float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        public float $gajiPerJam,
        public int $jamKerja
    ) {
        parent::__construct($nama, 0.0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }
        return $total;
    }

    public function cetakDaftar(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . "\n";
        }
    }
}

// --- Pengujian ---
$sekolah = new Sekolah();
$sekolah->tambahPegawai(new Guru('Bu Ratna', 3500000, 16));
$sekolah->tambahPegawai(new Staf('Pak Dedi', 3000000, 750000));
$sekolah->tambahPegawai(new Honorer('Rina', 35000, 80));

$sekolah->cetakDaftar();
echo "Total Gaji Sekolah: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";