<?php
session_start();
if (!isset($_SESSION['giris'])) {
    header("Location: giris.php");
    exit;
}

require_once "databasebaglanti.php";

// Veritabanına bağlan
$db = new Database();
$conn = $db->connect();

// Kullanıcıları çek
$sql = "SELECT * FROM kullanicilar";
$stmt = $conn->prepare($sql);
$stmt->execute();

// Verileri al
$kullanicilar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Listesi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f7f9;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .top-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .top-buttons a {
            text-decoration: none;
            background-color: #5c6bc0;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .top-buttons a:hover {
            background-color: #3f51b5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #5c6bc0;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .action-links a {
            margin-right: 10px;
            text-decoration: none;
            color: #5c6bc0;
            font-weight: bold;
        }

        .action-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            td {
                position: relative;
                padding-left: 50%;
                border: none;
                border-bottom: 1px solid #eee;
            }

            td:before {
                position: absolute;
                top: 12px;
                left: 15px;
                width: 45%;
                white-space: nowrap;
                font-weight: bold;
                color: #999;
            }

            td:nth-of-type(1):before { content: "ID"; }
            td:nth-of-type(2):before { content: "Ad"; }
            td:nth-of-type(3):before { content: "Soyad"; }
            td:nth-of-type(4):before { content: "İşlem"; }
        }
    </style>
</head>
<body>

<div class="top-buttons">
    <a href="kullanici_ekle.php">➕ Yeni Kullanıcı Ekle</a>
    <a href="cikis.php">🚪 Çıkış Yap</a>
</div>

<h2>Kayıtlı Kullanıcılar</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Soyad</th>
            <th>İşlem</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($kullanicilar as $kullanici): ?>
            <tr>
                <td><?= $kullanici['id'] ?></td>
                <td><?= htmlspecialchars($kullanici['ad']) ?></td>
                <td><?= htmlspecialchars($kullanici['soyad']) ?></td>
                <td class="action-links">
                    <a href="kullanici_guncelle.php?id=<?= $kullanici['id'] ?>">Güncelle</a>
                    <a href="kullanici_sil.php?id=<?= $kullanici['id'] ?>" onclick="return confirm('Silmek istediğine emin misin?')">Sil</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
