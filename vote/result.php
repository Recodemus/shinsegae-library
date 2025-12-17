<?php
// 파일 위치: /vote/result.php
require_once '../config/db_conn.php';

$poll_id = $_GET['poll_id'];

// 투표 정보
$stmt = $conn->prepare("SELECT * FROM polls WHERE poll_id = ?");
$stmt->execute([$poll_id]);
$poll = $stmt->fetch();

// 후보별 득표수 가져오기 (많은 순 정렬)
$stmt = $conn->prepare("SELECT * FROM poll_options WHERE poll_id = ? ORDER BY vote_count DESC");
$stmt->execute([$poll_id]);
$options = $stmt->fetchAll();

// 총 투표수 계산
$total_votes = 0;
foreach ($options as $opt) {
    $total_votes += $opt['vote_count'];
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>투표 결과</title>
    <style>
        .result-row { margin-bottom: 15px; }
        .bar-container { background: #eee; height: 20px; border-radius: 10px; overflow: hidden; margin-top: 5px; }
        .bar-fill { height: 100%; background: #4caf50; text-align: right; color: white; font-size: 12px; line-height: 20px; padding-right: 5px; transition: width 1s ease-in-out; }
        .rank-1 .bar-fill { background: #ff9800; } /* 1등은 주황색 */
    </style>
</head>
<body>
    <h2>📊 결과: <?= htmlspecialchars($poll['title']) ?></h2>
    <p>총 <strong><?= number_format($total_votes) ?></strong>명이 참여했습니다.</p>
    <a href="index.php">목록으로</a>

    <div style="margin-top: 30px; max-width: 600px;">
        <?php foreach($options as $index => $opt): 
            // 퍼센트 계산 (0으로 나누기 방지)
            $percent = ($total_votes > 0) ? round(($opt['vote_count'] / $total_votes) * 100, 1) : 0;
            $rank_class = ($index == 0) ? 'rank-1' : ''; // 1등 강조
        ?>
            <div class="result-row <?= $rank_class ?>">
                <div style="display:flex; justify-content:space-between;">
                    <strong><?= $index + 1 ?>위. <?= htmlspecialchars($opt['option_name']) ?></strong>
                    <span><?= $opt['vote_count'] ?>표 (<?= $percent ?>%)</span>
                </div>
                <div class="bar-container">
                    <div class="bar-fill" style="width: <?= $percent ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>