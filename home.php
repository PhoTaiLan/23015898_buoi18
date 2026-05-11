<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<h1>Chào mừng <?php echo $_SESSION['full_name']; ?> đến với hệ thống!</h1>
<a href="logout.php">Đăng xuất</a>