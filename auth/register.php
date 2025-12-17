<?php
// 파일 위치: /auth/register.php
require_once '../config/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // 원본 비밀번호
    $nickname = trim($_POST['nickname']);
    $email = trim($_POST['email']);

    // 비밀번호 암호화 (보안 필수)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (username, password, nickname, email) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username, $hashed_password, $nickname, $email]);
        
        echo "<script>alert('회원가입이 완료되었습니다! 로그인해주세요.'); location.href='login.php';</script>";
        exit;
    } catch(PDOException $e) {
        // 아이디 중복 에러 코드 (23000) 처리
        if ($e->getCode() == 23000) {
            echo "<script>alert('이미 사용 중인 아이디입니다.');</script>";
        } else {
            echo "오류 발생: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>신세계서재 - 회원가입</title>
</head>
<body>
    <h2>회원가입</h2>
    <form method="POST" action="">
        <p><input type="text" name="username" placeholder="아이디" required></p>
        <p><input type="password" name="password" placeholder="비밀번호" required></p>
        <p><input type="text" name="nickname" placeholder="닉네임" required></p>
        <p><input type="email" name="email" placeholder="이메일" required></p>
        <button type="submit">가입하기</button>
    </form>
    <p><a href="login.php">이미 계정이 있으신가요? 로그인</a></p>
</body>
</html>