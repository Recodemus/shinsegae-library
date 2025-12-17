<?php
// 파일 위치: /novel/viewer.php
require_once '../config/db_conn.php';

if (!isset($_GET['episode_id'])) {
    echo "<script>alert('회차 정보가 없습니다.'); location.href='index.php';</script>";
    exit;
}

$ep_id = $_GET['episode_id'];

// 1. 조회수 증가 (새로고침 시 계속 올라가는 단순 방식. 쿠키로 방지 가능하지만 지금은 생략)
$conn->prepare("UPDATE episodes SET view_count = view_count + 1 WHERE episode_id = ?")->execute([$ep_id]);
// 소설 전체 조회수도 증가
$conn->prepare("UPDATE novels n JOIN episodes e ON n.novel_id = e.novel_id SET n.total_views = n.total_views + 1 WHERE e.episode_id = ?")->execute([$ep_id]);

// 2. 회차 내용 가져오기
$sql = "SELECT e.*, n.title as novel_title, n.novel_id 
        FROM episodes e 
        JOIN novels n ON e.novel_id = n.novel_id 
        WHERE e.episode_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$ep_id]);
$episode = $stmt->fetch();

if (!$episode) {
    echo "삭제된 회차입니다.";
    exit;
}

// 3. 이전화, 다음화 ID 찾기 (episode_number 기준)
$novel_id = $episode['novel_id'];
$current_no = $episode['episode_number'];

// 이전화 찾기
$stmt = $conn->prepare("SELECT episode_id FROM episodes WHERE novel_id = ? AND episode_number < ? ORDER BY episode_number DESC LIMIT 1");
$stmt->execute([$novel_id, $current_no]);
$prev_ep = $stmt->fetch();

// 다음화 찾기
$stmt = $conn->prepare("SELECT episode_id FROM episodes WHERE novel_id = ? AND episode_number > ? ORDER BY episode_number ASC LIMIT 1");
$stmt->execute([$novel_id, $current_no]);
$next_ep = $stmt->fetch();

// [추가] 4. 좋아요 상태 및 개수 확인
$like_count = 0;
$is_liked = false;
if (isset($ep_id)) {
    // 전체 좋아요 수
    $stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE target_type='episode' AND target_id=?");
    $stmt->execute([$ep_id]);
    $like_count = $stmt->fetchColumn();

    // 내가 눌렀는지 확인
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT like_id FROM likes WHERE user_id=? AND target_type='episode' AND target_id=?");
        $stmt->execute([$_SESSION['user_id'], $ep_id]);
        if ($stmt->fetch()) $is_liked = true;
    }
}

