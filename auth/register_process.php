<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../config/db.php");

$user_id = $_POST['user_id'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$name = $_POST['name'];
$phone = $_POST['phone'];
$birth = $_POST['birth'];
$gender = $_POST['gender'];
$nickname = $_POST['nickname'];
// $ci = $_POST['ci'];

$sql = "
INSERT INTO fit_member 
(mb_id, mb_pw, mb_name, mb_phone, mb_birth, mb_gender, mb_nickname)
VALUES (?, ?, ?, ?, ?, ?, ?)
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssss",
    $user_id,
    $password,
    $name,
    $phone,
    $birth,
    $gender,
    $nickname
    // $ci
);

$stmt->execute();

echo "회원가입 완료";
?>