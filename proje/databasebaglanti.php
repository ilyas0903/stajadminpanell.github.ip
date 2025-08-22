<?php

// Veritabanı bağlantı sınıfı
class Database {
    private $host = "localhost";       // Sunucu (XAMPP için her zaman localhost)
    private $db_name = "proje";        // Veritabanı adı (phpMyAdmin'de oluşturduğun)
    private $username = "root";        // Kullanıcı (XAMPP için "root")
    private $password = "";            // Şifre yok (XAMPP varsayılan)
    public $conn;                      // PDO bağlantı nesnesi

    // Bağlantı fonksiyonu
    public function connect() {
        try {
            // PDO bağlantısını oluştur
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );

            // Hataları yakalayabilmek için ayar
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $this->conn; // Bağlantı başarılıysa bağlantı nesnesi döner
        } catch (PDOException $e) {
            // Hata olursa göster
            die("Veritabanı bağlantı hatası: " . $e->getMessage());
        }
    }
}
