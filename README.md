
# FITLINK를 실제 서비스처럼 끝까지 만들어보기

### 1. 프로젝트 개요

### 1.1 프로젝트명

**FITLINK**  
검증된 트레이너 기반 위치 기반 예약·OT·PT·회원관리 플랫폼 / 헬스장과 트레이너 , 사용자까지 세 역할의 win-win 구조

- 회원가입 ✔
- 로그인 ✔
- 세션 ✔
- 게시판 CRUD ✔
#### 이후 라라벨 프레임워크 사용
	
### 1.2 프로젝트 목적

FITLINK는 사용자가 자신의 현재 위치를 기준으로 가까운 검증된 트레이너를 찾고, 무료 OT 또는 PT 수업을 예약할 수 있는 플랫폼이다. 트레이너는 플랫폼을 통해 본인의 자격증 또는 검증 URL을 제출하고, 관리자의 승인 절차를 거친 뒤에만 활동할 수 있다.

또한 트레이너는 회원 관리, 수업 일정 관리, PT 진행 기록, 운동 기록 관리, 회원 피드백 등을 하나의 시스템에서 처리할 수 있다.

### 1.3 핵심 가치

- 사용자는 검증된 트레이너만 조회 가능
    
- 위치 기반으로 가까운 트레이너 검색 가능
    
- 무료 OT 예약을 통해 진입 장벽 감소
    
- 트레이너는 회원관리와 PT 관리를 통합적으로 수행 가능
    
- 관리자 승인 기반으로 플랫폼 신뢰도 확보
    

---

## 2. 서비스 핵심 컨셉

### 2.1 사용자 관점

사용자는 카카오맵 API를 기반으로 본인 위치 주변의 검증된 트레이너를 확인할 수 있다. 트레이너 상세 페이지에서는 자격 정보, 경력, 수업 가능 지역, 후기, 평점, 무료 OT 가능 여부를 확인한 뒤 예약을 신청할 수 있다.

### 2.2 트레이너 관점

트레이너는 회원가입 후 자격증 이미지 또는 검증 가능한 URL을 제출한다. 관리자의 승인 이후 플랫폼에 노출되며, 이후 회원 예약 관리, OT 일정 관리, PT 수업 기록, 회원별 운동 기록 관리 기능을 사용할 수 있다.

### 2.3 관리자 관점

관리자는 트레이너 검증 신청을 확인하고 승인/반려 처리한다. 또한 회원, 트레이너, 예약, 후기, 신고 내역, 수업 현황 등을 관리한다.

---

## 3. 사용자 유형

### 3.1 일반 회원

- 회원가입 / 로그인
    
- 내 위치 기반 트레이너 조회
    
- 트레이너 상세 조회
    
- 무료 OT 예약
    
- PT 예약 신청
    
- 예약 내역 확인
    
- 수업 완료 후 후기 작성
    
- 운동 기록 조회
    
- 인바디 기록 등록 또는 업로드

- 추천인 구조

- 로그기록을 추적하여 수익구조에 도움이 되는 부분을 활용해 서비스를 확장한다.
    

### 3.2 트레이너

- 트레이너 회원가입
    
- 자격증 이미지 또는 검증 URL 제출
    
- 관리자 승인 후 활동 가능
    
- 프로필 등록 및 수정
    
- 수업 가능 지역 설정
    
- 예약 요청 확인
    
- 예약 승인 / 거절
    
- 회원 목록 관리
    
- PT 수업 기록 작성
    
- 운동 피드백 작성
    
- 회원별 운동 기록 관리
    

### 3.3 관리자

- 트레이너 검증 신청 목록 조회
    
- 자격증 이미지 / URL 확인
    
- 트레이너 승인 / 반려
    
- 회원 관리
    
- 트레이너 관리
    
- 예약 관리
    
- 후기 관리
    
- 신고 관리
    
- 통계 확인
    

---

## 4. 주요 기능 정의

## 4.1 회원 기능

### 4.1.1 회원가입 / 로그인

- 일반 회원과 트레이너 회원가입을 분리한다.
    
- 로그인 후 권한에 따라 다른 화면으로 이동한다.

- 소셜로그인 기능을 활용해 일반 회원가입과 소셜로그인을 구분한다.
    
