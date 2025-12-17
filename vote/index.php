<?php
// 파일 위치: /vote/index.php
require_once '../config/db_conn.php';

// 진행 중인 투표와 종료된 투표 가져오기
$stmt = $conn->prepare("SELECT *, (CASE WHEN end_date < NOW() THEN '종료' ELSE '진행중' END) as status_text FROM polls ORDER BY created_at DESC");
$stmt->execute();
$polls = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>인기투표 목록</title>
    <style>
        .poll-item { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 8px; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 0.8em; color: white; }
        .bg-green { background-color: #28a745; }
        .bg-gray { background-color: #6c757d; }
    </style>
</head>
<body>
    <h1>🗳 인기투표</h1>
    <a href="../index.php">🏠 메인으로</a> | 
    <a href="create.php">➕ 투표 만들기</a>

    <div style="margin-top: 20px;">
        <?php foreach($polls as $poll): ?>
            <div class="poll-item">
                <span class="badge <?= $poll['status_text'] == '진행중' ? 'bg-green' : 'bg-gray' ?>">
                    <?= $poll['status_text'] ?>
                </span>
                <h3>
                    <a href="view.php?poll_id=<?= $poll['poll_id'] ?>" style="text-decoration:none; color:#333;">
                        <?= htmlspecialchars($poll['title']) ?>
                    </a>
                </h3>
                <p style="font-size:0.9em; color:#666;">
                    기간: <?= substr($poll['start_date'], 0, 10) ?> ~ <?= substr($poll['end_date'], 0, 10) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>