<?php
require_once 'auth.php';
check_login();

$profile_user_id = (int) $_SESSION['user_id'];

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $requested_id = (int) $_GET['id'];
    check_ownership($requested_id);
    $profile_user_id = $requested_id;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    if ($profile_user_id !== (int) $_SESSION['user_id'] && $_SESSION['role'] !== 'admin') {
        die("Unauthorized modification.");
    }

    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
    $church = mysqli_real_escape_string($conn, trim($_POST['church'] ?? ''));
    $meeting_name = mysqli_real_escape_string($conn, trim($_POST['meeting_name'] ?? ''));

    if (!empty($full_name)) {
        $update_sql = "UPDATE users SET full_name = '$full_name', phone = '$phone', church = '$church', meeting_name = '$meeting_name' WHERE id = $profile_user_id";
        if (mysqli_query($conn, $update_sql)) {
            if ($profile_user_id === (int) $_SESSION['user_id']) {
                $_SESSION['full_name'] = $full_name;
            }
            $msg = 'تم تحديث البيانات بنجاح.';
        }
    }
}

$u_res = mysqli_query($conn, "SELECT * FROM users WHERE id = $profile_user_id LIMIT 1");
$user_data = mysqli_fetch_assoc($u_res);

if (!$user_data) {
    header("Location: dashboard.php");
    exit;
}

$talents_res = mysqli_query($conn, "SELECT t.talent_name FROM user_talents ut JOIN talents t ON ut.talent_code = t.talent_code WHERE ut.user_id = $profile_user_id");

$badges_res = mysqli_query($conn, "SELECT b.* FROM user_badges ub JOIN badges b ON ub.badge_id = b.id WHERE ub.user_id = $profile_user_id");

$att_res = mysqli_query($conn, "SELECT COUNT(*) FROM attendance WHERE user_id = $profile_user_id");
$att_count = mysqli_fetch_row($att_res)[0];

$art_res = mysqli_query($conn, "SELECT COUNT(*) FROM artworks WHERE user_id = $profile_user_id");
$art_count = mysqli_fetch_row($art_res)[0];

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
                <h1 class="text-white display-5 fw-bold mb-2">الملف الشخصي والخدمي</h1>
                <p class="text-white-50 fs-5 mb-0">إدارة معلوماتك ومواهبك المسجلة في منصة المنارة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="dashboard.php" class="btn-default btn-highlighted"><i class="fa-solid fa-arrow-right me-1"></i>
                    لوحة التحكم</a>
                <a href="settings.php" class="btn-default btn-border me-2"><i class="fa-solid fa-gear me-1"></i>
                    الإعدادات</a>
            </div>
        </div>
    </div>
</div>
<div class="profile-section bg-section py-5">
    <div class="container">

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bg-white p-4 rounded-4 shadow-sm text-center border">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="<?php echo htmlspecialchars($user_data['avatar']); ?>" alt="الصورة الشخصية"
                            class="rounded-circle border border-4 border-danger"
                            style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    <h4 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($user_data['full_name']); ?></h4>
                    <span
                        class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill mb-2"><?php echo htmlspecialchars($user_data['stage']); ?>
                        (<?php echo htmlspecialchars($user_data['role']); ?>)</span>
                    <p class="text-muted small mb-3"><i class="fa-solid fa-church text-danger me-1"></i>
                        <?php echo htmlspecialchars($user_data['church'] ?? 'كنيسة الشهيد مارجرجس'); ?></p>

                    <div class="p-3 bg-light rounded-3 mb-3 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">كود الخدمة:</span>
                            <strong class="small text-dark"><?php echo htmlspecialchars($user_data['code']); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">رقم الموبايل:</span>
                            <strong
                                class="small text-dark"><?php echo htmlspecialchars($user_data['phone'] ?? 'غير محدد'); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">النقاط والمشاركة:</span>
                            <strong class="small text-danger fw-bold"><?php echo (int) $user_data['points']; ?>
                                نقطة</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">الدرجة التقديرية:</span>
                            <strong
                                class="small text-dark"><?php echo htmlspecialchars($user_data['level_name']); ?></strong>
                        </div>
                    </div>

                    <h6 class="fw-bold text-start mb-2 text-dark fs-6"><i
                            class="fa-solid fa-lightbulb text-danger me-1"></i> المواهب المسجلة:</h6>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php if ($talents_res && mysqli_num_rows($talents_res) > 0): ?>
                            <?php while ($t = mysqli_fetch_assoc($talents_res)): ?>
                                <span
                                    class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-3"><?php echo htmlspecialchars($t['talent_name']); ?></span>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <span class="text-muted small">لم يتم تسجيل مواهب بعد.</span>
                        <?php endif; ?>
                    </div>

                    <h6 class="fw-bold text-start mb-2 text-dark fs-6"><i
                            class="fa-solid fa-medal text-danger me-1"></i> الأوسمة والشارات:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($badges_res && mysqli_num_rows($badges_res) > 0): ?>
                            <?php while ($b = mysqli_fetch_assoc($badges_res)): ?>
                                <span class="badge bg-secondary px-3 py-2 rounded-3"><i
                                        class="fa-solid <?php echo htmlspecialchars($b['badge_icon']); ?> me-1"></i>
                                    <?php echo htmlspecialchars($b['badge_name']); ?></span>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <span class="text-muted small">لا توجد أوسمة حاليًا.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-4">
                    <h4 class="fw-bold h5 mb-4 text-dark"><i class="fa-solid fa-pen-to-square text-danger me-2"></i>
                        تعديل البيانات الشخصية</h4>

                    <form action="profile.php<?php echo isset($_GET['id']) ? '?id=' . (int) $_GET['id'] : ''; ?>"
                        method="POST">
                        <input type="hidden" name="update_profile" value="1">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">الاسم بالكامل</label>
                                <input type="text" class="form-control" name="full_name"
                                    value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">رقم الموبايل</label>
                                <input type="text" class="form-control" name="phone"
                                    value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">الكنيسة / الإيبارشية</label>
                                <input type="text" class="form-control" name="church"
                                    value="<?php echo htmlspecialchars($user_data['church'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">الاجتماع الرئيسي</label>
                                <input type="text" class="form-control" name="meeting_name"
                                    value="<?php echo htmlspecialchars($user_data['meeting_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">اسم المستخدم (غير قابل
                                    للتعديل)</label>
                                <input type="text" class="form-control bg-light"
                                    value="<?php echo htmlspecialchars($user_data['username']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-muted">الصفة / الدور (غير قابل
                                    للتعديل)</label>
                                <input type="text" class="form-control bg-light"
                                    value="<?php echo htmlspecialchars($user_data['role']); ?>" readonly>
                            </div>
                        </div>
                        <button type="submit" class="btn-default btn-highlighted mt-4 py-2 px-4">حفظ التغييرات</button>
                    </form>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border text-center">
                            <h2 class="display-6 fw-bold text-danger mb-1"><?php echo $att_count; ?></h2>
                            <span class="text-muted small">مرات حضور الاجتماعات المسجلة</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border text-center">
                            <h2 class="display-6 fw-bold text-danger mb-1"><?php echo $art_count; ?></h2>
                            <span class="text-muted small">أعمال فنية مرفوعة بالمعرض</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>