<?php
$conn = new mysqli("127.0.0.1", "root", "1234", "fitLink");

if ($conn->connect_error) {
    die("DB 연결 실패: " . $conn->connect_error);
}
?>