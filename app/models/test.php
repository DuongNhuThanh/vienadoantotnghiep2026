<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'database.php';

$db = new Database();
$conn = $db->ketnoi();

if (!$conn) {
    die("❌ Kết nối thất bại: " . mysqli_connect_error());
} else {
    echo "✅ Kết nối thành công đến MySQL!";
}
?>