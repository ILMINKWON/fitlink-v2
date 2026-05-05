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

// 👉 여기서 토큰 가져오기
$token = $tokenData['accessToken'] 
    ?? $tokenData['data']['accessToken'] 
    ?? null;

// 👉 토큰 검증 (여기서!)
if (!$token) {
    echo json_encode([
        "success" => false,
        "message" => "토큰 발급 실패",
        "raw" => $tokenData
    ]);
    exit;
}

// 2️⃣ 인증 조회
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.portone.io/identity-verifications/".$id);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer ".$token
]);
$res = curl_exec($ch);
$result = json_decode($res, true);

// 👉 구조 확인 (안되면 이거 켜세요)
// var_dump($result); exit;

// 3️⃣ 데이터 추출
$cert = $result['verifiedCustomer'] 
    ?? $result['data']['verifiedCustomer'] 
    ?? null;

// 성별 변환
$gender = $cert['gender'] ?? null;
if ($gender === 'MALE') $gender = 'M';
if ($gender === 'FEMALE') $gender = 'F';

// 4️⃣ 반환
echo json_encode([
    "success" => true,
    "phone" => $cert['phoneNumber'] ?? null,
    "birth" => $cert['birthDate'] ?? null,
    "gender" => $gender,
    "ci" => $cert['ci'] ?? null
]);