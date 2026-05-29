<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['identityVerificationId'];

// 1️⃣ 토큰 발급
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.portone.io/login/api-secret");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "apiSecret" => "3LnzR9YEw2VNZtemh3mQRGZb1cU0BDzByPvjrM5cvYJXLoLkMNg1UqvTyEb1jKzyM0ELGvLzunbW0CYH"
]));
$res = curl_exec($ch);
$tokenData = json_decode($res, true);

$token = $tokenData['accessToken'] 
    ?? $tokenData['data']['accessToken'] 
    ?? null;

if (!$token) {
    echo json_encode([
        "success" => false,
        "message" => "토큰 발급 실패",
        "raw" => $tokenData
    ]);
    exit;
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.portone.io/identity-verifications/".$id);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer ".$token
]);
$res = curl_exec($ch);
$result = json_decode($res, true);

// var_dump($result); exit;

$cert = $result['verifiedCustomer'] 
    ?? $result['data']['verifiedCustomer'] 
    ?? null;

$gender = $cert['gender'] ?? null;
if ($gender === 'MALE') $gender = 'M';
if ($gender === 'FEMALE') $gender = 'F';

echo json_encode([
    "success" => true,
    "phone" => $cert['phoneNumber'] ?? null,
    "birth" => $cert['birthDate'] ?? null,
    "name" => $cert['name'] ?? null,
    "gender" => $gender,
    "ci" => $cert['ci'] ?? null
]);