<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db.php';
require_once 'helpers.php';

$data = json_decode(file_get_contents('php://input'), true);
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
    jsonResponse(["success" => false, "message" => "Email & password wajib"], 400);
}

// Cek email sudah terdaftar atau belum
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonResponse(["success" => false, "message" => "Email sudah terdaftar"]);
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);
$token = bin2hex(random_bytes(16));

// Insert user baru
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, token) VALUES (?, ?, ?, ?)");
$ok = $stmt->execute([$name, $email, $hash, $token]);

if ($ok) {
    jsonResponse(["success" => true, "message" => "Registrasi berhasil"]);
} else {
    jsonResponse(["success" => false, "message" => "Gagal registrasi"], 500);
}
?>
