const userIdInput = document.querySelector('input[name="user_id"]');
const msg = document.querySelector('.id-msg');

userIdInput.addEventListener('input', function() {
    const userId = this.value.trim();


    if (userId.length < 4) {
        msg.textContent = '아이디는 4자 이상이어야 합니다.';
        msg.className = 'id-msg error';
        return;
    } 

    fetch('/fitLink/ajax/check_id_ajax.php?user_id=' + userId)
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                msg.textContent = '이미 사용 중인 아이디입니다.';
                msg.className = 'id-msg error';
            } else {
                msg.textContent = '사용 가능한 아이디입니다.';
                msg.className = 'id-msg success';
            }
        });
});

const pwInput = document.querySelector('input[name="password"]');
const pwMsg = document.querySelector('.pw-msg');

const pwConfirmInput = document.querySelector('input[name="confirm_password"]');
const pwConfirmMsg = document.querySelector('.pw-confirm-msg');

pwInput.addEventListener('input', function () {
    const pw = this.value;

    if (pw.length < 6) {
        pwMsg.textContent = '비밀번호는 6자 이상 입력하세요.';
        pwMsg.className = 'pw-msg error';
    } else {
        pwMsg.textContent = '사용 가능한 비밀번호입니다.';
        pwMsg.className = 'pw-msg success';
    }
});

pwConfirmInput.addEventListener('input', function () {
    const pw = pwInput.value;
    const confirmPw = this.value;

    if (confirmPw === '') {
        pwConfirmMsg.textContent = '';
        return;
    }

    if (pw !== confirmPw) {
        pwConfirmMsg.textContent = '비밀번호가 일치하지 않습니다.';
        pwConfirmMsg.className = 'pw-confirm-msg error';
    } else {
        pwConfirmMsg.textContent = '비밀번호가 일치합니다.';
        pwConfirmMsg.className = 'pw-confirm-msg success';
    }
});


document.querySelector('.cert-btn').addEventListener('click', function () {

  PortOne.requestIdentityVerification({
    storeId: "store-d10ff8b4-7a6c-4094-8ad0-b591a4f0b93f",
    identityVerificationId: "cert_" + new Date().getTime(),
    channelKey: "channel-key-a8fa7931-8c5f-4c7d-ae8a-d0907fe0783e"
  })
  .then(function (res) {

    fetch('/fitLink/ajax/cert_check_ajax.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            identityVerificationId: res.identityVerificationId
        })
    })
    .then(res => res.json())
    .then(data => {

        if (!data.success) {
            alert("인증 실패");
            return;
        }

        if (data.phone) {
            document.querySelector('input[name="phone"]').value = data.phone;
        }

        if (data.birth) {
            document.querySelector('input[name="birth"]').value = data.birth;
        }

        if (data.gender) {
            document.querySelector('select[name="gender"]').value = data.gender;
        }

        if (data.name) {
            document.querySelector('input[name="name"]').value = data.name;
        }

        document.querySelector('.cert-btn').innerText = "인증완료";
        document.querySelector('.cert-btn').disabled = true;

    });

  });

});