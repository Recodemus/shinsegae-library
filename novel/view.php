<?php
// 파일 위치: /novel/view.php
require_once '../config/db_conn.php';

// URL 파라미터로 novel_id가 없으면 목록으로 튕겨냄
if (!isset($_GET['novel_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

$novel_id = $_GET['novel_id'];

// 1. 소설 정보 + 작가 닉네임 가져오기
$sql = "SELECT n.*, u.nickname 
        FROM novels n 
        JOIN users u ON n.author_id = u.user_id 
        WHERE n.novel_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$novel_id]);
$novel = $stmt->fetch();

if (!$novel) {
    echo "<script>alert('존재하지 않는 작품입니다.'); location.href='index.php';</script>";
    exit;
}

// 2. 이 소설의 회차 목록 가져오기 (최신화가 위에 오도록 내림차순 정렬)
$sql_ep = "SELECT * FROM episodes WHERE novel_id = ? ORDER BY episode_number DESC";
$stmt_ep = $conn->prepare($sql_ep);
$stmt_ep->execute([$novel_id]);
$episodes = $stmt_ep->fetchAll();

// 3. 현재 접속자가 이 소설의 작가인지 확인 (수정/쓰기 권한)
$is_author = false;
if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $novel['author_id']) {
    $is_author = true;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($novel['title']) ?> - 신세계서재</title>
    <style>
        .novel-header { display: flex; gap: 20px; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .novel-thumb { width: 200px; height: 280px; object-fit: cover; border: 1px solid #ddd; }
        .novel-info { flex: 1; }
        .genre-badge { background: #eee; padding: 2px 8px; border-radius: 4px; font-size: 0.8em; }
        .episode-list { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .episode-list th, .episode-list td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        .episode-list tr:hover { background-color: #f9f9f9; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9em; }
        .btn-write { background-color: #28a745; color: white; }
    
        /* [추가된 스타일] 빨간색 삭제 버튼 */
        .btn-delete { background-color: #dc3545; color: white; margin-left: 10px; }
        .btn-delete:hover { background-color: #c82333; }
    </style>

</head>
<body>
    <a href="index.php">⬅ 작품 목록으로</a>

    <div class="novel-header">
        <?php if($novel['thumbnail']): ?>
            <img src="/shinsegae-library<?= htmlspecialchars($novel['thumbnail']) ?>" class="novel-thumb">
        <?php else: ?>
            <div class="novel-thumb" style="display:flex;align-items:center;justify-content:center;background:#eee;">이미지 없음</div>
        <?php endif; ?>

    <div class="novel-info">
        <span class="genre-badge"><?= htmlspecialchars($novel['genre']) ?></span>
        <h1><?= htmlspecialchars($novel['title']) ?></h1>
        <p><strong>작가:</strong> <?= htmlspecialchars($novel['nickname']) ?></p>
        <p><strong>조회수:</strong> <?= number_format($novel['total_views']) ?></p>
        <p><?= nl2br(htmlspecialchars($novel['description'])) ?></p>
    
        <?php if ($is_author): ?>
            <div style="margin-top: 20px;">
                <a href="episode_write.php?novel_id=<?= $novel_id ?>" class="btn btn-write">✍ 새 회차 쓰기</a>
            
                <a href="delete.php?novel_id=<?= $novel_id ?>" 
                class="btn btn-delete"
                onclick="return confirm('정말 삭제하시겠습니까?\n삭제된 작품과 모든 회차는 복구할 수 없습니다.');">
                🗑 작품 삭제
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <h3>회차 목록 (총 <?= count($episodes) ?>화)</h3>
    <table class="episode-list">
        <thead>
            <tr>
                <th width="10%">회차</th>
                <th>제목</th>
                <th width="15%">조회수</th>
                <th width="20%">등록일</th>
                <?php if($is_author): ?><th width="10%">관리</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($episodes as $ep): ?>
                <tr>
                    <td><?= $ep['episode_number'] ?>화</td>
                    <td>
                        <a href="viewer.php?episode_id=<?= $ep['episode_id'] ?>">
                            <?= htmlspecialchars($ep['title']) ?>
                        </a>
                        <?php if($ep['price'] > 0): ?>
                            <span style="color:red; font-size:0.8em;">(유료)</span>
                        <?php endif; ?>
                    </td>
                    <td><?= number_format($ep['view_count']) ?></td>
                    <td><?= substr($ep['created_at'], 0, 10) ?></td>
                    
                    <?php if($is_author): ?>
                        <td style="text-align: center;">
                            <a href="episode_delete.php?episode_id=<?= $ep['episode_id'] ?>" 
                               onclick="return confirm('정말 이 회차를 삭제하시겠습니까?');"
                               style="color: red; font-size: 0.9em; text-decoration: underline;">
                               삭제
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>

            <?php if(count($episodes) == 0): ?>
                <tr>
                    <td colspan="<?= $is_author ? 5 : 4 ?>" style="text-align:center;">
                        아직 등록된 회차가 없습니다.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>