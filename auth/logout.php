<?php
// 파일 위치: /auth/logout.php
session_start();
session_destroy(); // 모든 세션 데이터 삭제
header("Location: ../index.php"); // 메인으로 리다이렉트
exit;
?>