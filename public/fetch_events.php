<?php
// fetch_events.php
header('Content-Type: application/json');

// 1. เช็ค Path ไฟล์ connect ให้ชัวร์
// ถ้าไฟล์นี้อยู่โฟลเดอร์เดียวกับ index.php ให้ใช้ 'config/connect.php'
if (file_exists('../config/connect.php')) {
    require_once '../config/connect.php';
} else if (file_exists('../config/connect.php')) {
    require_once '../config/connect.php';
} else {
    // ถ้าหาไม่เจอ ให้แจ้ง Error เป็น JSON กลับไป
    echo json_encode([['title' => 'Error: ไม่พบไฟล์ connect database']]);
    exit();
}

// 2. ดึงข้อมูล (เลือกเฉพาะที่ไม่ยกเลิก)
$sql = "SELECT * FROM bookings WHERE status != 'cancelled'";
$result = $conn->query($sql);

$events = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        
        // กำหนดสีตามประเภท
        $color = '#3788d8'; 
        if ($row['meeting_type'] == 'VCS') $color = '#e11d48';
        else if ($row['meeting_type'] == 'Zoom') $color = '#2563eb';
        else if ($row['meeting_type'] == 'Jabber') $color = '#16a34a';
        else if ($row['meeting_type'] == 'Webex Meeting') $color = '#d97706';

        // สร้าง JSON Object
        $events[] = array(
            'id' => $row['booking_id'],
            // เอาเวลามาโชว์หน้าชื่อ เช่น "09:00 - คุณสมชาย"
            'title' => substr($row['start_time'], 0, 5) . " - " . $row['booker_name'], 
            'start' => $row['meeting_date'] . 'T' . $row['start_time'],
            'end'   => $row['meeting_date'] . 'T' . $row['end_time'],
            'backgroundColor' => $color,
            'borderColor' => $color,
            'textColor' => '#ffffff', // บังคับตัวหนังสือสีขาว
            'extendedProps' => array(
                'detail' => $row['meeting_details'],
                'district' => $row['district'],
                'phone' => $row['phone'],
                'type' => $row['meeting_type']
            )
        );
    }
}

// ส่งค่ากลับเป็น JSON
echo json_encode($events);
?>