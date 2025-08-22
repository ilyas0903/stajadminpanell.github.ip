<?php
require_once "databasebaglanti.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if (!$id) {
    die("❌ HATA: ID belirtilmedi.");
}

$mesaj = "";

// Form gönderildiyse güncelle
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = $_POST['ad'] ?? '';
    $soyad = $_POST['soyad'] ?? '';

    $sql = "UPDATE kullanicilar SET ad = :ad, soyad = :soyad WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':ad', $ad);
    $stmt->bindParam(':soyad', $soyad);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        $mesaj = "✅ Güncelleme başarılı.";
    } else {
        $mesaj = "❌ Güncelleme hatası.";
    }
}

// Güncellenecek kullanıcıyı veritabanından çek
$sql = "SELECT * FROM kullanicilar WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);

$stmt->execute();
$kullanici = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$kullanici) {
    die("❌ Kullanıcı bulunamadı.");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Güncelle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 30px;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #5C6BC0;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #3F51B5;
        }

        .message {
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
        }

        .message.error {
            color: red;
        }

        .back-button {
            margin-top: 20px;
        }

        .back-button a {
            text-decoration: none;
            color: white;
            background-color: #9E9E9E;
            padding: 10px 20px;
            border-radius: 8px;
            display: inline-block;
        }

        .back-button a:hover {
            background-color: #757575;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Kullanıcı Güncelle</h2>

    <?php if (!empty($mesaj)): ?>
        <div class="message <?= strpos($mesaj, '❌') !== false ? 'error' : '' ?>">
            <?= $mesaj ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="ad" placeholder="Ad" value="<?= htmlspecialchars($kullanici['ad']) ?>" required>
        <input type="text" name="soyad" placeholder="Soyad" value="<?= htmlspecialchars($kullanici['soyad']) ?>" required>
        <input type="submit" value="Güncelle">
    </form>

    <div class="back-button">
        <a href="kullanici_listesi.php">◀ Listeye Dön</a>
    </div>
</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
