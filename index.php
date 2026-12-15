<?php

class Identitas
{
    protected static string $jenis = "Umum";
    public static string $namaPerpustakaan = "Perpustakaan Kampus mardira";
    public static int $jumlahDibuat = 0;

    public static function tampilkanSelf(): string
    {
        return self::$jenis;
    }

    public static function tampilkanStatic(): string
    {
        return static::$jenis;
    }

    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== "";
    }

    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }
}

class IdentitasBuku extends Identitas
{
    protected static string $jenis = "Buku";

    private static string $judul = "";
    private static int $tahunTerbit = 0;
    private static string $penulis = "";
    private static bool $sedangDipinjam = false;

    public static function tambahBuku(string $judul, int $tahunTerbit, string $penulis, bool $sedangDipinjam = false): void
    {
        if (!self::judulValid($judul)) {
            return;
        }

        parent::$jumlahDibuat++;
        self::$judul = $judul;
        self::$tahunTerbit = $tahunTerbit;
        self::$penulis = $penulis;
        self::$sedangDipinjam = $sedangDipinjam;
    }

    public static function pinjam(): void
    {
        self::$sedangDipinjam = true;
    }

    public static function kembalikan(): void
    {
        self::$sedangDipinjam = false;
    }

    public static function cekStatusPinjam(): bool
    {
        return self::$sedangDipinjam;
    }
}

echo "1. Validasi judul benar ('Basis Data Lanjut'): ";
var_dump(IdentitasBuku::judulValid("Basis Data Lanjut"));
echo "<br>";

echo "2. Validasi judul kosong (' '): ";
var_dump(IdentitasBuku::judulValid(" "));
echo "<br><br>";

echo "Nama Perpustakaan: " . IdentitasBuku::$namaPerpustakaan . "<br>";
echo "tampilkanSelf(): " . IdentitasBuku::tampilkanSelf() . "<br>";
echo "tampilkanStatic(): " . IdentitasBuku::tampilkanStatic() . "<br><br>";

$judulBuku1 = "Pemograman Dasar Android";
$tahunBuku1 = 2026;
$penulisBuku1 = "Dinda";

$judulBuku2 = "Jaringan Komputer";
$tahunBuku2 = 2024;
$penulisBuku2 = "Shela";

IdentitasBuku::tambahBuku($judulBuku1, $tahunBuku1, $penulisBuku1);
IdentitasBuku::tambahBuku($judulBuku2, $tahunBuku2, $penulisBuku2);

echo "3. IdentitasBuku::getJumlahDibuat() menghasilkan: " . IdentitasBuku::getJumlahDibuat() . "<br>";
echo "4. Baca IdentitasBuku::\$jumlahDibuat menghasilkan: " . IdentitasBuku::$jumlahDibuat . "<br><br>";

IdentitasBuku::pinjam();
echo "Buku '{$judulBuku1}' berhasil dipinjam.<br>";
echo "5. Status setelah dipinjam: " . (IdentitasBuku::cekStatusPinjam() ? "Dipinjam" : "Tersedia") . "<br><br>";

echo "Judul: {$judulBuku1} ({$tahunBuku1}) | Penulis: {$penulisBuku1} | Status: " . (IdentitasBuku::cekStatusPinjam() ? "Dipinjam" : "Tersedia") . "<br>";
echo "Judul: {$judulBuku2} ({$tahunBuku2}) | Penulis: {$penulisBuku2} | Status: Tersedia<br>";