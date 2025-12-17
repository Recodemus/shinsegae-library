<?php
// 파일 위치: /config/db_conn.php

$host = 'localhost';
$db_name = 'shinsegae_db';
$username = 'root';   // 본인의 DB 아이디로 변경하세요
$password = '1234';       // 본인의 DB 비밀번호로 변경하세요

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    // 에러 발생 시 예외를 던지도록 설정
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // 데이터를 연관 배열 형태로 가져오도록 설정
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("DB 연결 실패: " . $e->getMessage());
}

// 세션 시작 (로그인 상태 유지를 위해 모든 페이지에 필요)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>