- 사용자 유형은 `USER`, `TRAINER`, `ADMIN`으로 구분한다.
    

### 4.1.2 위치 기반 트레이너 조회

- 카카오맵 API를 사용하여 사용자의 현재 위치를 가져온다.
    
- 사용자 위치 기준 반경 내 트레이너를 조회한다.
    
- 거리순, 평점순, 후기순, 무료 OT 가능 여부로 필터링한다.
    

### 4.1.3 트레이너 상세 조회

사용자는 트레이너 상세 페이지에서 다음 정보를 확인할 수 있다.

- 프로필 이미지
    
- 이름 또는 활동명
    
- 자격증 검증 여부
    
- 경력
    
- 전문 분야
    
- 수업 가능 지역
    
- 소개글
    
- 평점
    
- 후기
    
- 무료 OT 가능 여부
    
- 예약 가능 시간
    

### 4.1.4 무료 OT 예약

- 사용자는 검증된 트레이너에게 무료 OT를 예약할 수 있다.
    
- 트레이너는 예약 요청을 승인 또는 거절할 수 있다.
    
- 예약 상태는 `대기`, `승인`, `거절`, `취소`, `완료`로 관리한다.
    

### 4.1.5 후기 작성

- 수업 완료 후에만 후기를 작성할 수 있다.
    
- 후기 작성자는 본인 후기만 수정/삭제할 수 있다.
    
- 관리자는 부적절한 후기를 숨김 처리할 수 있다.
    

---

## 4.2 트레이너 기능

### 4.2.1 트레이너 검증 신청

트레이너는 회원가입 후 다음 자료를 제출한다.

- 자격증 이미지 파일
    
- 검증 가능한 URL
    
- 경력 설명
    
- 소속 헬스장 정보
    
- 활동 가능 지역
    

관리자가 승인하기 전까지 트레이너는 사용자 검색 결과에 노출되지 않는다.

### 4.2.2 트레이너 승인 상태

트레이너 검증 상태는 다음과 같이 관리한다.

- `PENDING`: 승인 대기
    
- `APPROVED`: 승인 완료
    
- `REJECTED`: 반려
    
- `SUSPENDED`: 활동 정지
    

### 4.2.3 예약 관리

트레이너는 사용자 예약 요청을 확인하고 승인 또는 거절할 수 있다.

- 예약 요청 목록 조회
    
- 예약 상세 조회
    
- 예약 승인
    
- 예약 거절
    
- 예약 일정 변경 요청
    
- 예약 완료 처리
    

### 4.2.4 회원 관리

트레이너는 본인과 연결된 회원을 관리할 수 있다.

- 회원 목록 조회
    
- 회원 상세 조회
    
- 회원별 수업 기록 확인
    
- 회원별 운동 기록 확인
    
- 회원 메모 작성
    
- 회원 피드백 작성
    

### 4.2.5 PT 수업 관리

트레이너는 PT 수업 단위로 기록을 남긴다.

- 수업 날짜
    
- 수업 시간
    
- 운동 부위
    
- 운동 종목
    
- 세트 / 횟수 / 중량
    
- 트레이너 코멘트
    
- 다음 수업 목표 및 주 별과 월 별 계획 작성
    

---

## 4.3 관리자 기능

### 4.3.1 트레이너 검증 관리

관리자는 트레이너가 제출한 자격증 이미지 또는 검증 URL을 확인한다.

처리 가능 상태:

- 승인
    
- 반려
    
- 보류
    
- 활동 정지
    

반려 시에는 반려 사유를 입력한다.

### 4.3.2 회원 관리

- 회원 목록 조회
    
- 회원 상세 조회
    
- 회원 상태 변경
    
- 비정상 사용자 제재
    

### 4.3.3 트레이너 관리

- 트레이너 목록 조회
    
- 승인 상태 확인
    
- 트레이너 활동 상태 변경
    
- 후기 및 예약 현황 확인
    

### 4.3.4 예약 관리

- 전체 예약 목록 조회
    
- 예약 상태 확인
    
- 예약 취소/분쟁 확인
    

### 4.3.5 후기 관리

- 후기 목록 조회
    
- 신고된 후기 확인
    
- 후기 숨김 처리
    

---

