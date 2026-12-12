<?php
require 'fonksiyonlar.php';
girisKontrol();

$uyeler = jsonOku(UYELER_DOSYASI);

// id, sayfa ilk açıldığında adres çubuğundan (GET), form gönderilince formdan (POST) gelir
$id = $_POST['id'] ?? $_GET['id'] ?? '';
$index = uyeBul($uyeler, $id);

// Üye bulunamazsa hiçbir şeyi değiştirmeden listeye dön
if ($index === null) {
    mesajVer('Düzenlenmek istenen üye bulunamadı.', 'hata');
    header('Location: index.php');
    exit;
}

$uye = $uyeler[$index];
$hatalar = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hatalar = uyeKontrol($_POST);

    if (count($hatalar) == 0) {
        $yeniBilgiler = formdanUye($_POST);

        // Aynı kaydın üzerine yazıyoruz; id ve kayıt tarihi değişmiyor, kopya oluşmuyor
        $uyeler[$index]['ad'] = $yeniBilgiler['ad'];
        $uyeler[$index]['hedef'] = $yeniBilgiler['hedef'];
        $uyeler[$index]['kilo'] = $yeniBilgiler['kilo'];
        $uyeler[$index]['toplam_seans'] = $yeniBilgiler['toplam_seans'];
        $uyeler[$index]['kalan_seans'] = $yeniBilgiler['kalan_seans'];

        jsonYaz(UYELER_DOSYASI, $uyeler);

        mesajVer($yeniBilgiler['ad'] . ' adlı üyenin bilgileri güncellendi.');
        header('Location: index.php');
        exit;
    }

    // Hata varsa formda kullanıcının yazdığı değerler görünsün
    $uye = array_merge($uye, $_POST);
}

require 'ust.php';
?>

<div class="kutu dar">
    <h1>Üyeyi düzenle</h1>

    <?php if (count($hatalar) > 0) { ?>
        <div class="mesaj hata">
            Değişiklikler kaydedilemedi:
            <ul>
                <?php foreach ($hatalar as $hata) { ?>
                    <li><?php echo $hata; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $uye['id']; ?>">

        <label>Ad soyad</label>
        <input type="text" name="ad" value="<?php echo htmlspecialchars($uye['ad']); ?>" required>

        <label>Hedef</label>
        <select name="hedef" required>
            <?php foreach (HEDEFLER as $hedef) { ?>
                <option <?php if ($uye['hedef'] == $hedef) echo 'selected'; ?>><?php echo $hedef; ?></option>
            <?php } ?>
        </select>

        <label>Kilo (kg)</label>
        <input type="number" name="kilo" step="0.1" value="<?php echo htmlspecialchars($uye['kilo']); ?>" required>

        <label>Toplam seans</label>
        <input type="number" name="toplam_seans" value="<?php echo htmlspecialchars($uye['toplam_seans']); ?>" required>

        <label>Kalan seans</label>
        <input type="number" name="kalan_seans" value="<?php echo htmlspecialchars($uye['kalan_seans']); ?>" required>

        <button type="submit" class="buton">Güncelle</button>
        <a href="index.php" class="buton gri">Vazgeç</a>
    </form>
</div>

<?php require 'alt.php'; ?>