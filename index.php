<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';
require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/Notifikasi.php';
require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/SMS.php';

/**
 * @param array<int, Notifikasi> $notifikasi
 * @return array<int, string>
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $kanal) {
        if ($kanal instanceof Notifikasi) {
            $hasil[] = $kanal->kirim($pesan);
        }
    }

    return $hasil;
}

echo "=== BANGUN DATAR (ABSTRACTION & POLYMORPHISM) ===\n";
/** @var array<int, BangunDatar> $daftarBangun */
$daftarBangun = [
    new Lingkaran(7),
    new Persegi(5),
    new PersegiPanjang(3, 4),
    new Segitiga(6, 4, 6, 5, 5),
];

foreach ($daftarBangun as $bangun) {
    echo $bangun->ringkasan() . "\n";
}

echo "\n=== NOTIFIKASI (INTERFACE & POLYMORPHISM) ===\n";
$kanalNotifikasi = [
    new Email('nadya@example.com'),
    new WhatsApp('081200001111'),
    new SMS('081200002222'),
];

$logKirim = kirimSemua($kanalNotifikasi, 'Tugas PBO Pertemuan 6 berhasil dijalankan.');
foreach ($logKirim as $baris) {
    echo $baris . "\n";
}
