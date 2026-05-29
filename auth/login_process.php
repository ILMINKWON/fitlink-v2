<?php
require_once __DIR__ . '/../config/common.php';
require_once __DIR__ . '/../config/db.php';

$mb_id    = trim($_POST['user_id'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($mb_id) || empty($password)) {
    header("Location: login.php?error=empty");
    exit;
}

$sql = "SELECT * FROM {$table_member} WHERE mb_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $mb_id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();

if (!$member || !password_verify($password, $member['mb_pw'])) {
    header("Location: login.php?error=invalid");
    exit;
}

$_SESSION['mb_id']       = $member['mb_id'];
$_SESSION['mb_name']     = $member['mb_name'];
$_SESSION['mb_nickname'] = $member['mb_nickname'];

header("Location: /fitLink/index.php");
exit;
?>

