<?php
require_once 'auth.php';
check_login();

$user_id = (int)$_SESSION['user_id'];
$user_role = $_SESSION['role'];
$msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($user_role === 'server' || $user_role === 'admin')) {
    if (isset($_POST['record_attendance'])) {
        $member_code = mysqli_real_escape_string($conn, trim($_POST['member_code'] ?? ''));
        $meeting_id = (int)($_POST['meeting_id'] ?? 0);
        $method = mysqli_real_escape_string($conn, $_POST['method'] ?? 'manual');
        $attendance_date = !empty($_POST['attendance_date']) ? mysqli_real_escape_string($conn, $_POST['attendance_date']) : date('Y-m-d');
        $attendance_time = date('H:i:s');

        if (!empty($member_code) && $meeting_id > 0) {
            $u_res = mysqli_query($conn, "SELECT id, full_name FROM users WHERE code = '$member_code' OR username = '$member_code' LIMIT 1");
            if ($u_res && mysqli_num_rows($u_res) > 0) {
                $target_user = mysqli_fetch_assoc($u_res);
                $target_uid = (int)$target_user['id'];

                $check_att = mysqli_query($conn, "SELECT id FROM attendance WHERE user_id = $target_uid AND meeting_id = $meeting_id AND attendance_date = '$attendance_date' LIMIT 1");
                if (mysqli_num_rows($check_att) > 0) {
                    $error_msg = 'تم تسجيل حضور هذا المخدوم (' . htmlspecialchars($target_user['full_name']) . ') في نفس الاجتماع واليوم مسبقًا.';
                } else {
                    $ins_sql = "INSERT INTO attendance (user_id, servant_id, meeting_id, attendance_date, attendance_time, method)
                                VALUES ($target_uid, $user_id, $meeting_id, '$attendance_date', '$attendance_time', '$method')";
                    if (mysqli_query($conn, $ins_sql)) {
                        mysqli_query($conn, "UPDATE users SET points = points + 10 WHERE id = $target_uid");
                        mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($target_uid, 'تسجيل حضور اجتماع الخدمة بنجاح', 'attendance', 'fa-calendar-check')");
                        $msg = 'تم تسجيل حضور المخدوم (' . htmlspecialchars($target_user['full_name']) . ') بنجاح وإضافة 10 نقاط لحسابه.';
                    } else {
                        $error_msg = 'تعذر تسجيل الحضور، يرجى التأكد من التكرار.';
                    }
                }
            } else {
                $error_msg = 'لم يتم العثور على مخدوم بهذا الكود أو اسم المستخدم.';
            }
        } else {
            $error_msg = 'يرجى إدخال كود المخدوم واختيار الاجتماع.';
        }
    }
}

$meetings_list = mysqli_query($conn, "SELECT * FROM meetings ORDER BY meeting_date DESC");

if ($user_role === 'server' || $user_role === 'admin') {
    $att_logs = mysqli_query($conn, "SELECT a.*, u.full_name as member_name, u.code as member_code, m.title as meeting_title, s.full_name as servant_name FROM attendance a JOIN users u ON a.user_id = u.id JOIN meetings m ON a.meeting_id = m.id JOIN users s ON a.servant_id = s.id ORDER BY a.id DESC LIMIT 20");
} else {
    $att_logs = mysqli_query($conn, "SELECT a.*, m.title as meeting_title, s.full_name as servant_name FROM attendance a JOIN meetings m ON a.meeting_id = m.id JOIN users s ON a.servant_id = s.id WHERE a.user_id = $user_id ORDER BY a.id DESC LIMIT 20");
}

$all_members_select = mysqli_query($conn, "SELECT code, full_name FROM users WHERE role = 'member' ORDER BY full_name ASC");

require_once 'header.php';
?>

    <div class="page-header dark-section py-5" style="background: url('images/page-header-bg.jpg') no-repeat center center / cover;">
        <div class="container py-4" style="
    z-index: 100000000;
    position: relative;
    margin-top: 100px;
