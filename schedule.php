<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($user_role === 'server' || $user_role === 'admin')) {
    if (isset($_POST['add_schedule'])) {
        $day_name = mysqli_real_escape_string($conn, trim($_POST['day_name'] ?? ''));
        $service_date = mysqli_real_escape_string($conn, trim($_POST['service_date'] ?? ''));
        $service_title = mysqli_real_escape_string($conn, trim($_POST['service_title'] ?? ''));
        $service_time = mysqli_real_escape_string($conn, trim($_POST['service_time'] ?? ''));
        $responsibility = mysqli_real_escape_string($conn, trim($_POST['responsibility'] ?? ''));
        $notes = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ''));

        if (!empty($day_name) && !empty($service_title) && !empty($service_time)) {
            $ins_sql = "INSERT INTO weekly_schedule (day_name, service_date, service_title, service_time, servant_id, responsibility, notes, created_by)
                        VALUES ('$day_name', '$service_date', '$service_title', '$service_time', $user_id, '$responsibility', '$notes', $user_id)";
            if (mysqli_query($conn, $ins_sql)) {
                $msg = 'تم إضافة الموعد إلى جدول الخدمة بنجاح.';
            }
        }
    }

    if (isset($_POST['delete_schedule'])) {
        $sched_id = (int) $_POST['schedule_id'];
        mysqli_query($conn, "DELETE FROM weekly_schedule WHERE id = $sched_id");
        $msg = 'تم حذف الموعد من الجدول.';
    }
}

$schedule_res = mysqli_query($conn, "SELECT ws.*, u.full_name as servant_name FROM weekly_schedule ws JOIN users u ON ws.servant_id = u.id ORDER BY ws.service_date ASC, ws.id ASC");

require_once 'header.php';
?>

<div class="page-header dark-section py-5"
    style="background: url('images/page-header-bg.jpg') no-repeat center center / cover;">
    <div class="container py-4" style="
    z-index: 100000000;
    position: relative;
    margin-top: 100px;
">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">منصة المنارة</span>
                <h1 class="text-white display-5 fw-bold mb-2">جدول الخدمة والاجتماعات الأسبوعية</h1>
                <p class="text-white-50 fs-5 mb-0">مواعيد الاجتماعات والافتفاد والورش الروحية بالمرحلة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="dashboard.php" class="btn-default btn-highlighted"><i class="fa-solid fa-gauge me-1"></i> لوحة
                    التحكم</a>
            </div>
        </div>
    </div>
</div>

<div class="schedule-section bg-section py-5">
    <div class="container">

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-5">
                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-calendar-plus text-danger me-2"></i> إضافة موعد
                    جديد في جدول الخدمة (الخدام والمدراء)</h4>
                <form action="schedule.php" method="POST">
                    <input type="hidden" name="add_schedule" value="1">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">اليوم</label>
                            <input type="text" class="form-control" name="day_name" placeholder="مثال: الجمعة" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">التاريخ</label>
                            <input type="date" class="form-control" name="service_date" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">الوقت</label>
                            <input type="text" class="form-control" name="service_time" placeholder="مثال: 06:00 م"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">اسم الخدمة أو الاجتماع</label>
                            <input type="text" class="form-control" name="service_title" placeholder="مثال: دراسة كتاب مقدس"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">الخادم المسؤول / المسؤولية</label>
                            <input type="text" class="form-control" name="responsibility"
                                placeholder="مثال: الخادم أبانوب - تحضير الكلمة" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">ملاحظات إضافية</label>
                            <input type="text" class="form-control" name="notes"
                                placeholder="تفاصيل الخدمة أو قراءة الإصحاحات...">
                        </div>
                    </div>
                    <button type="submit" class="btn-default btn-highlighted mt-3 py-2 px-4">نشر الموعد في الجدول</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="bg-white p-4 rounded-4 shadow-sm border">
            <h4 class="fw-bold h5 mb-4 text-dark"><i class="fa-solid fa-calendar-days text-danger me-2"></i> جدول
                المواعيد والخدمات المسجلة</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>اليوم والتاريخ</th>
                            <th>اسم الخدمة</th>
                            <th>التوقيت</th>
                            <th>الخادم المسؤول والمسؤولية</th>
                            <th>ملاحظات</th>
                            <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                                <th>إجراء</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($schedule_res && mysqli_num_rows($schedule_res) > 0): ?>
                            <?php while ($s = mysqli_fetch_assoc($schedule_res)): ?>
                                <tr>
                                    <td>
                                        <span
                                            class="fw-bold text-danger d-block"><?php echo htmlspecialchars($s['day_name']); ?></span>
                                        <small class="text-muted"><?php echo htmlspecialchars($s['service_date']); ?></small>
                                    </td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($s['service_title']); ?></td>
                                    <td><span
                                            class="badge bg-danger bg-opacity-10 text-danger px-3 py-2"><?php echo htmlspecialchars($s['service_time']); ?></span>
                                    </td>
                                    <td class="text-muted small"><?php echo htmlspecialchars($s['responsibility']); ?></td>
                                    <td class="text-muted small"><?php echo htmlspecialchars($s['notes'] ?? '-'); ?></td>
                                    <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                                        <td>
                                            <form action="schedule.php" method="POST" class="d-inline">
                                                <input type="hidden" name="delete_schedule" value="1">
                                                <input type="hidden" name="schedule_id" value="<?php echo (int) $s['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">لا توجد مواعيد مسجلة حاليًا.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>