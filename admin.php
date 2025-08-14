<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $image_path = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $imageName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . time() . '_' . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image_path = $targetFile;
        } else {
            echo "❌ Failed to upload image.<br>";
        }
    }

    $stmt = $conn->prepare("INSERT INTO posts (title, content, image_path) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $content, $image_path);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Post added successfully!');</script>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }
        .sidebar {
            width: 200px;
            background-color: #222;
            height: 100vh;
            color: #fff;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #444;
        }
        .content {
            margin-left: 200px;
            padding: 30px;
            width: 100%;
        }
        .hidden {
            display: none;
        }
        img.thumb {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="#" onclick="showSection('home')">🏠 Home</a>
    <a href="#" onclick="showSection('addPost')">➕ Add Post</a>
    <a href="#" onclick="showSection('blogs')">📝 Blogs</a>
</div>

<div class="content">
    <div id="home">
        <h2>Welcome to the Admin Panel</h2>
        <p>Use the sidebar to manage posts.</p>
    </div>

    <div id="addPost" class="hidden">
        <h2>Add New Blog Post</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Post Title" required><br><br>
            <textarea name="content" placeholder="Post Content" required></textarea><br><br>
            <input type="file" name="image" accept="image/*"><br><br>
            <button type="submit">Publish</button>
        </form>
    </div>

    <div id="blogs" class="hidden">
        <h2>All Blog Posts</h2>
        <?php
        $result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <div style="border-bottom:1px solid #ccc; padding:10px 0;">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <?php if ($row['image_path']): ?>
                    <img src="<?= $row['image_path'] ?>" alt="Post Image" class="thumb">
                <?php endif; ?>
                <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                <a href="edit_post.php?id=<?= $row['id'] ?>">✏️ Edit</a>
            </div>
        <?php
            endwhile;
        else:
            echo "<p>No blog posts yet.</p>";
        endif;
        ?>
    </div>
</div>

<script>
function showSection(id) {
    document.querySelectorAll('.content > div').forEach(div => {
        div.classList.add('hidden');
    });
    document.getElementById(id).classList.remove('hidden');
}
</script>

</body>
</html>
