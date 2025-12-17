<?php
// 파일 위치: /novel/create.php
require_once '../config/db_conn.php';

// 로그인 확인
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('로그인이 필요합니다.'); location.href='../auth/login.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $genre = $_POST['genre'];
    $author_id = $_SESSION['user_id'];
    
    // 파일 업로드 처리
    $thumbnail_path = ''; // 기본값 (이미지 없음)
    
    // 파일이 첨부되었는지 확인
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        
        // 1. 저장할 폴더 경로 설정 (assets/uploads 폴더가 없으면 자동 생성)
        $upload_dir = '../assets/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // 2. 파일명 중복 방지 (현재시간_원본이름)
        $filename = time() . '_' . $_FILES['thumbnail']['name'];
        $target_file = $upload_dir . $filename;
        
        // 3. 파일 이동 실행
        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
            // 성공 시 DB에 저장할 경로는 웹 기준 절대 경로로 설정
            $thumbnail_path = '/assets/uploads/' . $filename; 
        } else {
            echo "<script>alert('이미지 파일 이동에 실패했습니다. 폴더 권한을 확인하세요.');</script>";
        }
    }

    try {
        $sql = "INSERT INTO novels (author_id, title, description, genre, thumbnail) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$author_id, $title, $description, $genre, $thumbnail_path]);
        
        echo "<script>alert('작품이 등록되었습니다!'); location.href='index.php';</script>";
        exit;
    } catch(PDOException $e) {
        echo "등록 실패: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>새 작품 등록</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 600px; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input[type="text"], textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px 20px; background: #3f51b5; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>새 작품 등록하기</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <p>
            <label>제목</label>
            <input type="text" name="title" required>
        </p>
        <p>
            <label>장르</label>
            <select name="genre">
                <option value="판타지">판타지</option>
                <option value="무협">무협</option>
                <option value="로맨스">로맨스</option>
                <option value="현대물">현대물</option>
                <option value="SF">SF</option>
            </select>
        </p>
        <p>
            <label>작품 소개</label>
            <textarea name="description" rows="5" required></textarea>
        </p>
        <p>
            <label>표지 이미지</label>
            <input type="file" name="thumbnail" accept="image/*">
            <br><small style="color:gray;">* 이미지를 선택하지 않으면 기본 이미지가 뜹니다.</small>
        </p>
        <button type="submit">등록완료</button>
    </form>
    <br>
    <a href="index.php">목록으로 돌아가기</a>
</body>
</html>