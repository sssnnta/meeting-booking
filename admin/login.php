<?php
// admin/login.php
session_start();
require_once '../config/connect.php'; 

// 1. เช็คว่าล็อกอินค้างไว้ไหม ถ้ามีให้ดีดไปหน้า Dashboard เลย
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

// 2. จุดสำคัญที่หายไป: รับค่าเมื่อกดปุ่ม Submit (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ป้องกัน SQL Injection เบื้องต้น
    $username = $conn->real_escape_string($username);

    // ค้นหา User ในฐานข้อมูล
    $sql = "SELECT * FROM admins WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // ตรวจสอบรหัสผ่าน (Hash)
        if (password_verify($password, $row['password'])) {
            // ถ้ารหัสถูก -> สร้าง Session และพาไปหน้า Dashboard
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $error = "ไม่พบชื่อผู้ใช้งานนี้";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="../asset/css/style.css">
    
    <style>
        body { display: flex; justify-content: center; align-items: center; height: 100vh; }
    </style>
</head>
<body>

    <div class="login-card">
        <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 10px;">
            <i class="fas fa-user-shield"></i>
        </div>
        <h2 style="margin-bottom: 20px; color: var(--secondary-color);">เข้าสู่ระบบผู้ดูแล</h2>
        
        <?php if($error): ?>
            <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:20px; font-size:0.9rem; border:1px solid #fecaca;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="input-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" required autofocus>
                </div>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required>
                </div>
            </div>
            
            <button type="submit">เข้าสู่ระบบ <i class="fas fa-sign-in-alt"></i></button>
        </form>

        <a href="../public/index.php" class="back-link" style="margin-top:20px; display:block;">
            <i class="fas fa-arrow-left"></i> กลับหน้าหลัก
        </a>
    </div>

</body>
</html>