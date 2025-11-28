<?php
// verify_owner.php
session_start();
require_once '../config/connect.php';

$id = $_GET['id'] ?? '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_phone = $_POST['phone'];
    $booking_id = $_POST['booking_id'];

    // ตรวจสอบว่าเบอร์โทรตรงกับ ID ที่จะแก้ไขไหม
    $sql = "SELECT * FROM bookings WHERE booking_id = '$booking_id' AND phone = '$input_phone'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // ถ้าตรงกัน ให้สร้าง Session อนุญาตให้แก้ไข ID นี้ได้
        $_SESSION['allow_edit_id'] = $booking_id;
        header("Location: user_edit.php?id=$booking_id");
        exit();
    } else {
        $error = "เบอร์โทรศัพท์ไม่ถูกต้อง หรือไม่ตรงกับข้อมูลการจอง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยืนยันตัวตน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { max-width: 400px; width: 100%; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card p-4 shadow-sm">
        <h4 class="text-center mb-3">🔒 ยืนยันความเป็นเจ้าของ</h4>
        <p class="text-muted text-center small">กรุณากรอกเบอร์โทรศัพท์ที่ใช้ในการจองรายการนี้เพื่อทำการแก้ไข</p>
        
        <?php if($error): ?>
            <div class="alert alert-danger text-center small py-2"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="booking_id" value="<?= htmlspecialchars($id) ?>">
            <div class="mb-3">
                <label class="form-label">เบอร์โทรศัพท์:</label>
                <input type="text" name="phone" class="form-control" required placeholder="เช่น 081xxxxxxx">
            </div>
            <button type="submit" class="btn btn-primary w-100">ตรวจสอบ</button>
            <a href="view_bookings.php" class="btn btn-link w-100 mt-2 text-decoration-none text-secondary">ยกเลิก</a>
        </form>
    </div>
</body>
</html>