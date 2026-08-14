<?php
require_once 'auth.php';
check_guest();

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = mysqli_real_escape_string($conn, trim($_POST['identity'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!empty($identity) && !empty($password)) {
        $query = "SELECT * FROM users WHERE (username = '$identity' OR email = '$identity' OR code = '$identity') LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['avatar'] = $user['avatar'];
                $_SESSION['code'] = $user['code'];
                $_SESSION['stage'] = $user['stage'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
            }
        } else {
            $error_message = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    } else {
        $error_message = 'يرجى إدخال اسم المستخدم وكلمة المرور.';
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
                <h1 class="text-white display-5 fw-bold mb-2">تسجيل الدخول</h1>
                <p class="text-white-50 fs-5 mb-0">مرحبًا بك مجددًا في مساحتك الرقمية لخدمة الكنيسة القبطية الأرثوذكسية
                </p>
            </div>
        </div>
    </div>
</div>

<div class="login-section bg-section py-5">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3"
                            style="width: 70px; height: 70px; font-size: 28px;">
                            <i class="fa-solid fa-user-lock"></i>
                        </div>
                        <h3 class="fw-bold mb-1">تسجيل الدخول إلى حسابك</h3>
                        <p class="text-muted small">أدخل بياناتك للمتابعة في منصة المنارة</p>
                    </div>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center small mb-4 py-2 rounded-3 border-0">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="login_identity" class="form-label fw-bold small text-dark">البريد الإلكتروني أو
                                اسم المستخدم أو كود الخدمة</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i
                                        class="fa-solid fa-envelope"></i></span>
                                <input type="text" class="form-control border-start-0" id="login_identity"
                                    name="identity" placeholder="مثال: admin أو abanoub أو mina أو MEM-101" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="login_password" class="form-label fw-bold small text-dark">كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i
                                        class="fa-solid fa-lock"></i></span>
                                <input type="password" class="form-control border-start-0" id="login_password"
                                    name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="login_role" class="form-label fw-bold small text-dark">نوع الحساب</label>
                            <select class="form-select" id="login_role" name="role">
                                <option value="server">خادم في الكنيسة</option>
                                <option value="member">مخدوم / مشارك</option>
                                <option value="admin">مسؤول المنصة / خادم عام</option>
                            </select>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small text-muted" for="remember">تذكر بياناتي</label>
                            </div>
                            <a href="#" class="text-danger small fw-bold text-decoration-none">نسيت كلمة المرور؟</a>
                        </div>

                        <button type="submit" class="btn-default btn-highlighted w-100 py-3 fs-6">دخول إلى
                            المنصة</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted small mb-0">
                            ليس لديك حساب حتى الآن؟ <a href="register.php"
                                class="text-danger fw-bold text-decoration-none">إنشاء حساب جديد</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>