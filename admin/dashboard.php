<?php
// admin/dashboard.php
session_start();
require_once '../config/connect.php';

// เช็คสิทธิ์ Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// --- ส่วนเตรียมการค้นหา ---
$search_text = "";
$search_date = "";
$where_sql = "WHERE 1=1"; 

if (isset($_GET['search_text']) && $_GET['search_text'] != "") {
    $search_text = $conn->real_escape_string($_GET['search_text']);
    $where_sql .= " AND (booker_name LIKE '%$search_text%' OR phone LIKE '%$search_text%')";
}

if (isset($_GET['search_date']) && $_GET['search_date'] != "") {
    $search_date = $conn->real_escape_string($_GET['search_date']);
    $where_sql .= " AND meeting_date = '$search_date'";
}

// ดึงข้อมูล
$sql = "SELECT * FROM bookings $where_sql ORDER BY meeting_date ASC, start_time ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ปรับแต่งเพิ่มเติมเฉพาะหน้า Dashboard */
        body { padding: 0; background-color: #f4f6f9; display: block;} /* รีเซ็ต flex จากหน้า login */
        .dashboard-container { padding: 30px; max-width: 1400px; margin: 0 auto; }
        h1 { color: #1e293b; margin: 0; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .btn-sm { padding: 5px 10px; font-size: 0.85rem; }
        .btn-file { background-color: #17a2b8; color: white; text-decoration: none; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 5px; }
        .btn-file:hover { background-color: #138496; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="top-bar">
            <div style="display:flex; align-items:center; gap:15px;">
                <i class="fas fa-cogs fa-2x" style="color: var(--primary-color);"></i>
                <div>
                    <h1 style="font-size: 1.5rem;">จัดการการจองห้องประชุม</h1>
                    <span style="color: #666; font-size: 0.9rem;">ผู้ดูแล: <b><?php echo $_SESSION['admin_username']; ?></b></span>
                </div>
            </div>
            <div>
                <a href="../public/index.php" target="_blank" class="btn-back" style="margin-right: 15px;"><i class="fas fa-external-link-alt"></i> ดูหน้าเว็บหลัก</a>
                <a href="logout.php" class="btn-primary-custom" style="background-color: #ef4444; text-decoration: none; padding: 10px 20px; display: inline-block; width: auto;">
                    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
                </a>
            </div>
        </div>

        <div class="card-box" style="margin-top: 0; margin-bottom: 20px;">
            <form method="get" action="" style="display: flex; gap: 10px; align-items: flex-end;">
                <div style="flex: 1;">
                    <label>ค้นหา:</label>
                    <input type="text" name="search_text" value="<?php echo htmlspecialchars($search_text); ?>" placeholder="ชื่อ หรือ เบอร์โทร..." style="margin-bottom: 0;">
                </div>
                
                <div style="width: 200px;">
                    <label>วันที่:</label>
                    <input type="date" name="search_date" value="<?php echo $search_date; ?>" style="margin-bottom: 0;">
                </div>
                
                <button type="submit" class="btn-primary-custom" style="width: auto; margin-top: 0;"><i class="fas fa-search"></i> ค้นหา</button>
                <a href="dashboard.php" class="btn-back" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; background: #f8f9fa; text-decoration: none; color: #333;">ล้างค่า</a>
            </form>
        </div>

        <div class="card-box" style="padding: 0; overflow: hidden;">
            <div class="table-responsive">
                <table class="table" style="margin-bottom: 0;">
                    <thead>
                        <tr style="background-color: #f8fafc;">
                            <th style="padding: 15px;">วันที่</th>
                            <th>เวลา</th>
                            <th>ผู้จอง / เบอร์</th>
                            <th>ศูนย์เขต</th>
                            <th>ประเภท</th>
                            <th width="20%">รายละเอียด</th>
                            <th>ไฟล์แนบ</th> <th>สถานะ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <?php
                                    // แปลงรหัสจังหวัด
                                    $d_code = $row['district'];
                                    $district_full = $d_code;
                                    if ($d_code == '001' || $d_code == '1') $district_full = 'พระนครศรีอยุธยา';
                                    elseif ($d_code == '002' || $d_code == '2') $district_full = 'สุพรรณบุรี';
                                    elseif ($d_code == '003' || $d_code == '3') $district_full = 'สระบุรี';
                                    elseif ($d_code == '004' || $d_code == '4') $district_full = 'สิงห์บุรี';
                                    elseif ($d_code == '005' || $d_code == '5') $district_full = 'อ่างทอง';
                                ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 15px; font-weight: 600; color: var(--primary-color);">
                                        <?php echo date('d/m/Y', strtotime($row['meeting_date'])); ?>
                                    </td>
                                    <td><?php echo substr($row['start_time'], 0, 5) . ' - ' . substr($row['end_time'], 0, 5); ?></td>
                                    
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['booker_name']); ?></strong><br>
                                        <small style="color:#666;"><i class="fas fa-phone"></i> <?php echo $row['phone']; ?></small>
                                    </td>
                                    
                                    <td><?php echo $district_full; ?></td>
                                    
                                    <td><span class="badge badge-type"><?php echo $row['meeting_type']; ?></span></td>
                                    
                                    <td><div class="text-detail"><?php echo htmlspecialchars($row['meeting_details']); ?></div></td>
                                    
                                    <td>
                                        <?php if(!empty($row['attachment'])): ?>
                                            <a href="../public/uploads/<?php echo $row['attachment']; ?>" target="_blank" class="btn-file">
                                                <i class="fas fa-paperclip"></i> เปิดไฟล์
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #ccc;">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if($row['status'] == 'active'): ?>
                                            <span class="badge status-active">ปกติ</span>
                                        <?php else: ?>
                                            <span class="badge status-cancelled">ยกเลิก</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div style="display: flex; gap: 5px;">
                                            <a href="edit_booking.php?id=<?php echo $row['booking_id']; ?>" class="badge" style="background:#f59e0b; color:white; text-decoration:none;">แก้ไข</a>
                                            
                                            <?php if($row['status'] == 'active'): ?>
                                                <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" class="badge" style="background:#ef4444; color:white; text-decoration:none;" onclick="return confirm('ยืนยันที่จะยกเลิก?');">ยกเลิก</a>
                                            <?php endif; ?>
                                            
                                            <a href="delete_booking.php?id=<?php echo $row['booking_id']; ?>" class="badge" style="background:#374151; color:white; text-decoration:none;" onclick="return confirm('ลบถาวร?');">ลบ</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9" style="padding:40px; text-align:center; color:#666;">ไม่พบข้อมูลการจอง</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>