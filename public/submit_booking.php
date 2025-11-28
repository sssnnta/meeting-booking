<?php
require_once '../config/connect.php';

// ===========================================================
// 🟢 ฟังก์ชันส่ง LINE (Messaging API)
// ===========================================================
function sendLineMessage($message) {
    // 1. ใส่ Channel Access Token (ยาวๆ) ที่ได้จาก LINE Developers
    $accessToken = '1/4fVB9PccE3itUnyGAnlPxwj78utOzsJuq2xCUgex9vbEGqHqataYumyk9IhfSBtDFLIyGcFoZgCtKCrz0IB30DRpriKy44Ou3beeyZxG8sdvX4cztWvdSWhzGfWRJvNvqDITxVoKTnOa65lWV4igdB04t89/1O/w1cDnyilFU='; 

    // 2. ใส่ User ID ของแอดมิน (ขึ้นต้นด้วย U...) ที่ได้จาก Basic settings
    $userId = 'Udf1fb3c6c1c1b88c2f0cdae956108f10'; 

    $content = [
        'to' => $userId,
        'messages' => [
            [
                'type' => 'text',
                'text' => $message
            ]
        ]
    ];

    $headers = [
        'Content-Type: application/json',
        'Authorization: ' . 'Bearer ' . $accessToken
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.line.me/v2/bot/message/push');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($content));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);
    curl_close($ch);
}
// ===========================================================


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

    // --- ส่วนจัดการอัปโหลดไฟล์ ---
    $file_name_new = NULL; 
    if (isset($_FILES['attachment']) && $_FILES['attachment']['name'] != "") {
        // (ตัดโค้ดตรวจสอบ Error ออกเพื่อความกระชับ แต่ใช้ Logic เดิมของคุณได้เลย)
        $file_tmp = $_FILES['attachment']['tmp_name'];
        $file_name = $_FILES['attachment']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = array('pdf', 'jpg', 'jpeg', 'png');
        
        if (in_array($file_ext, $allowed)) {
            $file_name_new = uniqid('', true) . "." . $file_ext;
            if (!is_dir('uploads')) mkdir('uploads', 0777, true);
            move_uploaded_file($file_tmp, 'uploads/' . $file_name_new);
        }
    }
    // -----------------------------

    // แปลงรหัสศูนย์เขตเป็นชื่อเต็ม (เพื่อความสวยงามในไลน์)
    $district_full = $district;
    if ($district == '001') $district_full = 'พระนครศรีอยุธยา';
    elseif ($district == '002') $district_full = 'สุพรรณบุรี';
    elseif ($district == '003') $district_full = 'สระบุรี';
    elseif ($district == '004') $district_full = 'สิงห์บุรี';
    elseif ($district == '005') $district_full = 'อ่างทอง';

    // แปลงวันที่เป็นไทยสวยๆ
    $thai_date = date('d/m/Y', strtotime($meeting_date));

    $sql = "INSERT INTO bookings (booker_name, district, phone, meeting_type, participants_count, meeting_date, start_time, end_time, meeting_details, attachment)
            VALUES ('$booker_name', '$district', '$phone', '$meeting_type', '$participants_count', '$meeting_date', '$start_time', '$end_time', '$meeting_details', '$file_name_new')";

    if ($conn->query($sql) === TRUE) {
        
        // ✅ ส่งไลน์แจ้งเตือนแอดมิน
        $line_msg  = "📢 มีรายการจองห้องประชุมใหม่!";
        $line_msg .= "\n👤 ผู้จอง: " . $booker_name;
        $line_msg .= "\n📞 โทร: " . $phone;
        $line_msg .= "\n🏢 เขต: " . $district_full;
        $line_msg .= "\n📅 วันที่: " . $thai_date;
        $line_msg .= "\n⏰ เวลา: " . $start_time . " - " . $end_time . " น.";
        $line_msg .= "\n💻 ระบบ: " . $meeting_type;
        $line_msg .= "\n📝 รายละเอียด: " . $meeting_details;
        
        sendLineMessage($line_msg); // เรียกใช้ฟังก์ชันส่งไลน์

        echo "<script>alert('จองห้องประชุมสำเร็จ! เจ้าหน้าที่จะได้รับแจ้งเตือนทันที'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>