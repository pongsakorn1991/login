<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// ตรวจสอบ id ของบทความ
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$post_id = $_GET['id'];

// ดึงข้อมูลบทความจากฐานข้อมูล
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->execute([$post_id, $_SESSION['user_id']]);
$post = $stmt->fetch();

if (!$post) {
    echo "ไม่พบบทความนี้";
    exit;
}

// ถ้ามีการ submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $image = $post['image']; // ใช้รูปเดิมเป็นค่าเริ่มต้น

    // ถ้ามีการอัปโหลดรูปใหม่
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
    }

    // อัปเดตข้อมูลบทความ
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $content, $image, $post_id, $_SESSION['user_id']]);

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขบทความ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<form class="edit-post-form" method="post" enctype="multipart/form-data">
    <h2>แก้ไขบทความ</h2>
    <input type="text" name="title" placeholder="หัวข้อ" value="<?= htmlspecialchars($post['title']) ?>" required>
    <textarea name="content" placeholder="เนื้อหา" required><?= htmlspecialchars($post['content']) ?></textarea>
    
    <?php if($post['image']): ?>
        <p>รูปปัจจุบัน:</p>
        <img src="uploads/<?= $post['image'] ?>" alt="รูปบทความ">
    <?php endif; ?>

    <input type="file" name="image">
    <button type="submit">บันทึกการแก้ไข</button>
    <a class="back-link" href="dashboard.php">&larr; กลับไป Dashboard</a>
</form>

</body>
</html>
