<?php
require 'fonksiyonlar.php';
girisKontrol();

$hatalar = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hatalar = uyeKontrol($_POST);

    // Hata yoksa yeni üyeyi kaydet
    if (count($hatalar) == 0) {
        $uyeler = jsonOku(UYELER_DOSYASI);

        $yeniUye = formdanUye($_POST);
        $yeniUye['id'] = uniqid();               // her üyeye değişmeyen bir kimlik
        $yeniUye['kayit_tarihi'] = date('Y-m-d');

        $uyeler[] = $yeniUye;
        jsonYaz(UYELER_DOSYASI, $uyeler);

        mesajVer($yeniUye['ad'] . ' adlı üye eklendi.');
        header('Location: index.php');
        exit;
    }
}

require 'ust.php';
?>

<div class="kutu dar">
    <h1>Yeni üye ekle</h1>

    <?php if (count($hatalar) > 0) { ?>
        <div class="mesaj hata">
            Üye eklenemedi:
            <ul>
                <?php foreach ($hatalar as $hata) { ?>
                    <li><?php echo $hata; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <label>Ad soyad</label>
        <input type="text" name="ad" value="<?php echo htmlspecialchars($_POST['ad'] ?? ''); ?>" required>

        <label>Hedef</label>
        <select name="hedef" required>
            <option value="">Seçin</option>
            <?php foreach (HEDEFLER as $hedef) { ?>
                <option <?php if (($_POST['hedef'] ?? '') == $hedef) echo 'selected'; ?>><?php echo $hedef; ?></option>
            <?php } ?>
        </select>

        <label>Kilo (kg)</label>
        <input type="number" name="kilo" step="0.1" value="<?php echo htmlspecialchars($_POST['kilo'] ?? ''); ?>" required>

        <label>Toplam seans</label>
        <input type="number" name="toplam_seans" value="<?php echo htmlspecialchars($_POST['toplam_seans'] ?? ''); ?>" required>

        <label>Kalan seans</label>
        <input type="number" name="kalan_seans" value="<?php echo htmlspecialchars($_POST['kalan_seans'] ?? ''); ?>" required>

        <button type="submit" class="buton">Kaydet</button>
        <a href="index.php" class="buton gri">Vazgeç</a>
    </form>
</div>

<?php require 'alt.php'; ?>