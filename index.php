<?php
// 파일 위치: /index.php (최상위 폴더)
require_once 'config/db_conn.php';

// --- 데이터 가져오기 로직 ---

// 1. 최신 소설 (4개)
$stmt = $conn->prepare("
    SELECT n.*, u.nickname 
    FROM novels n 
    JOIN users u ON n.author_id = u.user_id 
    ORDER BY n.created_at DESC 
    LIMIT 4
");
$stmt->execute();
$recent_novels = $stmt->fetchAll();

// 2. 인기 랭킹 (조회수 기준 TOP 5)
$stmt = $conn->prepare("
    SELECT novel_id, title, total_views 
    FROM novels 
    ORDER BY total_views DESC 
    LIMIT 5
");
$stmt->execute();
$ranking_novels = $stmt->fetchAll();

// 3. 커뮤니티 최신글 (5개)
$stmt = $conn->prepare("
    SELECT post_id, title, created_at, board_type 
    FROM community_posts 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute();
$recent_posts = $stmt->fetchAll();

// 4. 진행 중인 투표 (마감일이 지나지 않은 1개)
$stmt = $conn->prepare("
    SELECT poll_id, title, end_date 
    FROM polls 
    WHERE end_date >= NOW() 
    ORDER BY created_at DESC 
    LIMIT 1
");
$stmt->execute();
$active_poll = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>신세계서재 - 나만의 이야기 세상</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3f51b5;
            --secondary-color: #ff4081;
            --bg-color: #f8f9fa;
            --text-color: #333;
            --white: #ffffff;
        }
        body {
            font-family: 'Noto Sans KR', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            color: var(--text-color);
        }
        a { text-decoration: none; color: inherit; }

        /* 상단 네비게이션 */
        .navbar {
            background: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { font-size: 1.5em; font-weight: bold; color: var(--primary-color); }
        .menu-links a { margin-left: 20px; font-weight: 500; }
        .menu-links a:hover { color: var(--primary-color); }
        .user-menu span { margin-right: 15px; font-weight: bold; }
        .btn { padding: 8px 15px; border-radius: 5px; font-size: 0.9em; transition: 0.3s; }
        .btn-primary { background: var(--primary-color); color: white; }
        .btn-outline { border: 1px solid #ddd; }

        /* 메인 배너 */
        .hero {
            /* 경로 앞에 슬래시(/)를 붙여서 프로젝트 폴더명부터 적어줍니다 */
            background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('/shinsegae-library/banner.png');
    
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;

            color: white;
            padding: 100px 0;
            margin-bottom: 40px;

            text-align: left; 
        }
        .hero h2 { margin: 0 0 10px 0; font-size: 2em; }
        
        /* 섹션 공통 */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .section-title { font-size: 1.4em; font-weight: bold; color: var(--primary-color); }
        .more-link { font-size: 0.9em; color: #888; }

        /* 그리드 레이아웃 */
        .grid-container {
            display: grid;
            grid-template-columns: 2fr 1fr; /* 2:1 비율 */
            gap: 30px;
            margin-bottom: 50px;
        }

        /* 소설 카드 스타일 */
        .novel-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }
        .novel-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .novel-card:hover { transform: translateY(-5px); }
        .novel-thumb {
            width: 100%; height: 200px; object-fit: cover;
            background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa;
        }
        .novel-info { padding: 15px; }
        .novel-title { font-weight: bold; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .novel-author { font-size: 0.85em; color: #666; }

        /* 리스트 스타일 (랭킹, 게시판) */
        .list-box { background: var(--white); padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .list-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid #eee;
        }
        .list-item:last-child { border-bottom: none; }
        .rank-badge {
            background: var(--primary-color); color: white;
            width: 24px; height: 24px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.8em; margin-right: 10px;
        }
        .board-tag { font-size: 0.75em; padding: 2px 6px; border-radius: 4px; background: #eee; color: #555; margin-right: 5px;}

        /* 투표 위젯 */
        .vote-widget {
            background: var(--secondary-color); color: white;
            padding: 20px; border-radius: 10px; text-align: center; margin-top: 20px;
        }
        .vote-btn { background: white; color: var(--secondary-color); border: none; padding: 8px 20px; border-radius: 20px; margin-top: 10px; font-weight: bold; cursor: pointer; }

        /* 반응형 */
        @media (max-width: 768px) {
            .grid-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="logo">📚 신세계서재</a>
            
            <div class="menu-links">
                <a href="novel/index.php">연재작품</a>
                <a href="community/list.php">커뮤니티</a>
                <a href="vote/index.php">인기투표</a>
            </div>

            <div class="user-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span><?= htmlspecialchars($_SESSION['nickname']) ?>님</span>
                    <a href="mypage/index.php" class="btn btn-primary">마이페이지</a>
                    <a href="auth/logout.php" class="btn btn-outline">로그아웃</a>
                <?php else: ?>
                    <a href="auth/login.php" class="btn btn-primary">로그인</a>
                    <a href="auth/register.php" class="btn btn-outline">회원가입</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h2>당신의 상상력을 펼쳐보세요</h2>
            <p>누구나 작가가 될 수 있는 공간, 신세계서재입니다.</p>
        </div>
    </div>

    <div class="container">
        <div class="grid-container">
            
            <div>
                <div class="section-header">
                    <div class="section-title">🔥 최신 연재 작품</div>
                    <a href="novel/index.php" class="more-link">더보기 +</a>
                </div>
                
                <div class="novel-grid">
                    <?php foreach($recent_novels as $novel): ?>
                        <div class="novel-card">
                            <a href="novel/view.php?novel_id=<?= $novel['novel_id'] ?>">
                                <?php if($novel['thumbnail']): ?>
                                    <img src="/shinsegae-library<?= htmlspecialchars($novel['thumbnail']) ?>" class="novel-thumb">
                                <?php else: ?>
                                    <div class="novel-thumb">No Image</div>
                                <?php endif; ?>
                                <div class="novel-info">
                                    <div class="novel-title"><?= htmlspecialchars($novel['title']) ?></div>
                                    <div class="novel-author"><?= htmlspecialchars($novel['nickname']) ?> 작가</div>
                                    <div style="font-size:0.8em; color:#999; margin-top:5px;"><?= htmlspecialchars($novel['genre']) ?></div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($recent_novels)) echo "<p>등록된 작품이 없습니다.</p>"; ?>
                </div>
            </div>

            <div>
                <div class="section-header">
                    <div class="section-title">🏆 인기 랭킹 TOP 5</div>
                </div>
                <div class="list-box">
                    <?php if($ranking_novels): ?>
                        <?php foreach($ranking_novels as $idx => $rank): ?>
                            <div class="list-item">
                                <div>
                                    <span class="rank-badge"><?= $idx + 1 ?></span>
                                    <a href="novel/view.php?novel_id=<?= $rank['novel_id'] ?>">
                                        <?= htmlspecialchars($rank['title']) ?>
                                    </a>
                                </div>
                                <span style="font-size:0.8em; color:#888;">view <?= number_format($rank['total_views']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align:center; color:#999;">데이터가 없습니다.</p>
                    <?php endif; ?>
                </div>

                <?php if($active_poll): ?>
                    <div class="vote-widget">
                        <div style="font-size:0.9em; opacity:0.9;">진행 중인 인기투표</div>
                        <h3 style="margin:10px 0;"><?= htmlspecialchars($active_poll['title']) ?></h3>
                        <div style="font-size:0.8em;">~ <?= substr($active_poll['end_date'], 0, 10) ?> 까지</div>
                        <button class="vote-btn" onclick="location.href='vote/view.php?poll_id=<?= $active_poll['poll_id'] ?>'">
                            투표 참여하기
                        </button>
                    </div>
                <?php endif; ?>

            </div>
        </div> <div class="section-header">
            <div class="section-title">🗣 커뮤니티 최신글</div>
            <a href="community/list.php" class="more-link">더보기 +</a>
        </div>
        <div class="list-box" style="margin-bottom: 50px;">
            <?php foreach($recent_posts as $post): 
                $board_map = ['free'=>'자유', 'qna'=>'질문', 'notice'=>'공지'];
                $b_name = $board_map[$post['board_type']] ?? '자유';
            ?>
                <div class="list-item">
                    <div>
                        <span class="board-tag"><?= $b_name ?></span>
                        <a href="community/view.php?post_id=<?= $post['post_id'] ?>">
                            <?= htmlspecialchars($post['title']) ?>
                        </a>
                        <?php if(strtotime($post['created_at']) > strtotime('-1 day')): ?>
                            <span style="color:red; font-size:0.7em; margin-left:5px;">N</span>
                        <?php endif; ?>
                    </div>
                    <span style="font-size:0.8em; color:#999;"><?= substr($post['created_at'], 5, 5) ?></span>
                </div>
            <?php endforeach; ?>
            <?php if(empty($recent_posts)) echo "<p style='text-align:center; padding:10px;'>게시글이 없습니다.</p>"; ?>
        </div>

    </div> </body>
</html>