<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "foodwaste_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    try {
        $conn->query("SELECT lat FROM food_donations LIMIT 1");
    } catch(PDOException $e) {
        $conn->exec("ALTER TABLE food_donations ADD COLUMN lat DECIMAL(10, 8) DEFAULT 0.00000000, ADD COLUMN lng DECIMAL(11, 8) DEFAULT 0.00000000");
    }
    
    try {
        $conn->query("SELECT 1 FROM reviews LIMIT 1");
    } catch(PDOException $e) {
        $conn->exec("CREATE TABLE reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            request_id INT NOT NULL,
            restaurant_id INT NOT NULL,
            ngo_id INT NOT NULL,
            rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
            review_text TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
            FOREIGN KEY (restaurant_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (ngo_id) REFERENCES users(id) ON DELETE CASCADE
        )");
    }
    
    try {
        $conn->query("SELECT 1 FROM contact_messages LIMIT 1");
    } catch(PDOException $e) {
        $conn->exec("CREATE TABLE contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('unread', 'resolved') DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }
} catch(PDOException $e) {
    if ($e->getCode() == 1049) {
        die("Database not found! Please import database.sql into phpMyAdmin first.");
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}
?>
