<?php
// 파일 위치: /mypage/index.php
require_once '../config/db_conn.php';

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. 최신 회원 정보(포인트 등) 가져오기
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 2. 내가 쓴 글(커뮤니티) 최근 5개
$stmt = $conn->prepare("SELECT * FROM community_posts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$my_posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>마이페이지 - 신세계서재</title>
    <style>
        body { max-width: 800px; margin: 0 auto; padding: 20px; }
        .profile-card { border: 1px solid #ddd; padding: 20px; border-radius: 10px; background: #f9f9f9; display: flex; align-items: center; justify-content: space-between; }
        .stat-box { text-align: center; }
        .stat-number { font-size: 1.5em; font-weight: bold; color: #007bff; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 30px; }
        .menu-item { padding: 20px; border: 1px solid #ddd; text-align: center; text-decoration: none; color: #333; border-radius: 8px; transition: 0.2s; }
        .menu-item:hover { background: #eee; }
        .list-group { margin-top: 30px; }
        .list-item { border-bottom: 1px solid #eee; padding: 10px 0; }
    </style>
</head>
<body>
    <h1>마이페이지</h1>
    <a href="../index.php">🏠 메인으로</a>

    <div class="profile-card" style="margin-top:20px;">
        <div>
            <h2 style="margin:0;"><?= htmlspecialchars($user['nickname']) ?>님</h2>
            <p style="color:#666; margin:5px 0;"><?= $user['email'] ?></p>
            <span style="background:#333; color:white; padding:2px 6px; border-radius:4px; font-size:0.8em;">
                <?= $user['role'] == 'admin' ? '관리자' : '일반회원/작가' ?>
            </span>
        </div>
        <div class="stat-box">
            <div>보유 포인트</div>
            <div class="stat-number"><?= number_format($user['points']) ?> P</div>
        </div>
    </div>

    <div class="menu-grid">
        <a href="revenue.php" class="menu-item" style="background:#e3f2fd; border-color:#90caf9;">
            📖 <strong>나의 작품 / 수익 관리</strong><br>
            <span style="font-size:0.8em; color:#555;">연재 중인 소설과 정산 내역 확인</span>
        </a>
        <a href="../novel/create.php" class="menu-item">
            ✍ <strong>새 작품 등록</strong>
        </a>
        <a href="#" class="menu-item" onclick="alert('준비 중인 기능입니다.'); return false;">
            💰 <strong>포인트 충전</strong>
        </a>
        <a href="../auth/logout.php" class="menu-item" style="color:red;">
            로그아웃
        </a>
    </div>

    <div class="list-group">
        <h3>📝 내가 쓴 커뮤니티 글</h3>
        <?php foreach($my_posts as $post): ?>
            <div class="list-item">
                <a href="../community/view.php?post_id=<?= $post['post_id'] ?>" style="text-decoration:none; color:#333;">
                    <?= htmlspecialchars($post['title']) ?>
                </a>
                <span style="float:right; font-size:0.8em; color:#999;"><?= substr($post['created_at'], 0, 10) ?></span>
            </div>
        <?php endforeach; ?>
        <?php if(count($my_posts) == 0) echo "<p style='color:#999;'>작성한 글이 없습니다.</p>"; ?>
    </div>
</body>
</html>