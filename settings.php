<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_info'])) {
        $fullname = mysqli_real_escape_string($conn, trim($_POST['full_name'] ?? ''));
        $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));

        if (!empty($fullname)) {
            if (mysqli_query($conn, "UPDATE users SET full_name = '$fullname', phone = '$phone' WHERE id = $user_id")) {
                $_SESSION['full_name'] = $fullname;
                $success_msg = 'تم تحديث البيانات الأساسية بنجاح.';
            } else {
                $error_msg = 'حدث خطأ أثناء تحديث البيانات.';
            }
        }
    }

    if (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        if (empty($old_pass) || empty($new_pass)) {
            $error_msg = 'يرجى إدخال كلمة المرور القديمة والجديدة.';
        } elseif ($new_pass !== $confirm_pass) {
            $error_msg = 'كلمة المرور الجديدة وتأكيدها غير متطابقين.';
        } elseif (strlen($new_pass) < 6) {
            $error_msg = 'كلمة المرور الجديدة يجب أن لا تقل عن 6 أحرف.';
        } else {
            $res = mysqli_query($conn, "SELECT password FROM users WHERE id = $user_id LIMIT 1");
            $u = mysqli_fetch_assoc($res);

            if ($u && password_verify($old_pass, $u['password'])) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                if (mysqli_query($conn, "UPDATE users SET password = '$new_hash' WHERE id = $user_id")) {
                    $success_msg = 'تم تغيير كلمة المرور بنجاح.';
                } else {
                    $error_msg = 'حدث خطأ أثناء تحديث كلمة المرور.';
                }
            } else {
                $error_msg = 'كلمة المرور الحالية غير صحيحة.';
            }
        }
    }
}

$u_res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
$user_data = mysqli_fetch_assoc($u_res);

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
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">إعدادات الحساب</span>
                <h1 class="text-white display-5 fw-bold mb-2">إعدادات الحساب والأمان</h1>
                <p class="text-white-50 fs-5 mb-0">تحديث كلمة المرور والمعلومات الشخصية لضمان أمان حسابك</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="profile.php" class="btn-default btn-highlighted"><i class="fa-solid fa-user me-1"></i> الملف
                    الشخصي</a>
            </div>
        </div>
    </div>
</div>

<div class="settings-section bg-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">

                    <?php if (!empty($error_msg)): ?>
                        <div class="alert alert-danger text-center small mb-4 py-2 rounded-3 border-0">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                            <?php echo htmlspecialchars($error_msg); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success_msg)): ?>
                        <div class="alert alert-success text-center small mb-4 py-2 rounded-3 border-0">
                            <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($success_msg); ?>
                        </div>
                    <?php endif; ?>

                    <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-user-pen text-danger me-2"></i>
                        المعلومات الأساسية</h4>
                    <form action="settings.php" method="POST" class="mb-5 border-bottom pb-4">
                        <input type="hidden" name="update_info" value="1">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">الاسم بالكامل</label>
                            <input type="text" class="form-control" name="full_name"
                                value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">رقم الموبايل</label>
                            <input type="text" class="form-control" name="phone"
                                value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                        </div>
                        <button type="submit" class="btn-default btn-highlighted py-2 px-4">تحديث المعلومات</button>
                    </form>

                    <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-key text-danger me-2"></i> تغيير كلمة
                        المرور</h4>
                    <form action="settings.php" method="POST">
                        <input type="hidden" name="change_password" value="1">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">كلمة المرور الحالية</label>
                            <input type="password" class="form-control" name="old_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn-default btn-highlighted py-2 px-4">تحديث كلمة المرور</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>