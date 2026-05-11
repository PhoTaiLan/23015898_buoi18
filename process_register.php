<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $full_name = trim($_POST['full_name']);

    if (strlen($username) < 4 || strlen($username) > 30) {
        die("Username phải từ 4-30 ký tự.");
    }
    if (strlen($password) < 8) {
        die("Mật khẩu phải từ 8 ký tự trở lên.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Email không hợp lệ.");
    }
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        die("Username hoặc Email đã tồn tại.");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$username, $email, $hashed_password, $full_name])) {
        echo "Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
    }
}
?>