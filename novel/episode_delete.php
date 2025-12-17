<?php
// 파일 위치: /novel/delete.php
require_once '../config/db_conn.php';

// 1. 로그인 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

if (!isset($_GET['episode_id'])) {
    echo "<script>alert('잘못된 접근입니다.'); location.href='index.php';</script>";
    exit;
}

$episode_id = $_GET['episode_id'];
$user_id = $_SESSION['user_id'];

try {
    // 2. 권한 확인 (이 회차가 속한 소설의 작가가 나인지 확인)
    // episodes 테이블과 novels 테이블을 조인해서 확인합니다.
    $sql = "SELECT e.novel_id, n.author_id 
            FROM episodes e 
            JOIN novels n ON e.novel_id = n.novel_id 
            WHERE e.episode_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$episode_id]);
    $data = $stmt->fetch();

    if (!$data) {
        echo "<script>alert('존재하지 않는 회차입니다.'); history.back();</script>";
        exit;
    }

    if ($data['author_id'] != $user_id) {
        echo "<script>alert('본인의 회차만 삭제할 수 있습니다.'); history.back();</script>";
        exit;
    }

    $novel_id = $data['novel_id']; // 삭제 후 돌아갈 소설 ID

    // 3. 삭제 실행
    // (만약 댓글이나 좋아요 기능이 있다면 외래키 설정에 따라 그 데이터들도 같이 삭제되어야 함)
    // 여기서는 회차 데이터만 삭제합니다.
    $conn->prepare("DELETE FROM episodes WHERE episode_id = ?")->execute([$episode_id]);

    // 4. 완료 후 소설 상세 페이지로 이동
    echo "<script>alert('회차가 삭제되었습니다.'); location.href='view.php?novel_id=$novel_id';</script>";

} catch(PDOException $e) {
    echo "삭제 실패: " . $e->getMessage();
}
?>