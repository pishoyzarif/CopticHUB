<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['express_interest'])) {
        $opp_id = (int) $_POST['opportunity_id'];
        if ($opp_id > 0) {
            $check_i = mysqli_query($conn, "SELECT id FROM opportunity_interests WHERE opportunity_id = $opp_id AND user_id = $user_id LIMIT 1");
            if (mysqli_num_rows($check_i) > 0) {
                $error_msg = 'لقد قمت بالتسجيل واكتمال اهتمامك بهذه الفرصة مسبقاً.';
            } else {
                if (mysqli_query($conn, "INSERT IGNORE INTO opportunity_interests (opportunity_id, user_id) VALUES ($opp_id, $user_id)")) {
                    mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($user_id, 'التسجيل والاهتمام بفرصة خدمية جديدة', 'contest', 'fa-hand-holding-heart')");
                    $msg = 'تم تسجيل اهتمامك بالفرصة الخدمية بنجاح! وسيتواصل معك الخادم المسؤول.';
                }
            }
        }
    }

    if (isset($_POST['add_opportunity']) && ($user_role === 'server' || $user_role === 'admin')) {
        $title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
        $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
        $required_talent = mysqli_real_escape_string($conn, trim($_POST['required_talent'] ?? ''));

        if (!empty($title) && !empty($description) && !empty($required_talent)) {
            if (mysqli_query($conn, "INSERT INTO opportunities (title, description, required_talent, servant_id, status) VALUES ('$title', '$description', '$required_talent', $user_id, 'open')")) {
                $msg = 'تم إضافة الاحتياج الخدمي بنجاح.';
            }
        } else {
            $error_msg = 'يرجى تعبئة جميع الحقول لطلب الخدمة.';
        }
    }

    if (isset($_POST['close_opportunity']) && ($user_role === 'server' || $user_role === 'admin')) {
        $opp_id = (int) $_POST['opportunity_id'];
        mysqli_query($conn, "UPDATE opportunities SET status = 'closed' WHERE id = $opp_id");
        $msg = 'تم إغلاق الاحتياج الخدمي.';
    }
}

$search = mysqli_real_escape_string($conn, trim($_GET['q'] ?? ''));
$filter_sql = "WHERE 1=1";
if (!empty($search)) {
    $filter_sql .= " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
}

$opps_res = mysqli_query($conn, "SELECT o.*, u.full_name as servant_name, t.talent_name, (SELECT COUNT(*) FROM opportunity_interests oi WHERE oi.opportunity_id = o.id) as interests_count FROM opportunities o JOIN users u ON o.servant_id = u.id LEFT JOIN talents t ON o.required_talent = t.talent_code $filter_sql ORDER BY o.id DESC");

$my_user_talents_res = mysqli_query($conn, "SELECT talent_code FROM user_talents WHERE user_id = $user_id");
$my_user_talents = array();
while ($row = mysqli_fetch_assoc($my_user_talents_res)) {
    $my_user_talents[] = $row['talent_code'];
}