">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-danger fs-6 px-3 py-2 mb-2">منصة المنارة</span>
                    <h1 class="text-white display-5 fw-bold mb-2">نظام تسجيل الحضور الذكي والافتقاد</h1>
                    <p class="text-white-50 fs-5 mb-0">تسجيل حضور المخدومين إما مانيوال أو عبر محاكاة الـ QR Code بكود الخدمة</p>
                </div>
                <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                    <a href="dashboard.php" class="btn-default btn-highlighted"><i class="fa-solid fa-gauge me-1"></i> لوحة التحكم</a>
                </div>
            </div>
        </div>
    </div>

    <div class="attendance-section bg-section py-5">
        <div class="container">

            <?php if (!empty($msg)): ?>
                <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                    <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-danger text-center small mb-4 rounded-3 border-0 py-2">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> <?php echo htmlspecialchars($error_msg); ?>
                </div>
            <?php endif; ?>

            <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border h-100">
                        <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-qrcode text-danger me-2"></i> تسجيل الحضور (محاكاة الـ QR أو كود المخدوم)</h4>
                        <form action="attendance.php" method="POST">
                            <input type="hidden" name="record_attendance" value="1">
                            <input type="hidden" name="method" value="qr">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">أدخل كود المخدوم الخاص (مثال: MEM-101)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-barcode"></i></span>
                                    <input type="text" class="form-control" name="member_code" placeholder="أدخل الكود أو امسح الباركود..." required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">اختر الاجتماع</label>
                                <select class="form-select" name="meeting_id" required>
                                    <?php if ($meetings_list && mysqli_num_rows($meetings_list) > 0): ?>
                                        <?php while($m = mysqli_fetch_assoc($meetings_list)): ?>
                                            <option value="<?php echo (int)$m['id']; ?>"><?php echo htmlspecialchars($m['title']); ?> (<?php echo htmlspecialchars($m['meeting_date']); ?>)</option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">تاريخ الحضور</label>
                                <input type="date" class="form-control" name="attendance_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <button type="submit" class="btn-default btn-highlighted w-100 py-3 fs-6">تسجيل الحضور بالـ QR Simulation</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border h-100">
                        <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-user-check text-danger me-2"></i> التسجيل اليدوي عبر تحديد الاسم</h4>
                        <form action="attendance.php" method="POST">
                            <input type="hidden" name="record_attendance" value="1">
                            <input type="hidden" name="method" value="manual">

                            <div class="mb-3">
                                <label class="form-label fw-bold small">اختر المخدوم من القائمة</label>
                                <select class="form-select" name="member_code" required>
                                    <option value="">-- اختر المخدوم --</option>
                                    <?php if ($all_members_select && mysqli_num_rows($all_members_select) > 0): ?>
                                        <?php while($ms = mysqli_fetch_assoc($all_members_select)): ?>
                                            <option value="<?php echo htmlspecialchars($ms['code']); ?>"><?php echo htmlspecialchars($ms['full_name']); ?> (<?php echo htmlspecialchars($ms['code']); ?>)</option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">اختر الاجتماع</label>
                                <select class="form-select" name="meeting_id" required>
                                    <?php 
                                    mysqli_data_seek($meetings_list, 0);
                                    if ($meetings_list && mysqli_num_rows($meetings_list) > 0): 
                                    ?>
                                        <?php while($m = mysqli_fetch_assoc($meetings_list)): ?>
                                            <option value="<?php echo (int)$m['id']; ?>"><?php echo htmlspecialchars($m['title']); ?> (<?php echo htmlspecialchars($m['meeting_date']); ?>)</option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">تاريخ الحضور</label>
                                <input type="date" class="form-control" name="attendance_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <button type="submit" class="btn-default btn-highlighted w-100 py-3 fs-6">تسجيل الحضور يدويًا</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="bg-white p-4 rounded-4 shadow-sm border">
                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-clock-rotate-left text-danger me-2"></i> سجل الحضور الأخير</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                                    <th>كود المخدوم</th>
                                    <th>اسم المخدوم</th>
                                <?php endif; ?>
                                <th>الاجتماع</th>
                                <th>تاريخ الحضور</th>
                                <th>الوقت</th>
                                <th>طريقة التسجيل</th>
                                <th>الخادم المسجل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($att_logs && mysqli_num_rows($att_logs) > 0): ?>
                                <?php while($log = mysqli_fetch_assoc($att_logs)): ?>
                                    <tr>
                                        <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($log['member_code']); ?></span></td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($log['member_name']); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo htmlspecialchars($log['meeting_title']); ?></td>
                                        <td><?php echo htmlspecialchars($log['attendance_date']); ?></td>
                                        <td><?php echo htmlspecialchars($log['attendance_time']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $log['method'] === 'qr' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo $log['method'] === 'qr' ? 'QR Code' : 'يدوي'; ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?php echo htmlspecialchars($log['servant_name']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">لا توجد سجلات حضور حتى الآن.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

<?php require_once 'footer.php'; ?>
