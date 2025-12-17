<?php
require_once '../config/db_conn.php';

$post_id = $_GET['post_id'];
$user_id = $_SESSION['user_id'] ?? 0;

// 작성자 확인 후 삭제
$stmt = $conn->prepare("DELETE FROM community_posts WHERE post_id = ? AND user_id = ?");
$stmt->execute([$post_id, $user_id]);

if ($stmt->rowCount() > 0) {
    echo "<script>alert('삭제되었습니다.'); location.href='list.php';</script>";
} else {
    echo "<script>alert('삭제 권한이 없거나 이미 삭제된 글입니다.'); history.back();</script>";
}
?>