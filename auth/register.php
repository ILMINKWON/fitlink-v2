<head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
    <link rel="stylesheet" href="/fitLink/assets/css/register.css">
</head>


<body>
    <div class="register-page">
        <form method="POST" action="/fitLink/auth/register_process.php" class="register-form">

            <h2>회원가입</h2>

            <div class="form-group">
                <input type="text" name="user_id" placeholder="아이디" required>
                <small class="id-msg"></small>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="비밀번호" required>
                <small class="pw-msg"></small>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="비밀번호 확인" required>
                <small class="pw-confirm-msg"></small>
            </div>

           <div class="form-group phone-group">
                <input type="text" name="phone" placeholder="휴대폰번호" readonly>
                <button type="button" class="cert-btn">본인인증</button>    
            </div>

            <div class="form-group">
                <input type="text" name="name" placeholder="이름" readonly>
            </div>
            
            <div class="form-group">
                <select name="gender" readonly required>
                    <option value="">성별</option>
                    <option value="M">남자</option>
                    <option value="F">여자</option>
                </select>
            </div>  
           

            <div class="form-group">
                <input type="date" name="birth" required readonly>
            </div>

            <div class="form-group">
                <input type="text" name="nickname" placeholder="닉네임" required>
            </div>



            <div class="form-group">
                <label>관심 카테고리</label>
                <div class="checkbox-group">
                    <label><input type="checkbox" name="interest[]" value="1"> 체형교정</label>
                    <label><input type="checkbox" name="interest[]" value="2"> 바디프로필</label>
                    <label><input type="checkbox" name="interest[]" value="3"> 다이어트</label>
                    <label><input type="checkbox" name="interest[]" value="4"> 체중 증가</label>
                    <label><input type="checkbox" name="interest[]" value="5"> 대회 준비</label>
                    <label><input type="checkbox" name="interest[]" value="6"> 재활</label>
                </div>
            </div>

            <button type="submit">회원가입</button>

        </form>
    </div>
    <!-- <script src="https://cdn.iamport.kr/v1/iamport.js"></script> -->
    <script src="https://cdn.portone.io/v2/browser-sdk.js"></script>
    <script src="/fitLink/assets/js/register.js"></script>
</body>