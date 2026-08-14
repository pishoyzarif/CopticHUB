<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'];

if ($user_role === 'server' || $user_role === 'admin') {
    $my_opps = mysqli_query($conn, "SELECT o.*, t.talent_name, (SELECT COUNT(*) FROM opportunity_interests oi WHERE oi.opportunity_id = o.id) as interests_count FROM opportunities o LEFT JOIN talents t ON o.required_talent = t.talent_code WHERE o.servant_id = $user_id ORDER BY o.id DESC");
} else {
    $my_opps = mysqli_query($conn, "SELECT o.*, t.talent_name, u.full_name as servant_name FROM opportunity_interests oi JOIN opportunities o ON oi.opportunity_id = o.id JOIN users u ON o.servant_id = u.id LEFT JOIN talents t ON o.required_talent = t.talent_code WHERE oi.user_id = $user_id ORDER BY o.id DESC");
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
                <h1 class="text-white display-5 fw-bold mb-2">فرصتي واهتماماتي الخدمية</h1>
                <p class="text-white-50 fs-5 mb-0">متابعة الفرص الخدمية التي تقدمت لها أو قمت بنشرها لمتابعة الخدمة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="opportunities.php" class="btn-default btn-highlighted"><i
                        class="fa-solid fa-arrow-right me-1"></i> استكشاف الفرص العامة</a>
            </div>
        </div>
    </div>
</div>

<div class="my-opportunities-section bg-section py-5">
    <div class="container">
        <div class="row g-4">
            <?php if ($my_opps && mysqli_num_rows($my_opps) > 0): ?>
                <?php while ($opp = mysqli_fetch_assoc($my_opps)): ?>
                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span
                                    class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill"><?php echo htmlspecialchars($opp['talent_name'] ?? $opp['required_talent']); ?></span>
                                <span
                                    class="badge <?php echo $opp['status'] === 'open' ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $opp['status'] === 'open' ? 'نشطة' : 'مغلقة'; ?></span>
                            </div>
                            <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($opp['title']); ?></h4>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($opp['description']); ?></p>

                            <div class="p-3 bg-light rounded-3 text-start border-start border-4 border-danger">
                                <?php if (isset($opp['servant_name'])): ?>
                                    <small class="text-muted d-block"><i class="fa-solid fa-user-tie text-danger me-1"></i> الخادم
                                        المسؤول: <?php echo htmlspecialchars($opp['servant_name']); ?></small>
                                <?php else: ?>
                                    <small class="text-muted d-block"><i class="fa-solid fa-users text-danger me-1"></i> المهتمين
                                        بالفرص المرفوعة: <?php echo (int) $opp['interests_count']; ?> شخص</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-list-check display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted mb-2">لم تقم بالتقديم أو نشر أية فرص خدمية حتى الآن</h5>
                        <a href="opportunities.php" class="btn-default btn-highlighted mt-3">استكشاف الفرص الخدمية الآن</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>