<?php
// create_admin.php
require_once '../config/connect.php';

$username = "admin";
$password = "1234"; // <-- รหัสผ่านที่คุณต้องการ
$hashed_password = password_hash($password, PASSWORD_DEFAULT); // เข้ารหัสรหัสผ่าน

// เช็คก่อนว่ามี user นี้หรือยัง
$check = $conn->query("SELECT * FROM admins WHERE username = '$username'");
if ($check->num_rows > 0) {
    // ถ้ามีแล้ว ให้อัปเดตรหัสผ่านใหม่
    $sql = "UPDATE admins SET password = '$hashed_password' WHERE username = '$username'";
    $action = "อัปเดตรหัสผ่าน";
} else {
    // ถ้ายังไม่มี ให้สร้างใหม่
    $sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed_password')";
    $action = "สร้าง Admin ใหม่";
}

if ($conn->query($sql) === TRUE) {
    echo "<h1>สำเร็จ! $action เรียบร้อยแล้ว</h1>";
    echo "Username: <b>$username</b><br>";
    echo "Password: <b>$password</b><br><br>";
    echo "<a href='admin/login.php'>คลิกที่นี่เพื่อไปหน้า Login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>