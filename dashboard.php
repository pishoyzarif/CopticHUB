<?php
require_once 'auth.php';
check_login();

$user_id = (int)$_SESSION['user_id'];
$user_role = $_SESSION['role'];

$member_att_res = mysqli_query($conn, "SELECT COUNT(*) FROM attendance WHERE user_id = $user_id");
$member_att_count = mysqli_fetch_row($member_att_res)[0];

$meetings_res = mysqli_query($conn, "SELECT COUNT(*) FROM meetings");
$total_meetings = mysqli_fetch_row($meetings_res)[0];
$att_percentage = $total_meetings > 0 ? round(($member_att_count / $total_meetings) * 100) : 0;

$activities_res = mysqli_query($conn, "SELECT COUNT(*) FROM activities WHERE user_id = $user_id");
$member_activities_count = mysqli_fetch_row($activities_res)[0];

$user_talents_res = mysqli_query($conn, "SELECT COUNT(*) FROM user_talents WHERE user_id = $user_id");
$member_talents_count = mysqli_fetch_row($user_talents_res)[0];

$matching_opps_res = mysqli_query($conn, "SELECT COUNT(DISTINCT o.id) FROM opportunities o JOIN user_talents ut ON o.required_talent = ut.talent_code WHERE ut.user_id = $user_id AND o.status = 'open'");
$matching_opps_count = mysqli_fetch_row($matching_opps_res)[0];

$matching_opps = mysqli_query($conn, "SELECT o.*, u.full_name as servant_name FROM opportunities o JOIN user_talents ut ON o.required_talent = ut.talent_code JOIN users u ON o.servant_id = u.id WHERE ut.user_id = $user_id AND o.status = 'open' GROUP BY o.id ORDER BY o.id DESC LIMIT 4");

$user_activities = mysqli_query($conn, "SELECT * FROM activities WHERE user_id = $user_id ORDER BY id DESC LIMIT 5");

$total_members_res = mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role = 'member'");
$total_members = mysqli_fetch_row($total_members_res)[0];

$total_servers_res = mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role = 'server'");
$total_servers = mysqli_fetch_row($total_servers_res)[0];

$total_all_users_res = mysqli_query($conn, "SELECT COUNT(*) FROM users");
$total_all_users = mysqli_fetch_row($total_all_users_res)[0];

$total_artworks_res = mysqli_query($conn, "SELECT COUNT(*) FROM artworks");
$total_artworks = mysqli_fetch_row($total_artworks_res)[0];

$total_opps_res = mysqli_query($conn, "SELECT COUNT(*) FROM opportunities WHERE status = 'open'");
$total_opps = mysqli_fetch_row($total_opps_res)[0];

$total_interests_res = mysqli_query($conn, "SELECT COUNT(*) FROM opportunity_interests");
$total_interests = mysqli_fetch_row($total_interests_res)[0];

$total_library_res = mysqli_query($conn, "SELECT COUNT(*) FROM library");
$total_library = mysqli_fetch_row($total_library_res)[0];

$all_members_followup = mysqli_query($conn, "SELECT u.*, COUNT(a.id) as att_count FROM users u LEFT JOIN attendance a ON u.id = a.user_id WHERE u.role = 'member' GROUP BY u.id ORDER BY u.id DESC");