// [추가] 5. 댓글 목록 가져오기 (최신순)
$stmt = $conn->prepare("
    SELECT c.*, u.nickname 
    FROM comments c 
    JOIN users u ON c.user_id = u.user_id 
    WHERE c.target_type='episode' AND c.target_id=? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$ep_id]);
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($episode['title']) ?></title>
    <style>
        body { background-color: #f4f4f4; margin: 0; }
        .viewer-container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; min-height: 100vh; }
        .ep-header { border-bottom: 1px solid #ddd; padding-bottom: 20px; margin-bottom: 30px; }
        .ep-content { font-size: 18px; line-height: 1.8; color: #333; white-space: pre-wrap; }
        .nav-buttons { display: flex; justify-content: space-between; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; }
        .nav-btn { text-decoration: none; padding: 10px 20px; background: #333; color: white; border-radius: 5px; }
        .nav-btn.disabled { background: #ccc; pointer-events: none; }
    </style>
</head>
<body>
    <div class="viewer-container">
        <div class="ep-header">
            <small><?= htmlspecialchars($episode['novel_title']) ?></small>
            <h2><?= htmlspecialchars($episode['episode_number']) ?>화. <?= htmlspecialchars($episode['title']) ?></h2>
            <span style="font-size:0.9em; color:#888;">조회수 <?= number_format($episode['view_count']) ?> | <?= substr($episode['created_at'], 0, 16) ?></span>
        </div>

        <div class="ep-content">
            <?= $episode['content'] // textarea 엔터 그대로 출력 ?>
        </div>

        <div class="nav-buttons">
            <?php if($prev_ep): ?>
                <a href="viewer.php?episode_id=<?= $prev_ep['episode_id'] ?>" class="nav-btn">⬅ 이전화</a>
            <?php else: ?>
                <span class="nav-btn disabled">첫 화입니다</span>
            <?php endif; ?>

            <a href="view.php?novel_id=<?= $novel_id ?>" class="nav-btn" style="background:#007bff;">목록</a>

            <?php if($next_ep): ?>
                <a href="viewer.php?episode_id=<?= $next_ep['episode_id'] ?>" class="nav-btn">다음화 ➡</a>
            <?php else: ?>
                <span class="nav-btn disabled">마지막 화입니다</span>
            <?php endif; ?>
        </div>
        
        <hr>
        <div style="text-align: center; margin: 40px 0;">
            <button id="btn-like" onclick="toggleLike()" style="
                padding: 10px 30px; 
                border-radius: 20px; 
                border: 2px solid #ff4081; 
                background: <?= $is_liked ? '#ff4081' : 'white' ?>; 
                color: <?= $is_liked ? 'white' : '#ff4081' ?>; 
                font-size: 1.2em; 
                cursor: pointer;
                transition: 0.3s;
            ">
                ♥ 좋아요 <span id="like-count"><?= $like_count ?></span>
            </button>
        </div>

        <hr>

        <div class="comments-section">
            <h3>댓글 (<?= count($comments) ?>)</h3>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div style="display:flex; gap:10px; margin-bottom:30px;">
                    <textarea id="comment-content" style="flex:1; height:60px; padding:10px;" placeholder="작품에 대한 감상을 남겨주세요."></textarea>
                    <button onclick="submitComment()" style="width:80px; background:#333; color:white; border:none; cursor:pointer;">등록</button>
                </div>
            <?php else: ?>
                <p style="text-align:center; background:#eee; padding:20px;">댓글을 작성하려면 <a href="../auth/login.php">로그인</a>해주세요.</p>
            <?php endif; ?>

            <div id="comment-list">
                <?php foreach($comments as $cmt): ?>
                    <div style="border-bottom:1px solid #eee; padding: 15px 0;">
                        <div style="font-weight:bold; margin-bottom:5px;">
                            <?= htmlspecialchars($cmt['nickname']) ?>
                            <span style="font-weight:normal; font-size:0.8em; color:#999; margin-left:10px;">
                                <?= $cmt['created_at'] ?>
                            </span>
                        </div>
                        <div style="white-space: pre-wrap; color:#555;"><?= htmlspecialchars($cmt['content']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div> <script>
        const episodeId = <?= $ep_id ?>;

        // 좋아요 토글 함수
        function toggleLike() {
            fetch('ajax_interaction.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'toggle_like', target_id: episodeId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const btn = document.getElementById('btn-like');
                    const countSpan = document.getElementById('like-count');
                    
                    // 버튼 스타일과 숫자 업데이트
                    countSpan.innerText = data.count;
                    if (data.is_liked) {
                        btn.style.background = '#ff4081';
                        btn.style.color = 'white';
                    } else {
                        btn.style.background = 'white';
                        btn.style.color = '#ff4081';
                    }
                } else {
                    alert(data.message);
                }
            });
        }

        // 댓글 등록 함수
        function submitComment() {
            const content = document.getElementById('comment-content').value;
            if (!content.trim()) { alert('내용을 입력해주세요.'); return; }

            fetch('ajax_interaction.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'add_comment', target_id: episodeId, content: content })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // 댓글 등록 후 목록 갱신을 위해 새로고침
                } else {
                    alert(data.message);
                }
            });
        }
    </script>
</body>
</html>

