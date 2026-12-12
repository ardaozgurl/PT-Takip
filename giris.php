<?php
require 'fonksiyonlar.php';

// Zaten giriş yapılmışsa listeye gönder
if (isset($_SESSION['kullanici'])) {
    header('Location: index.php');
    exit;
}

$hata = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullaniciAdi = trim($_POST['kullanici_adi'] ?? '');
    $parola = $_POST['parola'] ?? '';

    if ($kullaniciAdi == '' || $parola == '') {
        $hata = 'Kullanıcı adı ve parola boş bırakılamaz.';
    } else {
        $kullanicilar = jsonOku(KULLANICILAR_DOSYASI);

        foreach ($kullanicilar as $kullanici) {
            // Parola, dosyadaki hash ile password_verify kullanılarak karşılaştırılır
            if ($kullanici['kullanici_adi'] == $kullaniciAdi && password_verify($parola, $kullanici['parola_hash'])) {
                $_SESSION['kullanici'] = $kullanici['kullanici_adi'];
                mesajVer('Hoş geldin, ' . $kullanici['kullanici_adi'] . '!');
                header('Location: index.php');
                exit;
            }
        }

        $hata = 'Kullanıcı adı veya parola hatalı.';
    }
}

require 'ust.php';
?>

<div class="kutu dar">
    <h1>Antrenör Girişi</h1>

    <?php if ($hata != '') { ?>
        <div class="mesaj hata"><?php echo $hata; ?></div>
    <?php } ?>

    <form method="post">
        <label>Kullanıcı adı</label>
        <input type="text" name="kullanici_adi" required>

        <label>Parola</label>
        <input type="password" name="parola" required>

        <button type="submit" class="buton">Giriş yap</button>
    </form>

    <p class="not">Deneme hesabı: <b>demo</b> / <b>pt2026</b></p>
</div>

<?php require 'alt.php'; ?>