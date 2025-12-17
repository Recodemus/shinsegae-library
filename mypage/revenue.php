<?php
// 파일 위치: /mypage/revenue.php
require_once '../config/db_conn.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href='../auth/login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

// 1. 나의 작품 목록 가져오기
$stmt = $conn->prepare("SELECT * FROM novels WHERE author_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_novels = $stmt->fetchAll();

// 2. 포인트 거래 내역(수익 내역) 가져오기
$stmt = $conn->prepare("SELECT * FROM point_transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>나의 작품 및 수익 - 신세계서재</title>
    <style>
        body { max-width: 800px; margin: 0 auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .plus { color: blue; font-weight: bold; }
        .minus { color: red; font-weight: bold; }
        .btn-small { padding: 4px 8px; background: #333; color: white; text-decoration: none; font-size: 0.8em; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>나의 작품 / 수익</h1>
    <a href="index.php">⬅ 마이페이지로</a>

    <h3 style="margin-top:30px;">📚 연재 중인 작품</h3>
    <table>
        <thead>
            <tr>
                <th width="60">이미지</th>
                <th>제목</th>
                <th>총 조회수</th>
                <th>관리</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($my_novels as $novel): ?>
                <tr>
                    <td>
                        <?php if($novel['thumbnail']): ?>
                            <img src="/shinsegae-library<?= htmlspecialchars($novel['thumbnail']) ?>" width="40" height="40" style="object-fit:cover;">
                        <?php else: ?>
                            <span style="font-size:0.7em; color:#999;">No Img</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="../novel/view.php?novel_id=<?= $novel['novel_id'] ?>" style="color:#333; font-weight:bold;">
                            <?= htmlspecialchars($novel['title']) ?>
                        </a>
                    </td>
                    <td><?= number_format($novel['total_views']) ?></td>
                    <td>
                        <a href="../novel/view.php?novel_id=<?= $novel['novel_id'] ?>" class="btn-small">회차 쓰기</a>
                        </td>
                </tr>
            <?php endforeach; ?>
            
            <?php if(count($my_novels) == 0): ?>
                <tr><td colspan="4" style="text-align:center;">등록된 작품이 없습니다. <a href="../novel/create.php">첫 작품을 등록해보세요!</a></td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>💰 포인트 입출금 / 수익 내역</h3>
    <table>
        <thead>
            <tr>
                <th>날짜</th>
                <th>내용</th>
                <th>변동액</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($transactions as $tr): ?>
                <tr>
                    <td><?= substr($tr['created_at'], 0, 16) ?></td>
                    <td><?= htmlspecialchars($tr['description']) ?></td>
                    <td class="<?= $tr['amount'] > 0 ? 'plus' : 'minus' ?>">
                        <?= $tr['amount'] > 0 ? '+' : '' ?><?= number_format($tr['amount']) ?> P
                    </td>
                </tr>
            <?php endforeach; ?>
            
            <?php if(count($transactions) == 0): ?>
                <tr><td colspan="3" style="text-align:center;">거래 내역이 없습니다.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>