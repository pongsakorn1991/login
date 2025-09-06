<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $image = null;

    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
    }

    $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, user_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image, $_SESSION['user_id']]);
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มบทความใหม่</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<form class="add-post-form" method="post" enctype="multipart/form-data">
    <h2>เพิ่มบทความใหม่</h2>
    <input type="text" name="title" placeholder="หัวข้อ" required>
    <textarea name="content" placeholder="เนื้อหา" required></textarea>
    <input type="file" name="image">
    <button type="submit">บันทึก</button>
    <a class="back-link" href="dashboard.php">&larr; กลับไป Dashboard</a>
</form>
</body>
</html>
