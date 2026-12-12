<?php
require 'fonksiyonlar.php';
girisKontrol();

// Üye bir seansa geldiğinde kalan seansını 1 azaltır
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$uyeler = jsonOku(UYELER_DOSYASI);
$index = uyeBul($uyeler, $_POST['id'] ?? '');

if ($index === null) {
    mesajVer('Üye bulunamadı. Hiçbir değişiklik yapılmadı.', 'hata');
} elseif ($uyeler[$index]['kalan_seans'] <= 0) {
    mesajVer($uyeler[$index]['ad'] . ' adlı üyenin kalan seansı yok. Önce paketi yenileyin.', 'hata');
} else {
    $uyeler[$index]['kalan_seans'] = $uyeler[$index]['kalan_seans'] - 1;
    jsonYaz(UYELER_DOSYASI, $uyeler);
    mesajVer($uyeler[$index]['ad'] . ' için seans düşüldü. Kalan: ' . $uyeler[$index]['kalan_seans']);
}

header('Location: index.php');
exit;