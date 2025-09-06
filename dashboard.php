<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard">
    <h2>ยินดีต้อนรับ, <?= $_SESSION['username'] ?></h2>
    <a class="button" href="add_post.php">+ เพิ่มบทความใหม่</a>
    <a class="button" href="index.php">ออกจากระบบ</a>

    <table>
        <tr>
            <th>หัวข้อ</th>
            <th>วันที่</th>
            <th>การจัดการ</th>
        </tr>
        <?php foreach ($posts as $post): ?>
        <tr>
            <td><?= htmlspecialchars($post['title']) ?></td>
            <td><?= $post['created_at'] ?></td>
            <td>
                <a href="edit_post.php?id=<?= $post['id'] ?>">แก้ไข</a> |
                <a href="delete_post.php?id=<?= $post['id'] ?>" onclick="return confirm('ลบบทความนี้?')">ลบ</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
