<?php
require 'db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check database connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Execute query
$result = $conn->query("SELECT title, content, image_path, created_at FROM posts ORDER BY created_at DESC");

// Check if query failed
if ($result === false) {
    die("Error executing query: " . $conn->error);
}
?>

<h1>Blog Posts</h1>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; background: #fff;">
            <h2><?= htmlspecialchars($row['title']) ?></h2>
            <small><?= $row['created_at'] ?></small><br>
            <?php if (!empty($row['image_path'])): ?>
                <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="Post Image" style="max-width: 100%; height: auto;"><br><br>
            <?php endif; ?>
            <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div style="border: 1px solid #ddd; padding: 20px; text-align: center; background: #f9f9f9;">
        <p>No blog posts found.</p>
        <p>Check back later or contact the administrator if you believe this is an error.</p>
    </div>
<?php endif; ?>

<?php
// Close connection
$conn->close();
