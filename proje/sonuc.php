<?php

// Formdan gelen verileri al
$ad = $_POST['ad'] ?? '';
$soyad = $_POST['soyad'] ?? '';

// Ekrana yazdır
echo "Merhaba, $ad $soyad!";

?>
