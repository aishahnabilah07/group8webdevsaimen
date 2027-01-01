<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set("display_errors", "0");
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/db.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Database connection missing."]);
    exit;
}

$conn->set_charset("utf8mb4");

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$email = trim($data["email"] ?? "");
$newPassword = $data["new_password"] ?? "";

if ($email === "" || strlen($newPassword) < 6) {
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => "Please enter a valid email and a password of at least 6 characters."]);
    exit;
}

$stmt = $conn->prepare("SELECT user_id, full_name, matric_no, email, role FROM users WHERE email = ? LIMIT 1");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Query error: " . $conn->error]);
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(404);
    echo json_encode(["ok" => false, "error" => "Email not found in users table."]);
    exit;
}

$hash = password_hash($newPassword, PASSWORD_DEFAULT);
$upd = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
if (!$upd) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Update error: " . $conn->error]);
    exit;
}
$upd->bind_param("si", $hash, $user["user_id"]);

if (!$upd->execute()) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Failed to update password."]);
    exit;
}
$upd->close();

$_SESSION["user_id"] = $user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["matric_no"] = $user["matric_no"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"];

echo json_encode(["ok" => true]);
