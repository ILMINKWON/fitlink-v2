<?php
// session_start();

// if (!isset($_SESSION['user_id'])) {
//     header("Location: /fitLink/auth/login.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <title>FitLink</title>
    <link rel="stylesheet" href="/fitLink/assets/css/main.css">
</head>
<body>

<!-- ✅ 1. 헤더 -->
<header class="header">
    <div class="logo">FitLink</div>

    <div class="nav">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span><?= $_SESSION['user_id'] ?>님</span>
            <a href="/fitLink/auth/logout.php">로그아웃</a>
        <?php else: ?>
            <a href="/fitLink/auth/login.php">로그인</a>
            <a href="/fitLink/auth/register.php">회원가입</a>
        <?php endif; ?>
    </div>
</header>

<!-- ✅ 2. 메인 배너 -->
<section class="hero">
    <h1>트레이너와 회원을 연결하는 플랫폼</h1>
    <p>당신에게 맞는 PT를 찾아보세요</p>

    <a href="/fitLink/pages/trainer_list.php" class="cta-btn">
        트레이너 찾기
    </a>
</section>

<!-- ✅ 3. 카테고리 -->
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

<!-- ✅ 4. 추천 트레이너 -->
<section class="trainer">
    <h2>추천 트레이너</h2>

    <div class="trainer-list">
        <div class="card">
            <img src="/fitLink/assets/images/sample_trainer.jpg">
            <h3>홍길동 트레이너</h3>
            <p>다이어트 전문</p>
        </div>

        <div class="card">
            <img src="/fitLink/assets/images/sample_trainer.jpg">
            <h3>김철수 트레이너</h3>
            <p>체형교정 전문</p>
        </div>
    </div>
</section>

<!-- ✅ 5. 후기 -->
<section class="review">
    <h2>회원 후기</h2>

    <div class="review-list">
        <div>"진짜 효과 봤어요!"</div>
        <div>"트레이너 매칭이 너무 편함"</div>
    </div>
</section>

<!-- ✅ 6. 푸터 -->
<footer class="footer">
    <p>© FitLink</p>
</footer>

</body>
</html>