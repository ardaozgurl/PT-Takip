<?php
require 'fonksiyonlar.php';
girisKontrol();

$uyeler = jsonOku(UYELER_DOSYASI);
$toplamUye = count($uyeler);

// Hedefe göre filtreleme
$secilenHedef = $_GET['hedef'] ?? '';

if ($secilenHedef != '') {
    $filtrelenmis = [];
    foreach ($uyeler as $uye) {
        if ($uye['hedef'] == $secilenHedef) {
            $filtrelenmis[] = $uye;
        }
    }
    $uyeler = $filtrelenmis;
}

require 'ust.php';
?>

<div class="kutu">
    <div class="baslik">
        <h1>Üyeler (<?php echo $toplamUye; ?>)</h1>
        <a href="ekle.php" class="buton">+ Yeni üye</a>
    </div>

    <form method="get">
        <select name="hedef" onchange="this.form.submit()">
            <option value="">Tüm hedefler</option>
            <?php foreach (HEDEFLER as $hedef) { ?>
                <option <?php if ($hedef == $secilenHedef) echo 'selected'; ?>><?php echo $hedef; ?></option>
            <?php } ?>
        </select>
    </form>

    <?php if ($toplamUye == 0) { ?>
        <p class="bos">Henüz üye eklenmedi.</p>
    <?php } elseif (count($uyeler) == 0) { ?>
        <p class="bos">Uygun kayıt bulunamadı.</p>
    <?php } else { ?>
        <table>
            <tr>
                <th>Ad soyad</th>
                <th>Hedef</th>
                <th>Kilo</th>
                <th>Kalan / Toplam seans</th>
                <th>İşlemler</th>
            </tr>
            <?php foreach ($uyeler as $uye) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($uye['ad']); ?></td>
                    <td><?php echo $uye['hedef']; ?></td>
                    <td><?php echo $uye['kilo']; ?> kg</td>
                    <td>
                        <?php echo $uye['kalan_seans'] . ' / ' . $uye['toplam_seans']; ?>
                        <?php if ($uye['kalan_seans'] <= 2) { ?>
                            <span class="uyari">⚠️ Paket bitiyor</span>
                        <?php } ?>
                    </td>
                    <td class="islemler">
                        <form method="post" action="seans_dus.php">
                            <input type="hidden" name="id" value="<?php echo $uye['id']; ?>">
                            <button type="submit" class="buton kucuk">Seans yapıldı -1</button>
                        </form>

                        <a href="duzenle.php?id=<?php echo $uye['id']; ?>" class="buton kucuk gri">Düzenle</a>

                        <form method="post" action="sil.php" onsubmit="return confirm('Bu üyeyi silmek istediğine emin misin?')">
                            <input type="hidden" name="id" value="<?php echo $uye['id']; ?>">
                            <button type="submit" class="buton kucuk kirmizi">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>

<?php require 'alt.php'; ?>