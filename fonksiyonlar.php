<?php
// Bütün sayfalarda kullanılan ortak fonksiyonlar

session_start();

define('UYELER_DOSYASI', __DIR__ . '/data/uyeler.json');
define('KULLANICILAR_DOSYASI', __DIR__ . '/data/kullanicilar.json');
define('HEDEFLER', ['Kilo verme', 'Kas kazanımı', 'Kondisyon']);


// JSON dosyasını okur ve dizi olarak döndürür
function jsonOku($dosya)
{
    // Dosya hiç yoksa boş liste döndür
    if (!file_exists($dosya)) {
        return [];
    }

    $icerik = file_get_contents($dosya);
    $veri = json_decode($icerik, true);

    // Dosya okunamadıysa veya JSON bozuksa programı durdur.
    // Böylece eski veriler boş listeyle ezilmez.
    if (!is_array($veri)) {
        die('Hata: ' . basename($dosya) . ' okunamadı veya bozuk. Veriler korunması için işlem durduruldu.');
    }

    return $veri;
}


// Diziyi JSON olarak dosyaya kaydeder
function jsonYaz($dosya, $veri)
{
    $json = json_encode(array_values($veri), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($dosya, $json);
}


// id'si verilen üyenin dizideki yerini bulur. Bulamazsa null döner.
function uyeBul($uyeler, $id)
{
    foreach ($uyeler as $index => $uye) {
        if ($uye['id'] === $id) {
            return $index;
        }
    }
    return null;
}


// Formdan gelen bilgileri kontrol eder, hataları liste olarak döndürür
function uyeKontrol($form)
{
    $hatalar = [];

    $ad = trim($form['ad'] ?? '');
    $hedef = $form['hedef'] ?? '';
    $kilo = $form['kilo'] ?? '';
    $toplam = $form['toplam_seans'] ?? '';
    $kalan = $form['kalan_seans'] ?? '';

    if ($ad == '') {
        $hatalar[] = 'Ad soyad boş bırakılamaz.';
    } elseif (mb_strlen($ad) < 2 || mb_strlen($ad) > 50) {
        $hatalar[] = 'Ad soyad 2 ile 50 karakter arasında olmalı.';
    }

    if (!in_array($hedef, HEDEFLER)) {
        $hatalar[] = 'Listeden geçerli bir hedef seçin.';
    }

    if (!is_numeric($kilo)) {
        $hatalar[] = 'Kilo sayı olmalı (örnek: 72.5).';
    } elseif ($kilo < 30 || $kilo > 250) {
        $hatalar[] = 'Kilo 30 ile 250 arasında olmalı.';
    }

    // ctype_digit sadece rakamlardan oluşuyorsa true döner (negatif ve ondalık sayılar geçemez)
    if (!ctype_digit($toplam)) {
        $hatalar[] = 'Toplam seans pozitif bir tam sayı olmalı.';
    } elseif ($toplam < 1 || $toplam > 100) {
        $hatalar[] = 'Toplam seans 1 ile 100 arasında olmalı.';
    }

    if (!ctype_digit($kalan)) {
        $hatalar[] = 'Kalan seans 0 veya daha büyük bir tam sayı olmalı.';
    } elseif (ctype_digit($toplam) && $kalan > $toplam) {
        $hatalar[] = 'Kalan seans, toplam seanstan fazla olamaz.';
    }

    return $hatalar;
}


// Formdan gelen bilgilerle üye dizisi oluşturur
function formdanUye($form)
{
    return [
        'ad' => trim($form['ad']),
        'hedef' => $form['hedef'],
        'kilo' => (float) $form['kilo'],
        'toplam_seans' => (int) $form['toplam_seans'],
        'kalan_seans' => (int) $form['kalan_seans'],
    ];
}


// Giriş yapılmamışsa giriş sayfasına gönderir
function girisKontrol()
{
    if (!isset($_SESSION['kullanici'])) {
        mesajVer('Bu sayfayı görmek için giriş yapmalısınız.', 'hata');
        header('Location: giris.php');
        exit;
    }
}


// Bir sonraki sayfada gösterilecek mesajı kaydeder
function mesajVer($metin, $tur = 'basari')
{
    $_SESSION['mesaj'] = $metin;
    $_SESSION['mesaj_tur'] = $tur;
}