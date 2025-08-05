<?php
// Database connection
$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_DATABASE'];
$username = $_ENV['DB_USERNAME'];
$password = $_ENV['DB_PASSWORD'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create bookings table
    $sql = "CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        date DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "Database initialized successfully!\n";
    
    // Insert sample data
    $sampleData = [
        ['Mario Rossi', 'mario.rossi@example.com', '2024-01-15 10:00:00'],
        ['Giulia Bianchi', 'giulia.bianchi@example.com', '2024-01-16 14:30:00'],
        ['Luca Verdi', 'luca.verdi@example.com', '2024-01-17 09:15:00']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO bookings (name, email, date) VALUES (?, ?, ?)");
    
    foreach ($sampleData as $data) {
        try {
            $stmt->execute($data);
        } catch (PDOException $e) {
            // Ignore duplicate entries
        }
    }
    
    echo "Sample data inserted!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 