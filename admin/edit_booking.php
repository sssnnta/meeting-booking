<?php
// admin/edit_booking.php
session_start();
require_once '../config/connect.php';

// 1. เช็คสิทธิ์ Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// 2. เช็คว่ามี ID ส่งมาไหม
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$msg = "";

// 3. ถ้ามีการกดปุ่ม Save (POST) ให้ทำการอัปเดตข้อมูล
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
    $status = $_POST['status']; 

    $sql = "UPDATE bookings SET 
            booker_name='$booker_name', 
            district='$district', 
            phone='$phone', 
            meeting_type='$meeting_type', 
            participants_count='$participants_count', 
            meeting_date='$meeting_date', 
            start_time='$start_time', 
            end_time='$end_time', 
            meeting_details='$meeting_details',
            status='$status'
            WHERE booking_id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ!'); window.location.href='dashboard.php';</script>";
    } else {
        $msg = "Error updating record: " . $conn->error;
    }
}

// 4. ดึงข้อมูลปัจจุบันมาแสดงในฟอร์ม (GET)
$sql = "SELECT * FROM bookings WHERE booking_id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "ไม่พบข้อมูล";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขการจอง - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #f59e0b; /* สีเหลืองส้ม สำหรับการแก้ไข */
            --primary-hover: #d97706;
            --bg-color: #f3f4f6;
            --text-color: #374151;
            --border-color: #d1d5db;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .header-nav {
            margin-bottom: 20px;
        }

        .btn-back {
            text-decoration: none;
            color: #64748b;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: #1e293b;
        }

        h2 {
            text-align: center;
            color: #1e293b;
            margin-top: 0;
            font-size: 1.5rem;
        }

        hr {
            border: 0;
            border-top: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="time"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: 'Sarabun', sans-serif;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .time-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .time-group input {
            flex: 1;
        }

        button[type="submit"] {
            margin-top: 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        button[type="submit"]:hover {
            background-color: var(--primary-hover);
        }
        
        /* Highlight สถานะ */
        select[name="status"] {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-nav">
            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> กลับหน้า Dashboard
            </a>
        </div>

        <h2><i class="fas fa-edit"></i> แก้ไขข้อมูลการจอง (ID: <?php echo $row['booking_id']; ?>)</h2>
        <hr>

        <?php if($msg) echo "<div style='background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;'>$msg</div>"; ?>

        <form method="post" action="">
            
            <div style="background-color: #fef3c7; padding: 10px; border-radius: 6px; border: 1px solid #fcd34d;">
                <label style="color: #92400e;">สถานะการจอง:</label>
                <select name="status" style="border-color: #f59e0b;">
                    <option value="active" <?php if($row['status']=='active') echo 'selected'; ?>>✅ ปกติ (Active)</option>
                    <option value="cancelled" <?php if($row['status']=='cancelled') echo 'selected'; ?>>❌ ยกเลิก (Cancelled)</option>
                </select>
            </div>

            <div>
                <label>ชื่อผู้จอง:</label>
                <input type="text" name="booker_name" value="<?php echo htmlspecialchars($row['booker_name']); ?>" required>
            </div>

            <div>
                <label>ศูนย์เขต:</label>
                <select name="district" required>
                    <?php 
                        $sql_dist = "SELECT * FROM master_districts ORDER BY code ASC";
                        $res_dist = $conn->query($sql_dist);
                        while($d = $res_dist->fetch_assoc()) {
                // เช็คว่ารหัสตรงกับข้อมูลเดิมไหม ถ้าตรงให้ใส่ selected
                $selected = ($row['district'] == $d['code']) ? 'selected' : '';
                echo '<option value="'.$d['code'].'" '.$selected.'>'.$d['name'].'</option>';
                    }
                ?>
            </select>
         </div>

            <div>
                <label>เบอร์โทร:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
            </div>

            <div>
                <label>ประเภทการประชุม:</label>
                    <select name="meeting_type" required>
                        <?php 
                            $sql_type = "SELECT * FROM master_meeting_types ORDER BY id ASC";
                            $res_type = $conn->query($sql_type);
                        while($t = $res_type->fetch_assoc()) {
                            $selected = ($row['meeting_type'] == $t['code']) ? 'selected' : '';
                            echo '<option value="'.$t['code'].'" '.$selected.'>'.$t['name'].'</option>';
                        }
                    ?>
                    </select>
            </div>

            <div>
                <label>จำนวนผู้เข้าร่วม:</label>
                <input type="number" name="participants_count" value="<?php echo $row['participants_count']; ?>" required>
            </div>

            <div>
                <label>วันที่ประชุม:</label>
                <input type="date" name="meeting_date" value="<?php echo $row['meeting_date']; ?>" required>
            </div>

            <div>
                <label>เวลาเริ่ม - สิ้นสุด:</label>
                <div class="time-group">
                    <input type="time" name="start_time" value="<?php echo $row['start_time']; ?>" required>
                    <span>ถึง</span>
                    <input type="time" name="end_time" value="<?php echo $row['end_time']; ?>" required>
                </div>
            </div>

            <div>
                <label>รายละเอียดการประชุม:</label>
                <textarea name="meeting_details" rows="4"><?php echo htmlspecialchars($row['meeting_details']); ?></textarea>
            </div>

            <button type="submit"><i class="fas fa-save"></i> บันทึกการแก้ไข</button>
        </form>
    </div>

</body>
</html>