## 5. 핵심 프로세스

## 5.1 트레이너 검증 프로세스

1. 트레이너 회원가입
    
2. 자격증 이미지 또는 검증 URL 제출
    
3. 관리자 검토
    
4. 승인 또는 반려
    
5. 승인된 트레이너만 플랫폼 노출
    
6. 사용자 예약 가능
    

## 5.2 사용자 예약 프로세스

1. 사용자 로그인
    
2. 현재 위치 확인
    
3. 주변 검증 트레이너 조회
    
4. 트레이너 상세 조회
    
5. 무료 OT 또는 PT 예약 신청
    
6. 트레이너 승인
    
7. 수업 진행
    
8. 수업 완료 처리
    
9. 후기 작성
    

## 5.3 회원관리 프로세스

1. 사용자가 트레이너에게 예약 신청
    
2. 트레이너가 예약 승인
    
3. 수업 완료 후 회원으로 연결
    
4. 트레이너가 회원별 운동 기록 작성
    
5. 회원은 본인 운동 기록 확인
    
6. 트레이너는 피드백 작성
    

---

## 6. 화면 구성

## 6.1 사용자 화면

### 메인 화면

- 현재 위치 기반 추천 트레이너
    
- 인기 트레이너
    
- 무료 OT 가능 트레이너
    
- 주변 헬스장 / 트레이너 지도 표시
    

### 트레이너 목록 화면

- 거리순 정렬
    
- 평점순 정렬
    
- 후기순 정렬
    
- 전문 분야 필터
    
- 무료 OT 가능 여부 필터
    

### 트레이너 상세 화면

- 프로필 정보
    
- 검증 배지
    
- 자격 정보
    
- 수업 가능 시간
    
- 후기 목록
    
- 예약 버튼
    

### 예약 화면

- 날짜 선택
    
- 시간 선택
    
- 예약 유형 선택: 무료 OT / PT
    
- 요청사항 입력
    
- 예약 신청
    

### 마이페이지

- 내 예약 내역
    
- 내 운동 기록
    
- 내 인바디 기록
    
- 내가 작성한 후기
    

---

## 6.2 트레이너 화면

### 트레이너 대시보드

- 오늘 예약 목록
    
- 승인 대기 예약
    
- 관리 중인 회원 수
    
- 이번 달 수업 수
    

### 검증 신청 화면

- 자격증 이미지 업로드
    
- 검증 URL 입력
    
- 경력 입력
    
- 소속 헬스장 정보 입력
    

### 예약 관리 화면

- 예약 요청 목록
    
- 승인/거절 처리
    
- 예약 상태 변경
    

### 회원 관리 화면

- 내 회원 목록
    
- 회원별 상세 기록
    
- 운동 기록 작성
    
- 피드백 작성
    

### PT 기록 작성 화면

- 운동 종목 입력
    
- 세트/횟수/중량 입력
    
- 수업 메모 작성
    
- 다음 목표 작성
    

---

## 6.3 관리자 화면

### 관리자 대시보드

- 전체 회원 수
    
- 전체 트레이너 수
    
- 승인 대기 트레이너 수
    
- 오늘 예약 수
    
- 신고된 후기 수
    

### 트레이너 검증 관리 화면

- 승인 대기 목록
    
- 제출 자료 확인
    
- 승인 / 반려 처리
    
- 반려 사유 입력
    

### 회원 관리 화면

- 회원 검색
    
- 회원 상태 변경
    

### 예약 관리 화면

- 전체 예약 현황
    
- 예약 상태 조회
    

### 후기 관리 화면

- 후기 목록
    
- 신고 후기 확인
    
- 숨김 처리
    

---

## 7. 데이터베이스 설계 초안

## 7.1 members 테이블

일반 사용자, 트레이너, 관리자 공통 회원 테이블

|컬럼명|타입|설명|
|---|---|---|
|mb_idx|INT PK|회원 PK|
|mb_id|VARCHAR|로그인 ID|
|mb_password|VARCHAR|비밀번호|
|mb_name|VARCHAR|이름|
|mb_phone|VARCHAR|연락처|
|mb_email|VARCHAR|이메일|
|mb_role|ENUM|USER / TRAINER / ADMIN|
|mb_status|ENUM|ACTIVE / SUSPENDED / WITHDRAWN|
|create_date|DATETIME|생성일|
|update_date|DATETIME|수정일|
|delete_date|DATETIME|삭제일|

