<?php
ob_start();
ini_set("display_errors", "0");
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";

ob_end_clean();
header("Content-Type: application/json; charset=utf-8");

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Database connection missing."]);
    exit;
}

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
    echo json_encode(["ok" => false, "error" => "Prepare failed: " . $conn->error]);
    exit;
}
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$user) {
    http_response_code(404);
    echo json_encode(["ok" => false, "error" => "Email not found in users table."]);
    exit;
}

$hash = password_hash($newPassword, PASSWORD_DEFAULT);
$uid = (int) $user["user_id"];

$upd = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
if (!$upd) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Update prepare failed: " . $conn->error]);
    exit;
}
$upd->bind_param("si", $hash, $uid);

if (!$upd->execute()) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Update failed: " . $upd->error]);
    exit;
}
$upd->close();

$_SESSION["user_id"] = $uid;
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["matric_no"] = $user["matric_no"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"] ?? "student";

echo json_encode(["ok" => true]);
