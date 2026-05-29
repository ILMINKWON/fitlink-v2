<?php
session_start();
$title = 'FitLink - 검증된 트레이너 예약 플랫폼';


$mb_id = $_SESSION['mb_id'] ?? null;
$mb_nickname = $_SESSION['mb_nickname'] ?? null;
$mb_name = $_SESSION['mb_name'] ?? null;

?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <?php include __DIR__ . '/includes/head.php'; ?>
    <link rel="stylesheet" href="/fitLink/assets/css/main.css">
</head>
<body>

<header class="header">
    <a href="/fitLink/index.php" class="logo">FitLink</a>
    <nav class="nav">
        <?php if ($mb_id): ?>
            <span class="nav-user"><?= htmlspecialchars($mb_nickname) ?>님</span>
            <a href="/fitLink/auth/logout.php" class="nav-btn">로그아웃</a>
        <?php else: ?>
            <a href="/fitLink/auth/login.php">로그인</a>
            <a href="/fitLink/auth/register.php" class="nav-btn">회원가입</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <h1>검증된 트레이너와<br>나를 연결하다</h1>
    <p>내 위치 기반으로 가까운 검증 트레이너를 찾고, 무료 OT를 신청해보세요</p>
    <a href="/fitLink/pages/trainer_map.php" class="cta-btn">트레이너 찾기</a>
</section>

<section class="category">
    <h2>목표별 PT 찾기</h2>
    <div class="category-list">
        <div>체형교정</div>
        <div>다이어트</div>
        <div>체중 증가</div>
        <div>바디프로필</div>
        <div>재활</div>
        <div>대회 준비</div>
    </div>
</section>

<section class="trainer">
    <h2>추천 트레이너</h2>
    <div class="trainer-list">
        <div class="card">
            <img src="/fitLink/assets/images/sample_trainer.jpg" alt="트레이너">
            <h3>홍길동 트레이너</h3>
            <p>다이어트 전문</p>
        </div>
        <div class="card">
            <img src="/fitLink/assets/images/sample_trainer.jpg" alt="트레이너">
            <h3>김철수 트레이너</h3>
            <p>체형교정 전문</p>
        </div>
    </div>
</section>

<section class="review">
    <h2>회원 후기</h2>
    <div class="review-list">
        <div>"진짜 효과 봤어요!"</div>
        <div>"트레이너 매칭이 너무 편함"</div>
    </div>
</section>

<footer class="footer">
    <p>© 2026 FitLink. All rights reserved.</p>
</footer>

</body>
</html>
