<?php
// 파일 위치: /novel/ajax_interaction.php
require_once '../config/db_conn.php';
header('Content-Type: application/json'); // JSON 형식으로 응답한다고 선언

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '로그인이 필요합니다.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true); // JS에서 보낸 데이터 받기

$action = $data['action'] ?? '';
$target_id = $data['target_id'] ?? 0;
$target_type = $data['target_type'] ?? 'episode'; // JS에서 보낸 타입을 쓰거나, 없으면 기본값 episode

try {
    // === [기능 1] 좋아요 토글 (누르면 켜지고, 다시 누르면 꺼짐) ===
    if ($action === 'toggle_like') {
        // 이미 좋아요를 눌렀는지 확인
        $stmt = $conn->prepare("SELECT like_id FROM likes WHERE user_id=? AND target_type=? AND target_id=?");
        $stmt->execute([$user_id, $target_type, $target_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            // 이미 있으면 삭제 (좋아요 취소)
            $conn->prepare("DELETE FROM likes WHERE like_id=?")->execute([$existing['like_id']]);
            $is_liked = false;
        } else {
            // 없으면 추가 (좋아요)
            $conn->prepare("INSERT INTO likes (user_id, target_type, target_id, reaction_type) VALUES (?, ?, ?, 'like')")->execute([$user_id, $target_type, $target_id]);
            $is_liked = true;
        }

        // 현재 총 좋아요 수 계산
        $stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE target_type=? AND target_id=?");
        $stmt->execute([$target_type, $target_id]);
        $count = $stmt->fetchColumn();

        echo json_encode(['success' => true, 'is_liked' => $is_liked, 'count' => $count]);
    } 
    
    // === [기능 2] 댓글 작성 ===
    elseif ($action === 'add_comment') {
        $content = trim($data['content']);
        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => '내용을 입력해주세요.']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO comments (user_id, target_type, target_id, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $target_type, $target_id, $content]);
        
        echo json_encode(['success' => true]);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB 오류: ' . $e->getMessage()]);
}
?>