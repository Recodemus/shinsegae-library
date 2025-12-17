<?php
// 파일 위치: /novel/delete.php
require_once '../config/db_conn.php';

// 1. 로그인 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

// 2. 삭제할 소설 ID 확인
if (!isset($_GET['novel_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

$novel_id = $_GET['novel_id'];
$user_id = $_SESSION['user_id'];

try {
    // 3. 권한 확인 (내 작품인지 확인)
    $stmt = $conn->prepare("SELECT author_id FROM novels WHERE novel_id = ?");
    $stmt->execute([$novel_id]);
    $novel = $stmt->fetch();

    if (!$novel) {
        echo "<script>alert('존재하지 않는 작품입니다.'); location.href='index.php';</script>";
        exit;
    }

    if ($novel['author_id'] != $user_id) {
        echo "<script>alert('본인의 작품만 삭제할 수 있습니다.'); location.href='view.php?novel_id=$novel_id';</script>";
        exit;
    }

    // 4. 삭제 실행
    $conn->beginTransaction(); // 트랜잭션 시작 (안전한 삭제를 위해)

    // (1) 소설에 포함된 에피소드(회차) 먼저 삭제
    $conn->prepare("DELETE FROM episodes WHERE novel_id = ?")->execute([$novel_id]);
    
    // (2) 소설 본체 삭제
    $conn->prepare("DELETE FROM novels WHERE novel_id = ?")->execute([$novel_id]);

    $conn->commit(); // 완료

    echo "<script>alert('작품이 삭제되었습니다.'); location.href='index.php';</script>";

} catch(PDOException $e) {
    $conn->rollBack(); // 에러나면 취소
    echo "삭제 실패: " . $e->getMessage();
}
?>