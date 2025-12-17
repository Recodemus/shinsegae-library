<?php
// 파일 위치: /novel/episode_write.php
require_once '../config/db_conn.php';

// 1. 필수 데이터 확인 (로그인 여부, novel_id 존재 여부)
if (!isset($_SESSION['user_id']) || !isset($_GET['novel_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

$novel_id = $_GET['novel_id'];
$user_id = $_SESSION['user_id'];

// 2. 권한 확인 (내 작품인지?)
$stmt = $conn->prepare("SELECT title FROM novels WHERE novel_id = ? AND author_id = ?");
$stmt->execute([$novel_id, $user_id]);
$novel = $stmt->fetch();

if (!$novel) {
    echo "<script>alert('수정 권한이 없거나 존재하지 않는 작품입니다.'); location.href='index.php';</script>";
    exit;
}

// 3. 다음 회차 번호 자동 계산 (가장 높은 회차 번호 + 1)
$stmt = $conn->prepare("SELECT MAX(episode_number) as max_ep FROM episodes WHERE novel_id = ?");
$stmt->execute([$novel_id]);
$row = $stmt->fetch();
$next_ep_num = ($row['max_ep']) ? $row['max_ep'] + 1 : 1;

// 4. 저장 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $price = $_POST['price'];

    try {
        $sql = "INSERT INTO episodes (novel_id, episode_number, title, content, price) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$novel_id, $next_ep_num, $title, $content, $price]);
        
        // 작성 후 상세 페이지로 이동
        echo "<script>location.href='view.php?novel_id=$novel_id';</script>";
        exit;
    } catch(PDOException $e) {
        echo "저장 실패: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>회차 작성 - <?= htmlspecialchars($novel['title']) ?></title>
    <style>
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin-bottom: 15px; box-sizing: border-box; }
        textarea { height: 400px; font-size: 16px; line-height: 1.6; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2><?= htmlspecialchars($novel['title']) ?> - <?= $next_ep_num ?>화 작성</h2>
        
        <form method="POST">
            <label>회차 제목</label>
            <input type="text" name="title" required placeholder="예: 첫 번째 만남">
            
            <label>본문 내용</label>
            <textarea name="content" required placeholder="내용을 입력하세요..."></textarea>
            
            <label>가격 (0이면 무료)</label>
            <input type="number" name="price" value="0" min="0">
            
            <button type="submit">등록하기</button>
            <a href="view.php?novel_id=<?= $novel_id ?>">취소</a>
        </form>
    </div>
</body>
</html>