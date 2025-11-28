<?php
// user_edit.php
session_start();
require_once '../config/connect.php';

$id = $_GET['id'] ?? 0;

// 1. ระบบรักษาความปลอดภัย: เช็คว่าผ่านการยืนยันเบอร์โทรมาหรือยัง
if (!isset($_SESSION['allow_edit_id']) || $_SESSION['allow_edit_id'] != $id) {
    echo "<script>alert('กรุณายืนยันตัวตนก่อนแก้ไข'); window.location.href='verify_owner.php?id=$id';</script>";
    exit();
}

// 2. ถ้ากดบันทึก
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booker_name = $_POST['booker_name'];
    $district = $_POST['district'];
    $phone = $_POST['phone'];
    $meeting_type = $_POST['meeting_type'];
    $participants_count = $_POST['participants_count'];
    $meeting_date = $_POST['meeting_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $meeting_details = $_POST['meeting_details'];

    // อัปเดตข้อมูล (สังเกตว่าไม่มีการแก้ status)
    $sql = "UPDATE bookings SET 
            booker_name='$booker_name', 
            district='$district', 
            phone='$phone', 
            meeting_type='$meeting_type', 
            participants_count='$participants_count', 
            meeting_date='$meeting_date', 
            start_time='$start_time', 
            end_time='$end_time', 
            meeting_details='$meeting_details'
            WHERE booking_id=$id";

    if ($conn->query($sql) === TRUE) {
        // ล้าง session และแจ้งเตือน
        unset($_SESSION['allow_edit_id']);
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ!'); window.location.href='view_bookings.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// ดึงข้อมูลเก่ามาโชว์
$sql = "SELECT * FROM bookings WHERE booking_id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลการจอง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; padding: 20px; } .container { max-width: 600px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); } </style>
</head>
<body>
    <div class="container">
        <h3 class="text-center mb-4">✏️ แก้ไขข้อมูลการจอง</h3>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">ชื่อผู้จอง</label>
                <input type="text" name="booker_name" class="form-control" value="<?= htmlspecialchars($row['booker_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">เบอร์โทรศัพท์ (ใช้ยืนยันตัวตน)</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ศูนย์เขต</label>
                <select name="district" class="form-select" required>
                    <?php 
                    $districts = ['001'=>'ศูนย์เขต 1 (พระนครศรีอยุธยา)', '002'=>'ศูนย์เขต 2 (สุพรรณบุรี)', '003'=>'ศูนย์เขต 3 (สระบุรี)', '004'=>'ศูนย์เขต 4 (สิงห์บุรี)', '005'=>'ศูนย์เขต 5 (อ่างทอง)'];
                    foreach($districts as $val => $label) {
                        // เช็คทั้งรหัสและชื่อเต็ม (เผื่อข้อมูลเก่า)
                        $selected = ($row['district'] == $val || strpos($label, $row['district']) !== false) ? 'selected' : '';
                        echo "<option value='$val' $selected>$label</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">ประเภทการประชุม</label>
                <select name="meeting_type" class="form-select" required>
                    <?php 
                    $types = ['VCS', 'Jabber', 'Zoom', 'Webex Meeting'];
                    foreach($types as $t) {
                        $selected = ($row['meeting_type'] == $t) ? 'selected' : '';
                        echo "<option value='$t' $selected>$t</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">วันที่</label>
                    <input type="date" name="meeting_date" class="form-control" value="<?= $row['meeting_date'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">จำนวนคน</label>
                    <input type="number" name="participants_count" class="form-control" value="<?= $row['participants_count'] ?>" required>
                </div>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text">เวลา</span>
                <input type="time" name="start_time" class="form-control" value="<?= $row['start_time'] ?>" required>
                <span class="input-group-text">ถึง</span>
                <input type="time" name="end_time" class="form-control" value="<?= $row['end_time'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">รายละเอียด</label>
                <textarea name="meeting_details" class="form-control" rows="3"><?= htmlspecialchars($row['meeting_details']) ?></textarea>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-warning text-dark fw-bold">บันทึกการแก้ไข</button>
                <a href="view_bookings.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</body>
</html>