$recent_artworks = mysqli_query($conn, "SELECT a.*, u.full_name FROM artworks a JOIN users u ON a.user_id = u.id ORDER BY a.id DESC LIMIT 5");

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
                    <span class="badge bg-danger fs-6 px-3 py-2 mb-2">لوحة التحكم والخدمة</span>
                    <h1 class="text-white display-5 fw-bold mb-2">أهلاً بيك في المنارة، <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
                    <p class="text-white-50 fs-5 mb-0">مساحتك الخاصة لمتابعة الخدمة، استثمار المواهب، وتلبية الاحتياجات</p>
                </div>
                <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                    <a href="profile.php" class="btn-default btn-highlighted me-2"><i class="fa-solid fa-user-gear"></i> الملف الشخصي</a>
                    <a href="assistant.php" class="btn-default btn-border"><i class="fa-solid fa-robot"></i> مساعد المنارة</a>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-section bg-section py-5">
        <div class="container">

            <div class="bg-white p-3 rounded-4 shadow-sm mb-4 border">
                <style>
                    #dashboardTabs .nav-link { color: #6c757d; background: transparent; }
                    #dashboardTabs .nav-link:hover { color: var(--accent-color, #c0392b); background: rgba(192,57,43,0.07); }
                    #dashboardTabs .nav-link.active { background: var(--accent-color, #c0392b); color: #fff; }
                </style>
                <ul class="nav nav-pills nav-justified flex-column flex-sm-row gap-2" id="dashboardTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo ($user_role === 'member') ? 'active' : ''; ?> fw-bold py-3 fs-6 rounded-3" id="served-tab" data-bs-toggle="tab" data-bs-target="#served-panel" type="button" role="tab">لوحة المخدوم</button>
                    </li>
                    <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo ($user_role === 'server') ? 'active' : ''; ?> fw-bold py-3 fs-6 rounded-3" id="servant-tab" data-bs-toggle="tab" data-bs-target="#servant-panel" type="button" role="tab">لوحة الخادم</button>
                    </li>
                    <?php endif; ?>
                    <?php if ($user_role === 'admin'): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?php echo ($user_role === 'admin') ? 'active' : ''; ?> fw-bold py-3 fs-6 rounded-3" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin-panel" type="button" role="tab">لوحة المدير العام</button>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>


            <div class="tab-content" id="dashboardTabContent">

                <div class="tab-pane fade <?php echo ($user_role === 'member') ? 'show active' : ''; ?>" id="served-panel" role="tabpanel">
                    <div class="row g-4 mb-4">
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $att_percentage; ?>%</h3>
                                <span class="text-muted small">نسبة حضوري بالاجتماع</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $member_activities_count; ?></h3>
                                <span class="text-muted small">مشاركاتي وأنشطتي</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-lightbulb"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $member_talents_count; ?></h3>
                                <span class="text-muted small">مواهبي المسجلة</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $matching_opps_count; ?></h3>
                                <span class="text-muted small">فرص مناسبة لمهاراتي</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h4 class="fw-bold h5 mb-0 text-dark"><i class="fa-solid fa-sparkles text-danger me-2"></i> الفرص الخدمية المقترحة لمهاراتك</h4>
                                    <a href="opportunities.php" class="text-danger small fw-bold text-decoration-none">عرض الكل</a>
                                </div>

                                <?php if ($matching_opps && mysqli_num_rows($matching_opps) > 0): ?>
                                    <?php while($opp = mysqli_fetch_assoc($matching_opps)): ?>
                                        <div class="p-3 bg-light rounded-3 mb-3 border-start border-4 border-danger">
                                            <span class="badge bg-danger mb-1">مطابقة مهارة: <?php echo htmlspecialchars($opp['required_talent']); ?></span>
                                            <h5 class="fw-bold h6 mb-1"><?php echo htmlspecialchars($opp['title']); ?></h5>
                                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($opp['description']); ?></p>
                                            <a href="opportunities.php" class="btn-default btn-highlighted btn-sm">أنا مهتم بهذه الفرصة</a>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="p-3 bg-light rounded-3 text-center text-muted small">
                                        لا توجد فرص مطابقة لمواهبك المسجلة حالياً، يمكنك إضافة المزيد من المواهب صفحة المواهب.
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="bg-white p-4 rounded-4 shadow-sm border">
                                <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-route text-danger me-2"></i> رحلتي في المنارة والمحتوى المقترح</h4>
                                <div class="timeline-journey">
                                    <?php if ($user_activities && mysqli_num_rows($user_activities) > 0): ?>
                                        <?php while($act = mysqli_fetch_assoc($user_activities)): ?>
                                            <div class="timeline-item mb-3 p-3 bg-light rounded-3 border-start border-4 border-danger">
                                                <h6 class="fw-bold mb-1"><i class="fa-solid <?php echo htmlspecialchars($act['icon_class']); ?> me-2 text-danger"></i><?php echo htmlspecialchars($act['activity_title']); ?></h6>
                                                <small class="text-muted"><?php echo htmlspecialchars($act['created_at']); ?></small>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <p class="text-muted small">لا توجد أنشطة مسجلة حديثاً.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="bg-white p-4 rounded-4 shadow-sm border mb-4 text-center">
                                <img src="<?php echo htmlspecialchars($_SESSION['avatar']); ?>" alt="أنا" class="rounded-circle mb-3 border border-3 border-danger" style="width: 90px; height: 90px; object-fit: cover;">
                                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['full_name']); ?></h5>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill mb-2"><?php echo htmlspecialchars($_SESSION['stage']); ?></span>
                                <p class="text-muted small mb-0"><i class="fa-solid fa-qrcode text-danger me-1"></i> كود الخدمة: <?php echo htmlspecialchars($_SESSION['code']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($user_role === 'server' || $user_role === 'admin'): ?>
                <div class="tab-pane fade <?php echo ($user_role === 'server') ? 'show active' : ''; ?>" id="servant-panel" role="tabpanel">
                    <div class="row g-4 mb-4">
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_members; ?></h3>
                                <span class="text-muted small">إجمالي المخدومين بالمرحلة</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-clipboard-user"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $member_att_count; ?></h3>
                                <span class="text-muted small">حضور الاجتماعات</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-bullhorn"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_opps; ?></h3>
                                <span class="text-muted small">احتياجات الخدمة النشطة</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-user-check"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_interests; ?></h3>
                                <span class="text-muted small">المتقدمين للفرص الخدمية</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                        <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-chart-line text-danger me-2"></i> مؤشر متابعة المخدومين وتسجيل الحضور</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>كود المخدوم</th>
                                        <th>الاسم بالكامل</th>
                                        <th>المرحلة</th>
                                        <th>عدد مرات الحضور</th>
                                        <th>مؤشر المتابعة</th>
                                        <th>إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($all_members_followup && mysqli_num_rows($all_members_followup) > 0): ?>
                                        <?php while($m = mysqli_fetch_assoc($all_members_followup)): ?>
                                            <tr>
                                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($m['code']); ?></span></td>
                                                <td class="fw-bold"><?php echo htmlspecialchars($m['full_name']); ?></td>
                                                <td><?php echo htmlspecialchars($m['stage']); ?></td>
                                                <td><span class="fw-bold text-danger"><?php echo $m['att_count']; ?></span> اجتماع</td>
                                                <td>
                                                    <?php if ($m['att_count'] < 2): ?>
                                                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-triangle-exclamation me-1"></i> قد يحتاج هذا المخدوم إلى متابعة</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> مواظب على الحضور</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="attendance.php" class="btn btn-sm btn-outline-danger">تسجيل حضور</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center text-muted">لا يوجد مخدومين مسجلين.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($user_role === 'admin'): ?>
                <div class="tab-pane fade <?php echo ($user_role === 'admin') ? 'show active' : ''; ?>" id="admin-panel" role="tabpanel">
                    <div class="row g-4 mb-4">
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-users-gear"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_all_users; ?></h3>
                                <span class="text-muted small">إجمالي حسابات المنصة</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-user-shield"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_servers; ?></h3>
                                <span class="text-muted small">عدد الخدام والمشرفين</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-palette"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_artworks; ?></h3>
                                <span class="text-muted small">الأعمال الفنية المرفوعة</span>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="stat-box-card">
                                <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                                <h3 class="fw-bold mb-1"><?php echo $total_library; ?></h3>
                                <span class="text-muted small">محتويات المكتبة والسنكسار</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
                        <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-sliders text-danger me-2"></i> الإدارة العامة وإحصائيات النظام</h4>
                        <p class="text-muted">يمكنك إدارة كافة أقسام المنصة عبر روابط الخدمات بالملاحة وتحديث الجداول والبيانات مباشرة.</p>
                    </div>
                </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

<?php require_once 'footer.php'; ?>
