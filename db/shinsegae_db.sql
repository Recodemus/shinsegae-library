-- 회원 정보
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY COMMENT '회원 고유 ID',
    username VARCHAR(50) NOT NULL UNIQUE COMMENT '로그인 아이디',
    password VARCHAR(255) NOT NULL COMMENT '비밀번호 (해시값 저장)',
    nickname VARCHAR(50) NOT NULL COMMENT '활동 닉네임',
    email VARCHAR(100) NOT NULL COMMENT '이메일',
    points INT DEFAULT 0 COMMENT '보유 포인트 (수익/결제용)',
    role ENUM('user', 'author', 'admin') DEFAULT 'user' COMMENT '회원 등급',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 소설 메인 정보
CREATE TABLE novels (
    novel_id INT AUTO_INCREMENT PRIMARY KEY,
    author_id INT NOT NULL COMMENT '작가 ID (users 테이블 FK)',
    title VARCHAR(200) NOT NULL COMMENT '소설 제목',
    description TEXT COMMENT '작품 소개',
    thumbnail VARCHAR(255) COMMENT '썸네일 이미지 경로',
    genre VARCHAR(50) COMMENT '장르',
    total_views INT DEFAULT 0 COMMENT '누적 조회수 (랭킹용)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 소설 회차 정보
CREATE TABLE episodes (
    episode_id INT AUTO_INCREMENT PRIMARY KEY,
    novel_id INT NOT NULL COMMENT '소설 ID (novels 테이블 FK)',
    episode_number INT NOT NULL COMMENT '회차 번호 (1화, 2화...)',
    title VARCHAR(200) NOT NULL COMMENT '회차 제목',
    content LONGTEXT NOT NULL COMMENT '본문 내용',
    price INT DEFAULT 0 COMMENT '대여/구매 가격 (0이면 무료)',
    view_count INT DEFAULT 0 COMMENT '회차 조회수',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (novel_id) REFERENCES novels(novel_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 커뮤니티 게시판 정보
CREATE TABLE community_posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    board_type VARCHAR(20) NOT NULL COMMENT '게시판 종류 (free, qna, notice 등)',
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 댓글 (소설 회차 댓글 + 커뮤니티 게시글 댓글 통합)
CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    target_type ENUM('episode', 'post') NOT NULL COMMENT '댓글 달린 곳',
    target_id INT NOT NULL COMMENT '해당 회차 혹은 게시글 ID',
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 좋아요/싫어요 기록 (중복 방지)
CREATE TABLE likes (
    like_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    target_type ENUM('episode', 'post') NOT NULL,
    target_id INT NOT NULL,
    reaction_type ENUM('like', 'dislike') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_reaction (user_id, target_type, target_id) -- 중복 투표 방지
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 투표 주제 생성
CREATE TABLE polls (
    poll_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL COMMENT '투표 제목 (예: 이달의 인기 캐릭터)',
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    is_active BOOLEAN DEFAULT TRUE COMMENT '진행 상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 투표 항목 (후보)
CREATE TABLE poll_options (
    option_id INT AUTO_INCREMENT PRIMARY KEY,
    poll_id INT NOT NULL,
    option_name VARCHAR(100) NOT NULL COMMENT '후보 이름',
    vote_count INT DEFAULT 0 COMMENT '현재 득표수',
    FOREIGN KEY (poll_id) REFERENCES polls(poll_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 투표 참여 기록 (중복 투표 방지)
CREATE TABLE poll_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    poll_id INT NOT NULL,
    user_id INT NOT NULL,
    option_id INT NOT NULL,
    vote_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (poll_id) REFERENCES polls(poll_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 수익 관리
CREATE TABLE point_transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT '대상 유저',
    amount INT NOT NULL COMMENT '변동 금액 (+는 수익/충전, -는 사용)',
    description VARCHAR(255) COMMENT '변동 사유 (예: 10화 구매, 환전)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;