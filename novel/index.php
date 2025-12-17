<?php
// 파일 위치: /novel/index.php
require_once '../config/db_conn.php';

// 소설 목록과 작가 이름(닉네임)을 함께 가져오기 위해 JOIN 사용
$sql = "SELECT n.*, u.nickname 
        FROM novels n 
        JOIN users u ON n.author_id = u.user_id 
        ORDER BY n.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$novels = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>연재 작품 목록</title>
    <style>
        .novel-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .novel-card {
            border: 1px solid #ddd;
            width: 200px;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }
        .novel-thumb {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background-color: #eee;
            margin-bottom: 10px;
        }
        .novel-title { font-weight: bold; font-size: 1.1em; margin: 5px 0; }
        .novel-author { color: #666; font-size: 0.9em; }
        .btn-create { 
            display: inline-block; padding: 10px 20px; 
            background: #007bff; color: white; 
            text-decoration: none; border-radius: 5px; margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>연재 작품 목록</h1>
    
    <div style="margin-bottom: 20px;">
        <a href="../index.php">🏠 메인으로</a> | 
        <a href="create.php" class="btn-create">✍️ 새 작품 등록</a>
    </div>

    <div class="novel-container">
        <?php foreach($novels as $novel): ?>
            <div class="novel-card">
                <?php if($novel['thumbnail']): ?>
                    <img src="/shinsegae-library<?= htmlspecialchars($novel['thumbnail']) ?>" class="novel-thumb">
                <?php else: ?>
                    <div class="novel-thumb" style="display:flex;align-items:center;justify-content:center;">이미지 없음</div>
                <?php endif; ?>
                
                <div class="novel-title">
                    <a href="view.php?novel_id=<?= $novel['novel_id'] ?>">
                        <?= htmlspecialchars($novel['title']) ?>
                    </a>
                </div>
                
                <div class="novel-author">작가: <?= htmlspecialchars($novel['nickname']) ?></div>
                <div style="font-size:0.8em; color:#888;">장르: <?= htmlspecialchars($novel['genre']) ?></div>
            </div>
        <?php endforeach; ?>
        
        <?php if(count($novels) == 0): ?>
            <p>아직 등록된 작품이 없습니다. 첫 번째 작가가 되어보세요!</p>
        <?php endif; ?>
    </div>
</body>
</html>