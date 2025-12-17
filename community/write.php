<?php
require_once '../config/db_conn.php';

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

$mode = 'write';
$post_id = $_GET['post_id'] ?? 0;
$board_type = $_GET['board'] ?? 'free';
$post = ['title' => '', 'content' => '', 'board_type' => $board_type];

// 수정 모드일 경우 기존 데이터 불러오기
if ($post_id) {
    $mode = 'edit';
    $stmt = $conn->prepare("SELECT * FROM community_posts WHERE post_id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();

    if (!$post || $post['user_id'] != $_SESSION['user_id']) {
        echo "<script>alert('권한이 없습니다.'); location.href='list.php';</script>";
        exit;
    }
}

// 폼 전송 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $board = $_POST['board_type'];

    if ($mode === 'write') {
        $sql = "INSERT INTO community_posts (user_id, board_type, title, content) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$_SESSION['user_id'], $board, $title, $content]);
    } else {
        $sql = "UPDATE community_posts SET title=?, content=?, board_type=? WHERE post_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$title, $content, $board, $post_id]);
    }

    echo "<script>location.href='list.php?board=$board';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>글쓰기</title>
</head>
<body>
    <h2><?= $mode == 'write' ? '글 작성' : '글 수정' ?></h2>
    <form method="POST">
        <p>
            <select name="board_type">
                <option value="free" <?= $post['board_type'] == 'free' ? 'selected' : '' ?>>자유게시판</option>
                <option value="qna" <?= $post['board_type'] == 'qna' ? 'selected' : '' ?>>질문게시판</option>
                <option value="notice" <?= $post['board_type'] == 'notice' ? 'selected' : '' ?>>공지사항</option>
            </select>
        </p>
        <p><input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" style="width:100%; padding:10px;" placeholder="제목" required></p>
        <p><textarea name="content" style="width:100%; height:300px; padding:10px;" required><?= htmlspecialchars($post['content']) ?></textarea></p>
        <button type="submit">저장하기</button>
        <a href="list.php">취소</a>
    </form>
</body>
</html>