<?php
require_once 'auth.php';
check_guest();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));
    $church = mysqli_real_escape_string($conn, trim($_POST['church'] ?? ''));
    $meeting = mysqli_real_escape_string($conn, trim($_POST['meeting'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $selected_talents = $_POST['talents'] ?? array();

    if (empty($fullname) || empty($email) || empty($password)) {
        $error_message = 'يرجى تعبئة كافة الحقول المطلوبة.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'كلمتا المرور غير متطابقتين.';
    } elseif (strlen($password) < 6) {
        $error_message = 'كلمة المرور يجب أن لا تقل عن 6 أحرف.';
    } else {
        $username_base = strtolower(explode('@', $email)[0]);
        $username_base = preg_replace('/[^a-z0-9_]/', '', $username_base);
        if (empty($username_base)) {
            $username_base = 'user' . rand(100, 999);
        }

        $check_q = "SELECT id FROM users WHERE email = '$email' OR username = '$username_base' LIMIT 1";
        $check_res = mysqli_query($conn, $check_q);

        if ($check_res && mysqli_num_rows($check_res) > 0) {
            $username_base .= rand(10, 99);
        }

        $code = 'MEM-' . rand(100, 999);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = 'member';

        $insert_sql = "INSERT INTO users (code, full_name, username, email, password, role, stage, phone, church, meeting_name, avatar, points, level_name)
                       VALUES ('$code', '$fullname', '$username_base', '$email', '$hashed_password', '$role', 'مرحلة ثانوي', '$phone', '$church', '$meeting', 'images/pastor-1.jpg', 100, 'بداية الطريق')";

        if (mysqli_query($conn, $insert_sql)) {
            $new_user_id = mysqli_insert_id($conn);

            if (!empty($selected_talents) && is_array($selected_talents)) {
                foreach ($selected_talents as $t_code) {
                    $t_code_clean = mysqli_real_escape_string($conn, $t_code);
                    mysqli_query($conn, "INSERT IGNORE INTO user_talents (user_id, talent_code) VALUES ($new_user_id, '$t_code_clean')");
                }
            }

            mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($new_user_id, 'إنضمام حساب جديد إلى منصة المنارة', 'level', 'fa-user-plus')");

            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['full_name'] = $fullname;
            $_SESSION['username'] = $username_base;
            $_SESSION['role'] = $role;
            $_SESSION['avatar'] = 'images/pastor-1.jpg';
            $_SESSION['code'] = $code;
            $_SESSION['stage'] = 'مرحلة ثانوي';

            header("Location: dashboard.php");
            exit;
        } else {
            $error_message = 'حدث خطأ أثناء إنشاء الحساب، يرجى المحاولة لاحقًا.';
        }
    }
}

require_once 'header.php';
?>

<div class="page-header dark-section py-5"
    style="background: url('images/page-header-bg.jpg') no-repeat center center / cover;">
    <div class="container py-4" style="
    z-index: 100000000;
    position: relative;
    margin-top: 100px;
">
        <div class="row">
            <div class="col-lg-12 text-center">
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">منصة المنارة</span>
                <h1 class="text-white display-5 fw-bold mb-2">إنشاء حساب جديد</h1>
                <p class="text-white-50 fs-5 mb-0">شارِك بمواهبك واكتشف فرص الخدمة في الكنيسة القبطية الأرثوذكسية</p>
            </div>
        </div>
    </div>
</div>

<div class="register-section bg-section py-5">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3"
                            style="width: 70px; height: 70px; font-size: 28px;">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <h3 class="fw-bold mb-1">الانضمام إلى المنارة</h3>
                        <p class="text-muted small">قم بتعبئة البيانات التالية لإنشاء حسابك في المنصة</p>
                    </div>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center small mb-4 py-2 rounded-3 border-0">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <form action="register.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullname" class="form-label fw-bold small text-dark">الاسم بالكامل</label>
                                <input type="text" class="form-control" id="fullname" name="fullname"
                                    placeholder="مثال: يوسف ميخائيل" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold small text-dark">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="user@domain.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold small text-dark">رقم الموبايل</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="012XXXXXXXX"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label fw-bold small text-dark">صفة الحساب</label>
                                <select class="form-select" id="role" name="role" disabled>
                                    <option value="member" selected>مخدوم / مشارك بالأنشطة</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="church" class="form-label fw-bold small text-dark">الكنيسة /
                                    الإيبارشية</label>
                                <input type="text" class="form-control" id="church" name="church"
                                    placeholder="مثال: كنيسة الشهيد مارجرجس" required>
                            </div>
                            <div class="col-md-6">
                                <label for="meeting" class="form-label fw-bold small text-dark">الاجتماع الرئيسي</label>
                                <input type="text" class="form-control" id="meeting" name="meeting"
                                    placeholder="مثال: اجتماع ثانوي" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-dark mb-2">المواهب والمهارات التي تمتلكها
                                    (اختر ما يناسبك)</label>
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="design" id="t_design">
                                            <label class="form-check-label small" for="t_design">التصميم
                                                والجرافيك</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="video" id="t_video">
                                            <label class="form-check-label small" for="t_video">المونتاج
                                                والصوتيات</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="hymns" id="t_hymns">
                                            <label class="form-check-label small" for="t_hymns">الألحان والتسبيح</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="code" id="t_code">
                                            <label class="form-check-label small" for="t_code">البرمجة
                                                والتكنولوجيا</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="writing" id="t_writing">
                                            <label class="form-check-label small" for="t_writing">الكتابة
                                                والإعداد</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-check p-2 border rounded bg-light">
                                            <input class="form-check-input ms-1" type="checkbox" name="talents[]"
                                                value="org" id="t_org">
                                            <label class="form-check-label small" for="t_org">التنظيم والأنشطة</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="reg_password" class="form-label fw-bold small text-dark">كلمة المرور</label>
                                <input type="password" class="form-control" id="reg_password" name="password"
                                    placeholder="••••••••" required>
                            </div>
                            <div class="col-md-6">
                                <label for="reg_confirm" class="form-label fw-bold small text-dark">تأكيد كلمة
                                    المرور</label>
                                <input type="password" class="form-control" id="reg_confirm" name="confirm_password"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-default btn-highlighted w-100 py-3 fs-6 mt-4">إنشاء حسابي
                            والبدء</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted small mb-0">
                            لديك حساب بالفعل؟ <a href="login.php" class="text-danger fw-bold text-decoration-none">تسجيل
                                الدخول</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>