---

## 7.2 trainer_profiles 테이블

트레이너 상세 프로필 테이블

|컬럼명|타입|설명|
|---|---|---|
|tp_idx|INT PK|트레이너 프로필 PK|
|mb_idx|INT FK|회원 PK|
|tp_profile_img|VARCHAR|프로필 이미지|
|tp_intro|TEXT|소개글|
|tp_career|TEXT|경력|
|tp_specialty|VARCHAR|전문 분야|
|tp_gym_name|VARCHAR|소속 헬스장|
|tp_address|VARCHAR|활동 주소|
|tp_latitude|DECIMAL|위도|
|tp_longitude|DECIMAL|경도|
|tp_free_ot_yn|CHAR|무료 OT 가능 여부|
|tp_verify_status|ENUM|PENDING / APPROVED / REJECTED / SUSPENDED|
|create_date|DATETIME|생성일|
|update_date|DATETIME|수정일|

---

## 7.3 trainer_verifications 테이블

트레이너 검증 신청 테이블

|컬럼명|타입|설명|
|---|---|---|
|tv_idx|INT PK|검증 신청 PK|
|mb_idx|INT FK|트레이너 회원 PK|
|tv_cert_img|VARCHAR|자격증 이미지 경로|
|tv_verify_url|VARCHAR|검증 URL|
|tv_status|ENUM|PENDING / APPROVED / REJECTED|
|tv_reject_reason|TEXT|반려 사유|
|admin_idx|INT|처리 관리자|
|reviewed_at|DATETIME|검토일|
|create_date|DATETIME|신청일|

---

## 7.4 reservations 테이블

예약 테이블

|컬럼명|타입|설명|
|---|---|---|
|rv_idx|INT PK|예약 PK|
|user_idx|INT FK|일반 회원 PK|
|trainer_idx|INT FK|트레이너 회원 PK|
|rv_type|ENUM|FREE_OT / PT|
|rv_date|DATE|예약 날짜|
|rv_start_time|TIME|시작 시간|
|rv_end_time|TIME|종료 시간|
|rv_status|ENUM|PENDING / APPROVED / REJECTED / CANCELED / COMPLETED|
|rv_request_msg|TEXT|사용자 요청사항|
|rv_reject_reason|TEXT|거절 사유|
|create_date|DATETIME|생성일|
|update_date|DATETIME|수정일|

---

## 7.5 trainer_members 테이블

트레이너와 회원 연결 테이블

|컬럼명|타입|설명|
|---|---|---|
|tm_idx|INT PK|연결 PK|
|trainer_idx|INT FK|트레이너 회원 PK|
|user_idx|INT FK|일반 회원 PK|
|rv_idx|INT FK|최초 연결 예약 PK|
|tm_status|ENUM|ACTIVE / ENDED|
|create_date|DATETIME|연결일|

---

## 7.6 pt_sessions 테이블

PT 수업 기록 테이블

|컬럼명|타입|설명|
|---|---|---|
|ps_idx|INT PK|수업 기록 PK|
|trainer_idx|INT FK|트레이너 회원 PK|
|user_idx|INT FK|일반 회원 PK|
|rv_idx|INT FK|예약 PK|
|ps_date|DATE|수업일|
|ps_part|VARCHAR|운동 부위|
|ps_memo|TEXT|수업 메모|
|ps_feedback|TEXT|트레이너 피드백|
|create_date|DATETIME|생성일|

---

## 7.7 pt_session_exercises 테이블

수업별 운동 상세 기록 테이블

|컬럼명|타입|설명|
|---|---|---|
|pse_idx|INT PK|운동 기록 PK|
|ps_idx|INT FK|PT 수업 기록 PK|
|exercise_name|VARCHAR|운동명|
|set_count|INT|세트 수|
|reps|INT|반복 횟수|
|weight|DECIMAL|중량|
|memo|TEXT|메모|

---

## 7.8 reviews 테이블

후기 테이블

