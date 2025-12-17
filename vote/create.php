<?php
// 파일 위치: /vote/create.php
require_once '../config/db_conn.php';

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $options = explode(',', $_POST['options']); // 콤마로 후보 구분
    $start_date = date('Y-m-d H:i:s');
    $end_date = $_POST['end_date'] . ' 23:59:59';

    try {
        $conn->beginTransaction();

        // 1. 투표 주제 등록
        $stmt = $conn->prepare("INSERT INTO polls (title, start_date, end_date) VALUES (?, ?, ?)");
        $stmt->execute([$title, $start_date, $end_date]);
        $poll_id = $conn->lastInsertId();

        // 2. 후보 등록
        $stmt_opt = $conn->prepare("INSERT INTO poll_options (poll_id, option_name) VALUES (?, ?)");
        foreach ($options as $opt_name) {
            $opt_name = trim($opt_name);
            if (!empty($opt_name)) {
                $stmt_opt->execute([$poll_id, $opt_name]);
            }
        }

        $conn->commit();
        echo "<script>alert('투표가 생성되었습니다.'); location.href='index.php';</script>";
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo "오류 발생: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>투표 생성</title>
</head>
<body>
    <h2>새로운 인기투표 만들기</h2>
    <form method="POST">
        <p>
            <label>투표 주제:</label><br>
            <input type="text" name="title" required placeholder="예: 가장 좋아하는 장르는?" style="width:300px;">
        </p>
        <p>
            <label>후보 항목 (콤마 , 로 구분):</label><br>
            <input type="text" name="options" required placeholder="예: 판타지,무협,로맨스,현대물" style="width:300px;">
        </p>
        <p>
            <label>종료일:</label><br>
            <input type="date" name="end_date" required>
        </p>
        <button type="submit">투표 개설</button>
        <a href="index.php">목록으로</a>
    </form>
</body>
</html>