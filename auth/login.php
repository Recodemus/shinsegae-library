<?php
// 파일 위치: /auth/login.php
require_once '../config/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // 아이디로 회원 정보 조회
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // 회원 정보가 있고, 비밀번호가 일치하는지 확인
    if ($user && password_verify($password, $user['password'])) {
        // 로그인 성공: 세션에 주요 정보 저장
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['nickname'] = $user['nickname'];
        $_SESSION['role'] = $user['role'];

        // 메인 페이지로 이동 (index.php는 최상위 폴더에 있다고 가정)
        echo "<script>location.href='../index.php';</script>";
        exit;
    } else {
        echo "<script>alert('아이디 또는 비밀번호가 일치하지 않습니다.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>신세계서재 - 로그인</title>
</head>
<body>
    <h2>로그인</h2>
    <form method="POST" action="">
        <p><input type="text" name="username" placeholder="아이디" required></p>
        <p><input type="password" name="password" placeholder="비밀번호" required></p>
        <button type="submit">로그인</button>
    </form>
    <p><a href="register.php">회원가입</a></p>
</body>
</html>