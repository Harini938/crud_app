<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql  = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];

            header("Location: index.php");
            exit;
        } else {
            echo "❌ Invalid password!";
        }
    } else {
        echo "❌ No user found!";
    }
}
?>
<h2>Login</h2>
<form method="POST">
    <label>Username:</label> 
    <input type="text" name="username" required><br><br>

    <label>Password:</label> 
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>
