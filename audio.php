<?php
require_once 'auth.php';
check_login();

$search = mysqli_real_escape_string($conn, trim($_GET['q'] ?? ''));
$category = mysqli_real_escape_string($conn, trim($_GET['cat'] ?? ''));

$where_clauses = array();
if (!empty($search)) {
    $where_clauses[] = "(title LIKE '%$search%' OR description LIKE '%$search%' OR source_name LIKE '%$search%')";
}
if (!empty($category)) {
    $where_clauses[] = "category = '$category'";
}

$where_sql = "";
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$audio_res = mysqli_query($conn, "SELECT * FROM audio $where_sql ORDER BY id DESC");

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
                <h1 class="text-white display-5 fw-bold mb-2">المكتبة الصوتية والألحان القبطية</h1>
                <p class="text-white-50 fs-5 mb-0">ألحان التراث القبطي، التسبيحة الروحية، والترانيم الأرثوذكسية الأصيلة
                </p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="library.php" class="btn-default btn-highlighted"><i class="fa-solid fa-book-open me-1"></i>
                    مكتبة السنكسار والقراءات</a>
            </div>
        </div>
    </div>
</div>

<div class="audio-section bg-section py-5">
    <div class="container">

        <div class="bg-white p-3 rounded-4 shadow-sm border mb-4">
            <form action="audio.php" method="GET" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="ابحث في الألحان والتراجم والمصدر...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="cat">
                        <option value="">كل التصنيفات الصوتية</option>
                        <option value="hymns" <?php echo $category === 'hymns' ? 'selected' : ''; ?>>الألحان الكنسية
                        </option>
                        <option value="heritage" <?php echo $category === 'heritage' ? 'selected' : ''; ?>>التراث والتسبيح
                        </option>
                        <option value="songs" <?php echo $category === 'songs' ? 'selected' : ''; ?>>الترانيم الروحية
                        </option>
                        <option value="music" <?php echo $category === 'music' ? 'selected' : ''; ?>>الموسيقى القبطية
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-default btn-highlighted w-100 py-2 fs-6"><i
                            class="fa-solid fa-magnifying-glass"></i> بحث</button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            <?php if ($audio_res && mysqli_num_rows($audio_res) > 0): ?>
                <?php while ($aud = mysqli_fetch_assoc($audio_res)): ?>
                    <div class="col-lg-6">
                        <div class="bg-white p-4 rounded-4 shadow-sm border h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span
                                        class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill"><?php echo htmlspecialchars($aud['category']); ?></span>
                                    <small class="text-muted"><i class="fa-solid fa-clock me-1"></i>
                                        <?php echo htmlspecialchars($aud['duration']); ?></small>
                                </div>
                                <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($aud['title']); ?></h4>
                                <p class="text-muted small mb-3"><?php echo htmlspecialchars($aud['description']); ?></p>
                                <small class="text-muted d-block mb-3"><i class="fa-solid fa-user-gear text-danger me-1"></i>
                                    المصدر/الأداء: <?php echo htmlspecialchars($aud['source_name']); ?></small>
                            </div>

                            <div class="p-2 bg-light rounded-3 border mb-3">
                                <audio controls class="w-100">
                                    <source src="<?php echo htmlspecialchars($aud['audio_path']); ?>" type="audio/mpeg">
                                    متصفحك لا يدعم مشغل الصوتيات.
                                </audio>
                            </div>

                            <div class="text-start">
                                <a href="audio_view.php?id=<?php echo (int) $aud['id']; ?>"
                                    class="text-danger fw-bold small text-decoration-none">عرض تفاصيل المقطع <i
                                        class="fa-solid fa-arrow-left ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-music display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted">لا توجد تسجيلات صوتية مطابقة للبحث</h5>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>