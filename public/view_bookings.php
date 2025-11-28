<?php
// view_bookings.php
require_once '../config/connect.php'; 

// แก้ไข SQL: 
// 1. ลบเงื่อนไข status != 'cancelled' ออก (เพื่อให้โชว์รายการที่ยกเลิกด้วย)
// 2. เลือกเฉพาะตั้งแต่วันนี้เป็นต้นไป
// 3. เรียงจาก วันที่ใกล้สุด -> ไปไกลสุด
$sql = "SELECT * FROM bookings 
        WHERE meeting_date >= CURDATE() 
        ORDER BY meeting_date ASC, start_time ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการจองแบบตาราง</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #2563eb; --secondary-color: #1e293b; --bg-color: #f3f4f6; --card-bg: #ffffff; --text-color: #374151; }
        body { font-family: 'Sarabun', sans-serif; background-color: var(--bg-color); color: var(--text-color); margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background-color: var(--card-bg); padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        h1 { font-size: 1.5rem; color: var(--secondary-color); margin: 0; }
        .btn { display: inline-flex; align-items: center; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 500; transition: all 0.2s ease; border: 1px solid transparent; }
        .btn-outline { background-color: white; border-color: #cbd5e1; color: #64748b; }
        .btn-outline:hover { background-color: #f8fafc; border-color: #94a3b8; color: var(--secondary-color); }
        .table-responsive { overflow-x: auto; border-radius: 8px; border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background-color: #f8fafc; font-weight: 600; color: #475569; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-type { background-color: #e0f2fe; color: #0369a1; }
        .status-active { background-color: #dcfce7; color: #166534; }
        .status-cancelled { background-color: #fee2e2; color: #991b1b; }
        .text-detail { white-space: normal; min-width: 200px; max-width: 350px; color: #4b5563; }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1><i class="fas fa-list"></i> รายการจองแบบตาราง (เร็วๆ นี้)</h1>
            <div>
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-calendar-alt"></i> กลับหน้าปฏิทิน
                </a>
            </div>
        </header>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>วันที่</th>
                        <th>เวลา</th>
                        <th>ศูนย์เขต</th>
                        <th>ผู้จอง</th>
                        <th>ประเภท</th>
                        <th>รายละเอียด</th>
                        <th>สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <?php 
                                // แปลงรหัสเป็นชื่อเต็ม
                                $d_code = $row['district'];
                                $district_full = $d_code; 

                                if ($d_code == '001' || $d_code == '1' || $d_code == 'ศ1') $district_full = 'ศูนย์เขต 1 (พระนครศรีอยุธยา)';
                                elseif ($d_code == '002' || $d_code == '2' || $d_code == 'ศ2') $district_full = 'ศูนย์เขต 2 (สุพรรณบุรี)';
                                elseif ($d_code == '003' || $d_code == '3' || $d_code == 'ศ3') $district_full = 'ศูนย์เขต 3 (สระบุรี)';
                                elseif ($d_code == '004' || $d_code == '4' || $d_code == 'ศ4') $district_full = 'ศูนย์เขต 4 (สิงห์บุรี)';
                                elseif ($d_code == '005' || $d_code == '5' || $d_code == 'ศ5') $district_full = 'ศูนย์เขต 5 (อ่างทอง)';
                            ?>
                            <tr>
                                <td style="color: var(--primary-color); font-weight:600;">
                                    <?php echo date('d/m/Y', strtotime($row['meeting_date'])); ?>
                                </td>
                                
                                <td><?php echo substr($row['start_time'], 0, 5) . ' - ' . substr($row['end_time'], 0, 5); ?></td>
                                
                                <td><?php echo $district_full; ?></td>
                                
                                <td><?php echo htmlspecialchars($row['booker_name']); ?></td>

                                <td><span class="badge badge-type"><?php echo $row['meeting_type']; ?></span></td>
                                
                                <td><div class="text-detail"><?php echo htmlspecialchars($row['meeting_details']); ?></div></td>
                                
                                <td>
                                    <?php if($row['status']=='active'): ?>
                                        <span class="badge status-active">ปกติ</span>
                                    <?php else: ?>
                                        <span class="badge status-cancelled">ยกเลิก</span>
                                    <?php endif; ?>

                                    <div style="margin-top: 5px;">
                                        <a href="verify_owner.php?id=<?= $row['booking_id'] ?>" 
                                           style="font-size: 0.8rem; color: #666; text-decoration: underline;">
                                           <i class="fas fa-edit"></i> แก้ไข
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center;">ไม่พบรายการจองเร็วๆ นี้</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>