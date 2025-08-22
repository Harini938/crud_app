<?php
session_start();
include 'db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all posts
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 
    <a href="logout.php">Logout</a>
</h2>

<a href="create.php">➕ Create New Post</a>
<hr>

<?php while ($row = $result->fetch_assoc()) { ?>
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
    <small>📅 Posted on: <?php echo $row['created_at']; ?></small><br>
    <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> | 
    <a href="delete.php?id=<?php echo $row['id']; ?>">🗑️ Delete</a>
    <hr>
<?php } ?>
