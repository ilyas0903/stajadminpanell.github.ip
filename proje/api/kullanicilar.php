<?php
header("Content-Type: application/json");
require_once "../databasebaglanti.php";

$db = new Database();
$conn = $db->connect();

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        $stmt = $conn->prepare("SELECT * FROM kullanicilar");
        $stmt->execute();
        $sonuc = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($sonuc, JSON_UNESCAPED_UNICODE);
        break;

    case "POST":
        $input = json_decode(file_get_contents("php://input"), true);
        $ad = $input["ad"] ?? null;
        $soyad = $input["soyad"] ?? null;

        if ($ad && $soyad) {
            $stmt = $conn->prepare("INSERT INTO kullanicilar (ad, soyad) VALUES (:ad, :soyad)");
            $stmt->bindParam(":ad", $ad);
            $stmt->bindParam(":soyad", $soyad);
            if ($stmt->execute()) {
                echo json_encode(["durum" => "başarılı", "id" => $conn->lastInsertId()]);
            } else {
                echo json_encode(["durum" => "hata", "mesaj" => "Ekleme yapılamadı"]);
            }
        } else {
            echo json_encode(["durum" => "hata", "mesaj" => "Eksik veri"]);
        }
        break;

    case "PUT":
        parse_str($_SERVER["QUERY_STRING"], $params);
        $id = $params["id"] ?? null;

        $input = json_decode(file_get_contents("php://input"), true);
        $ad = $input["ad"] ?? null;
        $soyad = $input["soyad"] ?? null;

        if ($id && $ad && $soyad) {
            $stmt = $conn->prepare("UPDATE kullanicilar SET ad = :ad, soyad = :soyad WHERE id = :id");
            $stmt->bindParam(":ad", $ad);
            $stmt->bindParam(":soyad", $soyad);
            $stmt->bindParam(":id", $id);
            if ($stmt->execute()) {
                echo json_encode(["durum" => "başarılı", "mesaj" => "Güncellendi"]);
            } else {
                echo json_encode(["durum" => "hata", "mesaj" => "Güncellenemedi"]);
            }
        } else {
            echo json_encode(["durum" => "hata", "mesaj" => "Eksik bilgi"]);
        }
        break;

    case "DELETE":
        parse_str($_SERVER["QUERY_STRING"], $params);
        $id = $params["id"] ?? null;

        if ($id) {
            $stmt = $conn->prepare("DELETE FROM kullanicilar WHERE id = :id");
            $stmt->bindParam(":id", $id);
            if ($stmt->execute()) {
                echo json_encode(["durum" => "başarılı", "mesaj" => "Silindi"]);
            } else {
                echo json_encode(["durum" => "hata", "mesaj" => "Silinemedi"]);
            }
        } else {
            echo json_encode(["durum" => "hata", "mesaj" => "ID belirtilmedi"]);
        }
        break;

    default:
        echo json_encode(["durum" => "hata", "mesaj" => "Geçersiz istek"]);
}
