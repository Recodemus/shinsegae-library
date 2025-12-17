<?php
// 파일 위치: /vote/view.php
require_once '../config/db_conn.php';

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인 후 참여 가능합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

$poll_id = $_GET['poll_id'];
$user_id = $_SESSION['user_id'];

// 1. 이미 투표했는지 확인
$stmt = $conn->prepare("SELECT history_id FROM poll_history WHERE poll_id = ? AND user_id = ?");
$stmt->execute([$poll_id, $user_id]);
if ($stmt->fetch()) {
    // 이미 투표했으면 결과 페이지로 이동
    echo "<script>location.href='result.php?poll_id=$poll_id';</script>";
    exit;
}

// 2. 투표 정보 및 후보 가져오기
$stmt = $conn->prepare("SELECT * FROM polls WHERE poll_id = ?");
$stmt->execute([$poll_id]);
$poll = $stmt->fetch();

// 마감 체크
if (new DateTime() > new DateTime($poll['end_date'])) {
    echo "<script>alert('마감된 투표입니다.'); location.href='result.php?poll_id=$poll_id';</script>";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM poll_options WHERE poll_id = ?");
$stmt->execute([$poll_id]);
$options = $stmt->fetchAll();

// 3. 투표 처리 로직
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $option_id = $_POST['option_id'];

    try {
        $conn->beginTransaction();

        // 득표수 증가
        $conn->prepare("UPDATE poll_options SET vote_count = vote_count + 1 WHERE option_id = ?")->execute([$option_id]);

        // 투표 기록 남기기 (중복 방지용)
        $conn->prepare("INSERT INTO poll_history (poll_id, user_id, option_id) VALUES (?, ?, ?)")->execute([$poll_id, $user_id, $option_id]);

        $conn->commit();
        echo "<script>alert('투표해주셔서 감사합니다!'); location.href='result.php?poll_id=$poll_id';</script>";
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo "오류: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>투표하기</title>
    <style>
        .option-label { display: block; padding: 15px; border: 1px solid #ddd; margin-bottom: 10px; cursor: pointer; border-radius: 5px; }
        .option-label:hover { background: #f9f9f9; }
        input[type="radio"] { margin-right: 10px; }
    </style>
</head>
<body>
    <h2>Q. <?= htmlspecialchars($poll['title']) ?></h2>
    <p>가장 마음에 드는 항목을 선택해주세요.</p>

    <form method="POST">
        <?php foreach($options as $opt): ?>
            <label class="option-label">
                <input type="radio" name="option_id" value="<?= $opt['option_id'] ?>" required>
                <?= htmlspecialchars($opt['option_name']) ?>
            </label>
        <?php endforeach; ?>
        
        <div style="margin-top: 20px;">
            <button type="submit" style="padding: 10px 30px; background: #007bff; color: white; border: none; font-size: 1.1em; cursor: pointer;">투표하기</button>
            <a href="index.php">취소</a>
        </div>
    </form>
</body>
</html>