|컬럼명|타입|설명|
|---|---|---|
|rvw_idx|INT PK|후기 PK|
|user_idx|INT FK|작성자|
|trainer_idx|INT FK|트레이너|
|reservation_idx|INT FK|예약 PK|
|rating|INT|평점|
|content|TEXT|후기 내용|
|is_hidden|CHAR|숨김 여부|
|create_date|DATETIME|작성일|
|update_date|DATETIME|수정일|
|delete_date|DATETIME|삭제일|

---

## 7.9 inbody_records 테이블

인바디 기록 테이블

|컬럼명|타입|설명|
|---|---|---|
|ib_idx|INT PK|인바디 기록 PK|
|user_idx|INT FK|회원 PK|
|ib_file_path|VARCHAR|업로드 파일 경로|
|weight|DECIMAL|체중|
|skeletal_muscle_mass|DECIMAL|골격근량|
|body_fat_mass|DECIMAL|체지방량|
|body_fat_percentage|DECIMAL|체지방률|
|bmi|DECIMAL|BMI|
|summary|TEXT|요약 결과|
|measured_at|DATE|측정일|
|create_date|DATETIME|등록일|

---

## 8. 주요 API 설계 초안

## 8.1 사용자 API

### 주변 트레이너 조회

`GET /api/trainers/nearby`

요청 파라미터:

- latitude
    
- longitude
    
- distance
    
- specialty
    
- free_ot_yn
    

응답 데이터:

- 트레이너 목록
    
- 거리
    
- 평점
    
- 후기 수
    
- 검증 여부
    

### 트레이너 상세 조회

`GET /api/trainers/{trainerId}`

### 예약 신청

`POST /api/reservations`

### 내 예약 목록 조회

`GET /api/me/reservations`

### 후기 작성

`POST /api/reviews`

---

## 8.2 트레이너 API

### 검증 신청

`POST /api/trainer/verifications`

### 예약 요청 목록 조회

`GET /api/trainer/reservations`

### 예약 승인

`PATCH /api/trainer/reservations/{reservationId}/approve`

### 예약 거절

`PATCH /api/trainer/reservations/{reservationId}/reject`

### 회원 목록 조회

`GET /api/trainer/members`

### PT 기록 작성

`POST /api/trainer/pt-sessions`

---

## 8.3 관리자 API

### 검증 대기 트레이너 목록

`GET /api/admin/trainer-verifications`

### 트레이너 승인

`PATCH /api/admin/trainer-verifications/{verificationId}/approve`

### 트레이너 반려

`PATCH /api/admin/trainer-verifications/{verificationId}/reject`

### 회원 목록 조회

`GET /api/admin/members`

### 예약 목록 조회

`GET /api/admin/reservations`

---

## 9. 예약 상태 흐름

```text
PENDING → APPROVED → COMPLETED
   ↓          ↓
REJECTED   CANCELED
```

### 상태 설명

- `PENDING`: 사용자가 예약 신청한 상태
    
- `APPROVED`: 트레이너가 승인한 상태
    
- `REJECTED`: 트레이너가 거절한 상태
    
- `CANCELED`: 사용자 또는 트레이너가 취소한 상태
    
- `COMPLETED`: 수업이 완료된 상태
    

---

## 10. 트레이너 검증 상태 흐름

```text
PENDING → APPROVED
   ↓
REJECTED
   ↓
재신청 가능
```

관리자 승인 전까지 트레이너는 플랫폼에 노출되지 않는다.

---

## 11. 권한 설계

|기능|일반 회원|트레이너|관리자|
|---|---|---|---|
|트레이너 조회|가능|가능|가능|
|예약 신청|가능|불가|가능|
|예약 승인|불가|가능|가능|
|PT 기록 작성|불가|가능|가능|
|트레이너 검증 승인|불가|불가|가능|
|후기 작성|가능|불가|가능|
|회원 관리|본인 정보만|담당 회원만|전체 가능|

---

## 12. 기술 스택 제안

### 프론트엔드

- HTML
    
- CSS
    
- JavaScript
    
- jQuery 또는 React
    
- Kakao Map API
    

### 백엔드

- PHP 또는 Java/Spring
    
- REST API 구조
    
- 세션 또는 JWT 인증
    

### 데이터베이스

- MySQL
    

### 외부 API

- Kakao Map API
    
