<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($user_role === 'server' || $user_role === 'admin')) {
    if (isset($_POST['add_announcement'])) {
        $title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
        $content = mysqli_real_escape_string($conn, trim($_POST['content'] ?? ''));
        $target_role = mysqli_real_escape_string($conn, $_POST['target_role'] ?? 'all');
        $is_pinned = isset($_POST['is_pinned']) ? 1 : 0;

        if (!empty($title) && !empty($content)) {
            $ins_sql = "INSERT INTO announcements (title, content, target_role, publisher_id, is_pinned)
                        VALUES ('$title', '$content', '$target_role', $user_id, $is_pinned)";
            if (mysqli_query($conn, $ins_sql)) {
                $msg = 'تم نشر الإعلان بنجاح.';
            }
        }
    }

    if (isset($_POST['delete_announcement'])) {
        $ann_id = (int) $_POST['announcement_id'];
        mysqli_query($conn, "DELETE FROM announcements WHERE id = $ann_id");
        $msg = 'تم حذف الإعلان.';
    }
}

$role_filter = "WHERE target_role = 'all' OR target_role = '$user_role'";
if ($user_role === 'admin') {
    $role_filter = "";
}

$ann_res = mysqli_query($conn, "SELECT a.*, u.full_name as publisher_name FROM announcements a JOIN users u ON a.publisher_id = u.id $role_filter ORDER BY a.is_pinned DESC, a.id DESC");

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
                <h1 class="text-white display-5 fw-bold mb-2">آخر أخبار وإعلانات الخدمة</h1>
                <p class="text-white-50 fs-5 mb-0">التحديثات والفعاليات والرحلات والمواعيد الكنسية الهامة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="dashboard.php" class="btn-default btn-highlighted"><i class="fa-solid fa-gauge me-1"></i> لوحة
                    التحكم</a>
            </div>
        </div>
    </div>
</div>

<div class="announcements-section bg-section py-5">
    <div class="container">

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-5">
                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-bullhorn text-danger me-2"></i> إضافة إعلان جديد
                    (الخدام والمدراء)</h4>
                <form action="announcements.php" method="POST">
                    <input type="hidden" name="add_announcement" value="1">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">عنوان الإعلان</label>
                            <input type="text" class="form-control" name="title" placeholder="مثال: رحلة الخدمة السنوية..."
                                required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">الفئة المستهدفة</label>
                            <select class="form-select" name="target_role">
                                <option value="all">الجميع (all)</option>
                                <option value="member">المخدومين فقط (member)</option>
                                <option value="server">الخدام فقط (server)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">محتوى وتفاصيل الإعلان</label>
                            <textarea class="form-control" name="content" rows="4"
                                placeholder="اكتب تفاصيل الإعلان والمواعيد..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_pinned" id="pinnedCheck" value="1">
                                <label class="form-check-label small fw-bold" for="pinnedCheck">تثبيت الإعلان في أعلى
                                    الصفحة</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn-default btn-highlighted mt-3 py-2 px-4">نشر الإعلان</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if ($ann_res && mysqli_num_rows($ann_res) > 0): ?>
                <?php while ($ann = mysqli_fetch_assoc($ann_res)): ?>
                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border h-100 position-relative">
                            <?php if ($ann['is_pinned']): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-1"><i
                                        class="fa-solid fa-thumbtack me-1"></i> مثبت</span>
                            <?php endif; ?>

                            <span class="badge bg-secondary mb-2">مستهدف:
                                <?php echo htmlspecialchars($ann['target_role']); ?></span>
                            <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($ann['title']); ?></h4>
                            <p class="text-muted small mb-3" style="line-height: 1.8;">
                                <?php echo htmlspecialchars($ann['content']); ?></p>

                            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                <small class="text-muted"><i class="fa-solid fa-user-pen text-danger me-1"></i> بواسطة:
                                    <?php echo htmlspecialchars($ann['publisher_name']); ?></small>
                                <small class="text-muted"><i class="fa-solid fa-clock text-danger me-1"></i>
                                    <?php echo htmlspecialchars($ann['created_at']); ?></small>

                                <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                                    <form action="announcements.php" method="POST" class="d-inline ms-2">
                                        <input type="hidden" name="delete_announcement" value="1">
                                        <input type="hidden" name="announcement_id" value="<?php echo (int) $ann['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                class="fa-solid fa-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-bullhorn display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted">لا توجد إعلانات مسجلة حالياً</h5>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>