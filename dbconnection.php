<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "calmcampus";

$database_error = null;
$conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

if (!$conn) {
    $database_error = mysqli_connect_error();
} elseif (!mysqli_set_charset($conn, "utf8mb4")) {
    $database_error = mysqli_error($conn);
    mysqli_close($conn);
    $conn = null;
}