- Kakao Login API
    
- Kakao Pay API 선택 가능
    
- OCR API 선택 가능

- 다날 및 결제 기능
    

### 확장 기술

- Redis: 예약 중복 방지, 캐싱
    
- WebSocket: 예약 알림, 실시간 메시지
    
- OCR: 인바디 결과지 분석
    

---

## 13. 동시성 고려 사항

예약 시스템에서는 동일한 시간대에 여러 사용자가 동시에 예약 신청할 수 있다. 따라서 다음 처리가 필요하다.

### 13.1 기본 처리

- 예약 등록 전 동일 트레이너, 동일 시간대 예약 존재 여부 확인
    
- DB UNIQUE 제약 또는 트랜잭션 처리 적용
    

### 13.2 권장 처리

- MySQL 트랜잭션 사용
    
- 예약 시간 중복 체크
    
- Redis Lock 적용 가능
    

---

## 14. 보안 고려 사항

### 14.1 파일 업로드 보안

트레이너 자격증 이미지와 인바디 파일 업로드 기능이 있으므로 다음 보안 처리가 필요하다.

- 확장자 검증
    
- MIME 타입 검증
    
- 파일명 랜덤 변경
    
- 업로드 경로 분리
    
- 실행 파일 업로드 차단
    
- 파일 크기 제한
    

### 14.2 권한 검증

- 일반 회원은 본인 예약만 조회 가능
    
- 트레이너는 본인에게 예약한 회원만 조회 가능
    
- 관리자는 전체 조회 가능
    

### 14.3 SQL Injection 방어

- Prepared Statement 사용
    
- 사용자 입력값 직접 SQL에 연결 금지
    

### 14.4 XSS 방어

- 출력 시 HTML 이스케이프 처리
    
- 후기, 소개글, 메모 등에 스크립트 삽입 방지
    

---

## 15. 인바디 업로드 기능 확장

### 15.1 1차 구현 방식

초기 버전에서는 사용자가 직접 인바디 수치를 입력하도록 한다.

입력 항목:

- 체중
    
- 골격근량
    
- 체지방량
    
- 체지방률
    
- BMI
    
- 측정일
    

### 15.2 2차 구현 방식

이미지 또는 PDF 업로드 후 OCR을 통해 자동 추출한다.

처리 흐름:

1. 사용자가 인바디 결과지 업로드
    
2. 서버에 파일 저장
    
3. OCR 처리
    
4. 주요 수치 추출
    
5. 사용자가 추출 결과 확인
    
6. 최종 저장
    
7. 요약 결과 생성
    

### 15.3 주의 사항

- 의료 진단처럼 표현하지 않는다.
    
- “참고용 운동 관리 정보”로 제공한다.
    
- 정확하지 않을 수 있으므로 사용자가 수정할 수 있게 한다.
    

---

## 16. MVP 개발 범위

### 1차 MVP

- 회원가입 / 로그인
    
- 트레이너 회원가입
    
- 트레이너 검증 신청
    
- 관리자 승인 / 반려
    
- 승인된 트레이너 목록 조회
    
- 카카오맵 기반 위치 표시
    
- 무료 OT 예약
    
- 트레이너 예약 승인 / 거절
    
- 후기 작성
    

### 2차 확장

- PT 회원관리
    
- 운동 기록 관리
    
- 인바디 수동 입력
    
- 트레이너 피드백
    
- 예약 알림
    

### 3차 확장

- 인바디 OCR 업로드
    
- 결제 기능
    
- Redis 기반 예약 동시성 처리
    
- WebSocket 알림
    
- 트레이너 정산 시스템
    

---
## 17. 최종 정리

FITLINK는 헬스 트레이너와 사용자를 단순 연결하는 서비스가 아니라, 검증된 트레이너 기반 신뢰형 예약 플랫폼이다. 사용자는 위치 기반으로 가까운 트레이너를 찾고 무료 OT를 받을 수 있으며, 트레이너는 플랫폼을 통해 회원관리와 PT 관리를 체계적으로 수행할 수 있다.

관리자 승인 구조, 위치 기반 검색, 예약 상태 관리, 회원별 운동 기록, 인바디 데이터 관리까지 포함하여 좀 더 나은 플랫폼을 만든다.