$my_interests_res = mysqli_query($conn, "SELECT opportunity_id FROM opportunity_interests WHERE user_id = $user_id");
$my_interests = array();
while ($row = mysqli_fetch_assoc($my_interests_res)) {
    $my_interests[] = (int) $row['opportunity_id'];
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
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">منصة المنارة</span>
                <h1 class="text-white display-5 fw-bold mb-2">احتياجات الخدمة والفرص التشاركية</h1>
                <p class="text-white-50 fs-5 mb-0">اعرض موهبتك واخدم كنيستك في الفرص المتاحة باجتماعات اللجان والمراحل
                </p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="my_opportunities.php" class="btn-default btn-highlighted me-2"><i
                        class="fa-solid fa-list-check me-1"></i> فرطي واهتماماتي</a>
            </div>
        </div>
    </div>
</div>

<div class="opportunities-section bg-section py-5">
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
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-5">
                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-square-plus text-danger me-2"></i> إضافة احتياج
                    خدمي جديد (الخدام والمدراء)</h4>
                <form action="opportunities.php" method="POST">
                    <input type="hidden" name="add_opportunity" value="1">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">عنوان الاحتياج الخدمي</label>
                            <input type="text" class="form-control" name="title" placeholder="مثال: تصميم بنرات مؤتمر الصيف"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">المهارة أو الموهبة المطلوبة</label>
                            <select class="form-select" name="required_talent" required>
                                <option value="">-- اختر الموهبة --</option>
                                <option value="design">التصميم والجرافيك (design)</option>
                                <option value="video">المونتاج والصوتيات (video)</option>
                                <option value="hymns">الألحان والتسبيح (hymns)</option>
                                <option value="code">البرمجة والتكنولوجيا (code)</option>
                                <option value="writing">الكتابة والإعداد (writing)</option>
                                <option value="org">التنظيم والأنشطة (org)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">تفاصيل الوصف والمهام المطلوب تنفيذها</label>
                            <textarea class="form-control" name="description" rows="3"
                                placeholder="اكتب التفاصيل والمتطلبات والمواعيد..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn-default btn-highlighted mt-3 py-2 px-4">نشر الفرصة الخدمية</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="bg-white p-3 rounded-4 shadow-sm border mb-4">
            <form action="opportunities.php" method="GET" class="d-flex gap-2">
                <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="ابحث في الفرص الخدمية واحتياجات الخدمة...">
                <button type="submit" class="btn-default btn-highlighted py-2 px-4 fs-6"><i
                        class="fa-solid fa-magnifying-glass"></i> بحث</button>
            </form>
        </div>

        <div class="row g-4">
            <?php if ($opps_res && mysqli_num_rows($opps_res) > 0): ?>
                <?php while ($opp = mysqli_fetch_assoc($opps_res)): ?>
                    <?php
                    $is_matching = in_array($opp['required_talent'], $my_user_talents);
                    $has_interested = in_array((int) $opp['id'], $my_interests);
                    ?>
                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border h-100 position-relative">
                            <?php if ($is_matching): ?>
                                <div class="alert alert-success py-1 px-3 mb-3 small fw-bold rounded-pill d-inline-block">
                                    <i class="fa-solid fa-sparkles me-1"></i> هذه الفرصة قد تكون مناسبة لمهاراتك.
                                </div>
                            <?php endif; ?>

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span
                                    class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"><?php echo htmlspecialchars($opp['talent_name'] ?? $opp['required_talent']); ?></span>
                                <span
                                    class="badge <?php echo $opp['status'] === 'open' ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $opp['status'] === 'open' ? 'نشطة' : 'مغلقة'; ?></span>
                            </div>

                            <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($opp['title']); ?></h4>
                            <p class="text-muted small mb-3" style="line-height: 1.7;">
                                <?php echo htmlspecialchars($opp['description']); ?></p>

                            <div class="p-3 bg-light rounded-3 mb-3 text-start border-start border-4 border-danger">
                                <small class="text-muted d-block mb-1"><i class="fa-solid fa-user-tie text-danger me-1"></i>
                                    الخادم المسؤول: <?php echo htmlspecialchars($opp['servant_name']); ?></small>
                                <small class="text-muted d-block"><i class="fa-solid fa-users text-danger me-1"></i> المتقدمين
                                    المهتمين: <?php echo (int) $opp['interests_count']; ?> شخص</small>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                <?php if ($opp['status'] === 'open'): ?>
                                    <?php if ($has_interested): ?>
                                        <button class="btn btn-secondary btn-sm" disabled><i class="fa-solid fa-check me-1"></i> تم
                                            تسجيل اهتمامك</button>
                                    <?php else: ?>
                                        <form action="opportunities.php" method="POST" class="d-inline">
                                            <input type="hidden" name="express_interest" value="1">
                                            <input type="hidden" name="opportunity_id" value="<?php echo (int) $opp['id']; ?>">
                                            <button type="submit" class="btn-default btn-highlighted btn-sm">أنا مهتم بهذه
                                                الفرصة</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>الفرصة مغلقة</button>
                                <?php endif; ?>

                                <?php if (($user_role === 'server' || $user_role === 'admin') && $opp['status'] === 'open'): ?>
                                    <form action="opportunities.php" method="POST" class="d-inline">
                                        <input type="hidden" name="close_opportunity" value="1">
                                        <input type="hidden" name="opportunity_id" value="<?php echo (int) $opp['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">إغلاق الفرصة</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-hand-holding-heart display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted mb-2">لا توجد فرص خدمية متاحة حالياً</h5>
                        <p class="text-muted small">يمكنك البحث بكلمات أخرى أو متابعة التحديثات القادمة من أمانة الخدمة.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>