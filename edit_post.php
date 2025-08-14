<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "❌ Invalid post ID.";
    exit;
}

$post_id = (int) $_GET['id'];

// Fetch the post to edit
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Post not found.";
    exit;
}

$post = $result->fetch_assoc();
$stmt->close();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $image_path = $post['image_path'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $imageName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . time() . '_' . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image_path = $targetFile;
        } else {
            echo "❌ Failed to upload new image.<br>";
        }
    }

    $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ?, image_path = ? WHERE id = ?");
    $stmt->bind_param("sssi", $title, $content, $image_path, $post_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Post updated successfully!'); window.location.href='admin.php';</script>";
        exit;
    } else {
        echo "❌ Update failed: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        img.thumb { max-width: 150px; display: block; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Edit Post</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required><br><br>
        <textarea name="content" rows="10" cols="50" required><?= htmlspecialchars($post['content']) ?></textarea><br><br>

        <?php if (!empty($post['image_path'])): ?>
            <label>Current Image:</label><br>
            <img src="<?= $post['image_path'] ?>" class="thumb" alt="Current Image"><br>
        <?php endif; ?>

        <label>Replace Image:</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit">Update Post</button>
    </form>
    <br>
    <a href="admin.php">⬅️ Back to Admin Panel</a>
</body>
</html>
