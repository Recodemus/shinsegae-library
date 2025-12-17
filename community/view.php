<?php
require_once '../config/db_conn.php';

$post_id = $_GET['post_id'];
$conn->prepare("UPDATE community_posts SET view_count = view_count + 1 WHERE post_id = ?")->execute([$post_id]); // 조회수 증가

$sql = "SELECT p.*, u.nickname FROM community_posts p JOIN users u ON p.user_id = u.user_id WHERE p.post_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$post_id]);
$post = $stmt->fetch();

// 댓글 목록 가져오기 (target_type = 'post')
$stmt = $conn->prepare("SELECT c.*, u.nickname FROM comments c JOIN users u ON c.user_id = u.user_id WHERE c.target_type='post' AND c.target_id=? ORDER BY c.created_at DESC");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <style>
        body { max-width: 800px; margin: 0 auto; padding: 20px; }
        .post-header { border-bottom: 1px solid #ddd; padding-bottom: 15px; margin-bottom: 20px; }
        .content { min-height: 200px; line-height: 1.6; }
        .btn-group { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="post-header">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <div>
            <span><?= htmlspecialchars($post['nickname']) ?></span> | 
            <span><?= $post['created_at'] ?></span> | 
            <span>조회 <?= $post['view_count'] ?></span>
        </div>
    </div>

    <div class="content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>

    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']): ?>
        <div style="text-align:right;">
            <a href="write.php?post_id=<?= $post_id ?>">수정</a> | 
            <a href="delete_proc.php?post_id=<?= $post_id ?>" onclick="return confirm('정말 삭제하시겠습니까?')">삭제</a>
        </div>
    <?php endif; ?>

    <div class="btn-group">
        <a href="list.php?board=<?= $post['board_type'] ?>">목록으로</a>
    </div>

    <hr>
    <h3>댓글</h3>
    <textarea id="comment-content" style="width:100%; height:60px;"></textarea>
    <button onclick="submitComment()">댓글 등록</button>
    
    <div id="comment-list" style="margin-top:20px;">
        <?php foreach($comments as $cmt): ?>
            <div style="border-bottom:1px solid #eee; padding:10px 0;">
                <strong><?= htmlspecialchars($cmt['nickname']) ?></strong>: <?= htmlspecialchars($cmt['content']) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function submitComment() {
            const content = document.getElementById('comment-content').value;
            // 중요: ajax_interaction.php 위치가 novel 폴더 안에 있으므로 경로 주의 (../novel/ajax_interaction.php)
            fetch('../novel/ajax_interaction.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                // target_type을 'post'로 전송
                body: JSON.stringify({ action: 'add_comment', target_type: 'post', target_id: <?= $post_id ?>, content: content })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) location.reload();
                else alert(data.message);
            });
        }
    </script>
</body>
</html>