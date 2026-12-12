<?php
require 'fonksiyonlar.php';

// Oturumdaki kullanıcıyı sil
unset($_SESSION['kullanici']);

mesajVer('Çıkış yaptınız.');
header('Location: giris.php');
exit;