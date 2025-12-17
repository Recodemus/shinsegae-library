# 📚 신세계서재 (Shinsegae Library)

> **"누구나 작가가 되어 상상력을 펼치는 공간"** > PHP와 MySQL로 구축한 웹소설 연재 및 커뮤니티 플랫폼입니다.

<br>

## 1. 📖 프로젝트 소개 (About Project)
**신세계서재**는 사용자가 직접 소설을 연재하고, 독자와 소통할 수 있는 웹 애플리케이션입니다.  
기획부터 DB 설계, 백엔드 로직 구현, 프론트엔드 디자인까지 웹 서비스의 전 과정을 **Native PHP**를 사용하여 직접 구현하였습니다.

* **개발 기간**: 202X.XX ~ 202X.XX (개인 프로젝트)
* **주요 특징**: MVC 패턴을 고려한 폴더 구조, PDO를 이용한 보안 처리, 반응형 웹 디자인

<br>

## 2. 🛠 기술 스택 (Tech Stack)

| 구분 | 상세 기술 |
| :--- | :--- |
| **Backend** | ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white) (Native) |
| **Database** | ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white) (MariaDB) |
| **Frontend** | ![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white) ![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white) |
| **Server** | Apache (XAMPP/WAMP Environment) |

<br>

## 3. ✨ 주요 기능 (Key Features)

### 📌 메인 대시보드 (`index.php`)
* **최신 연재작 큐레이션**: `JOIN` 쿼리를 최적화하여 최근 등록된 4개의 작품을 썸네일과 함께 노출합니다.
* **실시간 인기 랭킹**: 전체 조회수(`total_views`)를 기준으로 TOP 5 작품을 자동으로 집계하여 보여줍니다.
* **커뮤니티 피드**: 자유, 질문, 공지 등 게시판의 최신글을 한눈에 볼 수 있으며, 24시간 이내 작성된 글에는 `N`(New) 배지가 붙습니다.
* **투표(Poll) 위젯**: 진행 중인(`end_date >= NOW()`) 투표가 있다면 메인 화면에서 바로 참여 유도 위젯이 활성화됩니다.

### 🔐 회원 및 보안
* **세션 기반 인증**: 로그인/로그아웃 및 사용자 권한 관리를 PHP Session으로 구현했습니다.
* **SQL Injection 방지**: 모든 데이터베이스 쿼리에 `PDO Prepared Statement`를 적용하여 보안성을 강화했습니다.

<br>

## 4. 🗂 데이터베이스 구조 (ERD)

핵심 기능을 구현하기 위해 관계형 데이터베이스(RDBMS)를 다음과 같이 설계했습니다.

* **Users**: 회원 정보 관리 (PK: `user_id`)
* **Novels**: 소설 정보 및 작가(User) 매핑 (PK: `novel_id`, FK: `author_id`)
* **Community_Posts**: 게시판 카테고리 및 글 관리 (PK: `post_id`)
* **Polls**: 투표 주제 및 마감 기한 관리 (PK: `poll_id`)

<br>

## 5. 📂 폴더 구조 (Directory Structure)

```bash
shinsegae-library/
├── config/          # DB 연결 설정 (db_conn.php 등)
├── auth/            # 로그인, 회원가입, 로그아웃 처리
├── novel/           # 소설 연재, 조회, 목록 기능
├── community/       # 커뮤니티 게시판 기능
├── vote/            # 인기투표 관련 기능
├── mypage/          # 마이페이지 (회원 정보 수정 등)
├── index.php        # 메인 진입점 (Dashboard)
└── style.css        # 공통 스타일시트
