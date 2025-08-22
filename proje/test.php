<?php
require_once "databasebaglanti.php";

// Bağlantı sınıfını çağır
$db = new Database();
$conn = $db->connect();

// Bağlantı başarılıysa mesaj göster
if ($conn) {
    echo "✅ Veritabanı bağlantısı başarılı!";
}
?>
