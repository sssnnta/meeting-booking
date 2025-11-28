<?php
session_start();
if (file_exists('config/connect.php')) { require_once 'config/connect.php'; } 
elseif (file_exists('../config/connect.php')) { require_once '../config/connect.php'; }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องประชุมออนไลน์</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="../asset/css/style.css">
    
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="../asset/images/logo.png" alt="Logo" height="45" class="me-2"> 
                <span>ระบบจองห้องประชุมศูนย์เทคโนโลยีสารสนเทศและการสื่อสาร เขต 1 (พระนครศรีอยุธยา)</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex align-items-center gap-2">
                    <?php if(isset($_SESSION['admin_id'])): ?>
                        <span class="text-white me-2 d-none d-lg-block">
                            <i class="bi bi-person-circle"></i> สวัสดี, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
                        </span>
                        <a href="../admin/dashboard.php" class="btn btn-light text-primary btn-sm fw-bold">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a href="../admin/logout.php" class="btn btn-outline-light btn-sm" onclick="return confirm('ยืนยันออกจากระบบ?');">
                            <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
                        </a>
                    <?php else: ?>
                        <a href="../admin/login.php" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-shield-lock"></i> ผู้ดูแลระบบ
                        </a>
                    <?php endif; ?>
                    <a href="booking_form.php" class="btn btn-warning text-dark fw-bold btn-sm">
                        <i class="bi bi-plus-circle-fill"></i> จองห้องประชุม
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-main mb-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card-box" id="calendar-container"> <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <h3 class="fw-bold text-secondary m-0">
                            <i class="bi bi-calendar3"></i> ตารางการใช้ห้องประชุม
                        </h3>
                        <div>
                            <a href="view_bookings.php" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-list-ul"></i> มุมมองตาราง
                            </a>
                        </div>
                    </div>
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="modalTitle">รายละเอียด</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <span id="modalTypeBadge" class="badge rounded-pill fs-6 px-3 py-2"></span>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="bi bi-clock text-primary me-2"></i> <strong>เวลา:</strong> <span id="modalTime" class="text-dark fw-bold"></span></li>
                        <li class="list-group-item"><i class="bi bi-geo-alt text-danger me-2"></i> <strong>ศูนย์เขต:</strong> <span id="modalDistrict"></span></li>
                        <li class="list-group-item"><i class="bi bi-person text-success me-2"></i> <strong>ผู้จอง:</strong> <span id="modalBooker"></span></li>
                        <li class="list-group-item"><i class="bi bi-telephone text-secondary me-2"></i> <strong>เบอร์โทร:</strong> <span id="modalPhone"></span></li>
                        <li class="list-group-item bg-light rounded mt-2"><strong>รายละเอียด:</strong><br><span id="modalDesc" class="text-muted small"></span></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <?php if(isset($_SESSION['admin_id'])): ?>
                        <a href="#" id="modalEditBtn" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> แก้ไข</a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ... (Script FullCalendar ตัวเดิมเป๊ะๆ) ...
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'th',
                eventDisplay: 'block', 
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
                buttonText: { today: 'วันนี้', month: 'เดือน', list: 'รายการ' },
                events: 'fetch_events.php', 
                eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: false, hour12: false },
                eventClick: function(info) {
                    var event = info.event;
                    var props = event.extendedProps;
                    document.getElementById('modalTitle').innerText = event.title;
                    document.getElementById('modalTime').innerText = event.start.toLocaleString('th-TH', {hour:'2-digit', minute:'2-digit'}) + ' - ' + event.end.toLocaleString('th-TH', {hour:'2-digit', minute:'2-digit'});
                    
                    var rawDistrict = props.district;
                    var displayDistrict = rawDistrict; 
                    if(rawDistrict === '001' || rawDistrict === '1') displayDistrict = 'พระนครศรีอยุธยา';
                    else if(rawDistrict === '002' || rawDistrict === '2') displayDistrict = 'สุพรรณบุรี';
                    else if(rawDistrict === '003' || rawDistrict === '3') displayDistrict = 'สระบุรี';
                    else if(rawDistrict === '004' || rawDistrict === '4') displayDistrict = 'สิงห์บุรี';
                    else if(rawDistrict === '005' || rawDistrict === '5') displayDistrict = 'อ่างทอง';
                    
                    document.getElementById('modalDistrict').innerText = displayDistrict;
                    var bookerName = event.title.split(' - ')[1] || event.title;
                    document.getElementById('modalBooker').innerText = bookerName;
                    document.getElementById('modalPhone').innerText = props.phone;
                    document.getElementById('modalDesc').innerText = props.detail || '-';
                    var badge = document.getElementById('modalTypeBadge');
                    badge.style.backgroundColor = event.backgroundColor;
                    badge.style.color = 'white';
                    badge.innerText = props.type;
                    var editBtn = document.getElementById('modalEditBtn');
                    if(editBtn) { editBtn.href = 'admin/edit_booking.php?id=' + event.id; }
                    var myModal = new bootstrap.Modal(document.getElementById('eventModal'));
                    myModal.show();
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>