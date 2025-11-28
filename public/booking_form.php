<?php
// booking_form.php
// 1. เรียกไฟล์เชื่อมต่อฐานข้อมูล (สำคัญมาก! ต้องอยู่บนสุด)
if (file_exists('../config/connect.php')) {
    require_once '../config/connect.php';
} elseif (file_exists('../config/connect.php')) {
    require_once '../config/connect.php';
} else {
    die("ไม่พบไฟล์ connect database");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จองห้องประชุม</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <link rel="stylesheet" href="../asset/css/style.css"> 
</head>
<body>

    <div class="container-form">
        <div class="header-nav">
            <a href="index.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับหน้าหลัก
            </a>
        </div>

        <h2 style="text-align:center;"><i class="fas fa-edit"></i> แบบฟอร์มจองห้องประชุม <br> ศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร เขต 1</h2>
        <hr>
        
        <form action="submit_booking.php" method="post" enctype="multipart/form-data">
            
            <div><label>ชื่อผู้จอง:</label><input type="text" name="booker_name" required></div>
            
            <div>
                <label>ศูนย์เขต:</label>
                <select name="district" required>
                    <option value="" disabled selected>-- เลือกศูนย์เขต --</option>
                    <?php 
                    $sql_dist = "SELECT * FROM master_districts ORDER BY code ASC";
                    $res_dist = $conn->query($sql_dist);
                    
                    // ป้องกัน Error กรณีไม่มีตาราง master
                    if ($res_dist) {
                        while($d = $res_dist->fetch_assoc()) {
                            echo '<option value="'.$d['code'].'">'.$d['name'].'</option>';
                        }
                    } else {
                        // Fallback กรณีไม่มีตาราง (ใช้ข้อมูล Hardcode แทนชั่วคราว)
                        echo '<option value="001">พระนครศรีอยุธยา</option>';
                        echo '<option value="002">สุพรรณบุรี</option>';
                        echo '<option value="003">สระบุรี</option>';
                        echo '<option value="004">สิงห์บุรี</option>';
                        echo '<option value="005">อ่างทอง</option>';
                    }
                    ?>
                </select>
            </div>

            <div><label>เบอร์โทรศัพท์:</label><input type="text" name="phone" required></div>

            <div>
                <label>ประเภทการประชุม:</label>
                <select name="meeting_type" required>
                    <option value="" disabled selected>-- เลือกประเภท --</option>
                    <?php 
                    $sql_type = "SELECT * FROM master_meeting_types ORDER BY id ASC";
                    $res_type = $conn->query($sql_type);
                    
                    if ($res_type) {
                        while($t = $res_type->fetch_assoc()) {
                            echo '<option value="'.$t['code'].'">'.$t['name'].'</option>';
                        }
                    } else {
                        echo '<option value="VCS">VCS</option>';
                        echo '<option value="Zoom">Zoom</option>';
                        echo '<option value="Webex Meeting">Webex</option>';
                        echo '<option value="Jabber">Jabber</option>';
                    }
                    ?>
                </select>
            </div>

            <div><label>จำนวนผู้เข้าร่วม:</label><input type="number" name="participants_count" min="1" required></div>

            <div>
                <label>วันที่ประชุม:</label>
                <input type="text" name="meeting_date" id="date_picker" placeholder="เลือกวันที่..." required>
            </div>

            <div>
                <label>เวลา:</label>
                <div class="time-group">
                    <input type="time" name="start_time" required>
                    <span>ถึง</span>
                    <input type="time" name="end_time" required>
                </div>
            </div>

            <div><label>รายละเอียด:</label><textarea name="meeting_details" rows="4"></textarea></div>

            <div style="margin-top: 10px;">
                <label><i class="fas fa-paperclip"></i> แนบไฟล์ (PDF หรือ รูปภาพ):</label>
                <input type="file" name="attachment" accept=".pdf, .jpg, .jpeg, .png" style="padding: 8px;">
                <small style="color: #666; display: block; margin-top: -10px;">* ไม่บังคับ (ขนาดไม่เกิน 20MB)</small>
            </div>

            <button type="submit"><i class="fas fa-save"></i> ยืนยันการจอง</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/th.js"></script>
    <script>
        flatpickr("#date_picker", {
            locale: "th", dateFormat: "Y-m-d", altInput: true, altFormat: "d/m/Y", minDate: "today"
        });
    </script>
</body>
</html>