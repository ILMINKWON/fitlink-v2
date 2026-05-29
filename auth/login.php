<?php
require_once __DIR__ . '/../config/common.php';
require_once __DIR__ . '/../config/db.php';

$REST_API_KEY = $env['KAKAO_REST_API_KEY'];
$redirect_uri = $env['KAKAO_REDIRECT_URI'];

$kakaoURL = "https://kauth.kakao.com/oauth/authorize?client_id={$REST_API_KEY}&redirect_uri={$redirect_uri}&response_type=code";

?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
    <link rel="stylesheet" href="/fitLink/assets/css/style.css">
</head>
<body>

<div class="login-page">

    <button id="toggleBtn" class="toggle-btn">☰</button>

    <div class="login-left" id="toggleArea">
        

        <div class="brand" style="text-align: center;">
            <img src="/fitLink/assets/images/logo.png" class="logo">
            <h2>트레이너와 회원을 연결하는</h2>
            <h2>프리미엄 PT 예약 플랫폼</h2>
            <h2>소중한 나의 건강,돈,시간들을</h2>
            <h2>이제는 증명된 사람에게 받으세요.</h2>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <h2>로그인</h2>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="login_process.php">
                <input type="text" name="user_id" placeholder="아이디" required>
                <input type="password" name="password" placeholder="비밀번호" required>

                <button type="submit" style="background: #5f51fa; color: #fff;">로그인</button>
            </form>

            <div class="links">
                <a href="register.php">회원가입</a>
                <span>|</span>
                <a href="#">비밀번호 찾기</a>
            </div>
            <div class="social-login" style="text-align: center; margin-top: 20px;">
                <div class="social-icons">
                    <a href="<?= $kakaoURL ?>" class="kakao-btn">
                        <img src="/fitLink/assets/images/kakao.png" alt="카카오 로그인">
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const page = document.querySelector('.login-page');
const btn = document.getElementById('toggleBtn');

btn.addEventListener('click', () => {
    page.classList.toggle('hide-left');
});
</script>

</body>
</html>