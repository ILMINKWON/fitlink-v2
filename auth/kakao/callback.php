<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$env = parse_ini_file(__DIR__ . '/../../.env');

$client_id = $env['KAKAO_REST_API_KEY'];
$redirect_uri = $env['KAKAO_REDIRECT_URI'];
$client_secret = $env['KAKAO_CLIENT_SECRET'];

$code = $_GET['code'];

$token_url = "https://kauth.kakao.com/oauth/token";

$data = [
    "grant_type" => "authorization_code",
    "client_id" => $client_id,
    "client_secret" => $client_secret,
    "redirect_uri" => $redirect_uri,
    "code" => $code
];

$options = [
    "http" => [
        "method" => "POST",
        "header" => "Content-type: application/x-www-form-urlencoded\r\n",
        "content" => http_build_query($data),
        "ignore_errors" => true
    ]
];

$context = stream_context_create($options);

$response = file_get_contents($token_url, false, $context);

$result = json_decode($response, true);

$access_token = $result['access_token'];

$user_url = "https://kapi.kakao.com/v2/user/me";

$options = [
    "http" => [
        "method" => "GET",
        "header" => "Authorization: Bearer " . $access_token
    ]
];

$context = stream_context_create($options);

$user_response = file_get_contents($user_url, false, $context);

$user = json_decode($user_response, true);

if (isset($user['id'])) {

    $_SESSION['kakao_id'] = $user['id'];

    header("Location: /fitLink/index.php");
    exit;
} else {
    echo "카카오 로그인 실패";
}