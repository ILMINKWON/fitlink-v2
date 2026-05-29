<?php
$env = parse_ini_file(__DIR__ . '/../.env');

$conn = new mysqli(
    $env['DB_HOST'],
    $env['DB_USER'],
    $env['DB_PASS'],
    $env['DB_NAME']
);

if ($conn->connect_error) {
    die("DB 연결 실패: " . $conn->connect_error);
}

$table_member = $env['DB_TABLE_MEMBER'];

$KAKAO_JS_KEY = $env['KAKAO_JS_KEY'];
?>
