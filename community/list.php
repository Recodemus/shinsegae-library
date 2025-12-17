<?php
require_once '../config/db_conn.php';

// 카테고리 선택 (기본값: free)
$category = $_GET['board'] ?? 'free';
$category_map = ['free' => '자유게시판', 'qna' => '질문게시판', 'notice' => '공지사항'];
$board_name = $category_map[$category] ?? '자유게시판';

// 게시글 목록 가져오기
$sql = "SELECT p.*, u.nickname, 
        (SELECT COUNT(*) FROM comments WHERE target_type='post' AND target_id=p.post_id) as comment_count 
        FROM community_posts p 
        JOIN users u ON p.user_id = u.user_id 
        WHERE p.board_type = ? 
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$category]);
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>커뮤니티 - 신세계서재</title>
    <style>
        body { padding: 20px; max-width: 800px; margin: 0 auto; }
        .tab-menu { display: flex; border-bottom: 2px solid #333; margin-bottom: 20px; }
        .tab-menu a { padding: 10px 20px; text-decoration: none; color: #666; }
        .tab-menu a.active { background: #333; color: white; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        .title-cell { text-align: left; }
        .btn-write { float: right; padding: 8px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>커뮤니티</h1>
    <div style="margin-bottom: 20px;">
        <a href="../index.php">🏠 메인으로</a>
    </div>

    <div class="tab-menu">
        <a href="?board=free" class="<?= $category == 'free' ? 'active' : '' ?>">자유</a>
        <a href="?board=qna" class="<?= $category == 'qna' ? 'active' : '' ?>">질문</a>
        <a href="?board=notice" class="<?= $category == 'notice' ? 'active' : '' ?>">공지</a>
    </div>

    <a href="write.php?board=<?= $category ?>" class="btn-write">✍ 글쓰기</a>

    <table>
        <thead>
            <tr>
                <th width="60">번호</th>
                <th>제목</th>
                <th width="100">작성자</th>
                <th width="100">날짜</th>
                <th width="60">조회</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($posts as $post): ?>
                <tr>
                    <td><?= $post['post_id'] ?></td>
                    <td class="title-cell">
                        <a href="view.php?post_id=<?= $post['post_id'] ?>" style="color:#333; text-decoration:none;">
                            <?= htmlspecialchars($post['title']) ?>
                            <?php if($post['comment_count'] > 0): ?>
                                <span style="color:#ff4081; font-size:0.8em;">[<?= $post['comment_count'] ?>]</span>
                            <?php endif; ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($post['nickname']) ?></td>
                    <td><?= substr($post['created_at'], 0, 10) ?></td>
                    <td><?= $post['view_count'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>