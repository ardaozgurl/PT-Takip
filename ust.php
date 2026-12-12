<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Personal Trainer Üye Takip</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="ust-menu">
    <a href="index.php" class="logo">💪 Personal Trainer Üye Takip</a>
    <div>
        <button id="temaButonu" class="buton gri">🌙 Koyu tema</button>
        <?php if (isset($_SESSION['kullanici'])) { ?>
            <span><?php echo htmlspecialchars($_SESSION['kullanici']); ?></span>
            <a href="cikis.php" class="buton gri">Çıkış</a>
        <?php } ?>
    </div>
</div>

<div class="icerik">

<?php
// Önceki sayfadan gelen mesaj varsa bir kere göster, sonra sil
if (isset($_SESSION['mesaj'])) {
    echo '<div class="mesaj ' . $_SESSION['mesaj_tur'] . '">' . htmlspecialchars($_SESSION['mesaj']) . '</div>';
    unset($_SESSION['mesaj']);
    unset($_SESSION['mesaj_tur']);
}
?>