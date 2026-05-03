<head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
    <link rel="stylesheet" href="/fitLink/assets/css/register.css">
</head>

<div class="register-page">
    <form method="POST" action="register_process.php" class="register-form">

        <h2>회원가입</h2>

        <input type="text" name="user_id" placeholder="아이디" required>
        <input type="password" name="password" placeholder="비밀번호" required>

        <input type="text" name="phone" placeholder="휴대폰번호 - 다날로 인증받기" required>
        <input type="text" name="nickname" placeholder="닉네임" required>

        <input type="date" name="birth" required>

        <select name="gender" required>
            <option value="">성별 선택</option>
            <option value="M">남자</option>
            <option value="F">여자</option>
        </select>

        <select name="interest" required>
            <option value="">관심 카테고리 선택</option>
            <option value="posture">체형교정</option>
            <option value="body_profile">바디프로필</option>
            <option value="diet">다이어트</option>
            <option value="bulk">체중 증가</option>
            <option value="competition">대회 준비</option>
            <option value="rehab">재활</option>
        </select>

        <button type="submit">회원가입</button>

    </form>
</div>