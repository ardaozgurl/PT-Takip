<?php
require 'fonksiyonlar.php';
girisKontrol();

// Silme sadece formdan (POST) yapılabilir
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

$uyeler = jsonOku(UYELER_DOSYASI);
$index = uyeBul($uyeler, $_POST['id'] ?? '');

if ($index === null) {
    mesajVer('Silinmek istenen üye bulunamadı. Hiçbir kayıt silinmedi.', 'hata');
    header('Location: index.php');
    exit;
}

$ad = $uyeler[$index]['ad'];

// Sadece bu üyeyi diziden çıkar, diğerleri olduğu gibi kalır
unset($uyeler[$index]);
jsonYaz(UYELER_DOSYASI, $uyeler);

mesajVer($ad . ' adlı üye silindi.');
header('Location: index.php');
exit;