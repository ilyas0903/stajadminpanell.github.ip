<?php
require_once "databasebaglanti.php";

// ID var mı kontrol et
$id = $_GET['id'] ?? null;

if (!$id) {
    die("❌ HATA: ID belirtilmedi.");
}

// Veritabanına bağlan
$db = new Database();
$conn = $db->connect();

// Silme işlemi
$sql = "DELETE FROM kullanicilar WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $id);

if ($stmt->execute()) {
    header("Location: kullanici_listesi.php"); // Silindikten sonra listeye dön
    exit;
} else {
    echo "❌ Silme başarısız.";
}
?>
