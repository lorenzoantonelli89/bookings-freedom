<?php

// CORS headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database connection
$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_DATABASE'];
$username = $_ENV['DB_USERNAME'];
$password = $_ENV['DB_PASSWORD'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Get the request path
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove /api from the path
$path = str_replace('/api', '', $path);

// Route handling
if ($path === '/bookings') {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // GET /api/bookings
        try {
            $stmt = $pdo->query("SELECT * FROM bookings ORDER BY date ASC");
            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'status' => 'success',
                'data' => $bookings
            ]);
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // POST /api/bookings
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON']);
            exit;
        }
        
        // Validation
        $errors = [];
        if (empty($input['name'])) $errors[] = 'Name is required';
        if (empty($input['email'])) $errors[] = 'Email is required';
        if (empty($input['date'])) $errors[] = 'Date is required';
        
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(['errors' => $errors]);
            exit;
        }
        
        try {
            // Convert ISO date to MySQL format
            $date = new DateTime($input['date']);
            $mysqlDate = $date->format('Y-m-d H:i:s');
            
            $stmt = $pdo->prepare("INSERT INTO bookings (name, email, date) VALUES (?, ?, ?)");
            $stmt->execute([$input['name'], $input['email'], $mysqlDate]);
            $id = $pdo->lastInsertId();
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Prenotazione creata con successo',
                'data' => [
                    'id' => $id,
                    'name' => $input['name'],
                    'email' => $input['email'],
                    'date' => $input['date']
                ]
            ]);
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
} 