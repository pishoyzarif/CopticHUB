<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_talent'])) {
        $talent_code = mysqli_real_escape_string($conn, trim($_POST['talent_code'] ?? ''));
        $notes = mysqli_real_escape_string($conn, trim($_POST['notes'] ?? ''));
        if (!empty($talent_code)) {
            mysqli_query($conn, "INSERT IGNORE INTO user_talents (user_id, talent_code, notes) VALUES ($user_id, '$talent_code', '$notes')");
            mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($user_id, 'إضافة موهبة جديدة إلى الملف الشخصي', 'badge', 'fa-lightbulb')");
            $msg = 'تمت إضافة الموهبة بنجاح.';
        }
    }

    if (isset($_POST['remove_talent'])) {
        $talent_code = mysqli_real_escape_string($conn, trim($_POST['talent_code'] ?? ''));
        if (!empty($talent_code)) {
            mysqli_query($conn, "DELETE FROM user_talents WHERE user_id = $user_id AND talent_code = '$talent_code'");
            $msg = 'تم إزالة الموهبة.';
        }
    }
}

$all_talents = mysqli_query($conn, "SELECT * FROM talents ORDER BY id ASC");

$my_talents_res = mysqli_query($conn, "SELECT ut.*, t.talent_name FROM user_talents ut JOIN talents t ON ut.talent_code = t.talent_code WHERE ut.user_id = $user_id");

$members_talents = mysqli_query($conn, "SELECT u.full_name, u.code, t.talent_name, ut.notes FROM user_talents ut JOIN users u ON ut.user_id = u.id JOIN talents t ON ut.talent_code = t.talent_code ORDER BY u.id DESC");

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
                <h1 class="text-white display-5 fw-bold mb-2">مواهب المنارة واستثمار الطاقات</h1>
                <p class="text-white-50 fs-5 mb-0">مساحة لاكتشاف مواهب الشباب وتوظيفها لبناء الكنيسة والخدمة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="opportunities.php" class="btn-default btn-highlighted"><i
                        class="fa-solid fa-hand-holding-heart me-1"></i> استكشاف احتياجات الخدمة</a>
            </div>
        </div>
    </div>
</div>

<div class="talents-section bg-section py-5">
    <div class="container">

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border h-100">
                    <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-plus-circle text-danger me-2"></i>
                        إمكانية إضافة موهبة جديدة</h4>
                    <form action="talents.php" method="POST">
                        <input type="hidden" name="add_talent" value="1">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">اختر الموهبة أو المهارة</label>
                            <select class="form-select" name="talent_code" required>
                                <option value="">-- اختر من القائمة --</option>
                                <?php if ($all_talents && mysqli_num_rows($all_talents) > 0): ?>
                                    <?php while ($t = mysqli_fetch_assoc($all_talents)): ?>
                                        <option value="<?php echo htmlspecialchars($t['talent_code']); ?>">
                                            <?php echo htmlspecialchars($t['talent_name']); ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">تفاصيل أو ملاحظات إضافية</label>
                            <input type="text" class="form-control" name="notes"
                                placeholder="مثال: خبرة سنتين في تصميم الفوتوشوب أو الألحان">
                        </div>
                        <button type="submit" class="btn-default btn-highlighted w-100 py-2">تسجيل الموهبة في
                            حسابي</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border h-100">
                    <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-star text-danger me-2"></i> مواهبي
                        المسجلة حالياً</h4>
                    <div class="list-group">
                        <?php if ($my_talents_res && mysqli_num_rows($my_talents_res) > 0): ?>
                            <?php while ($my_t = mysqli_fetch_assoc($my_talents_res)): ?>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center p-3 mb-2 rounded-3 border">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($my_t['talent_name']); ?>
                                        </h6>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($my_t['notes'] ?? 'لا توجد ملاحظات'); ?></small>
                                    </div>
                                    <form action="talents.php" method="POST" class="d-inline">
                                        <input type="hidden" name="remove_talent" value="1">
                                        <input type="hidden" name="talent_code"
                                            value="<?php echo htmlspecialchars($my_t['talent_code']); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                class="fa-solid fa-trash"></i> إزالة</button>
                                    </form>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-muted small">لم تقم بإضافة مواهب بعد. يمكنك الاختيار من النموذج الجانبي.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($_SESSION['role'] === 'server' || $_SESSION['role'] === 'admin'): ?>
            <div class="bg-white p-4 rounded-4 shadow-sm border">
                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-list-check text-danger me-2"></i> قائمة مواهب
                    المخدومين بالخدمة (رؤية الخادم)</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>الكود</th>
                                <th>اسم المخدوم</th>
                                <th>الموهبة</th>
                                <th>التفاصيل والملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($members_talents && mysqli_num_rows($members_talents) > 0): ?>
                                <?php while ($mt = mysqli_fetch_assoc($members_talents)): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($mt['code']); ?></span>
                                        </td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($mt['full_name']); ?></td>
                                        <td><span
                                                class="badge bg-danger bg-opacity-10 text-danger"><?php echo htmlspecialchars($mt['talent_name']); ?></span>
                                        </td>
                                        <td class="text-muted small"><?php echo htmlspecialchars($mt['notes'] ?? '-'); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">لا توجد مواهب مسجلة حتى الآن.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'footer.php'; ?>