<?php
require_once 'auth.php';
check_login();

$search = mysqli_real_escape_string($conn, trim($_GET['q'] ?? ''));
$category = mysqli_real_escape_string($conn, trim($_GET['cat'] ?? ''));

$where_clauses = array();
if (!empty($search)) {
    $where_clauses[] = "(title LIKE '%$search%' OR content LIKE '%$search%' OR author_name LIKE '%$search%')";
}
if (!empty($category)) {
    $where_clauses[] = "category = '$category'";
}

$where_sql = "";
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$lib_res = mysqli_query($conn, "SELECT * FROM library $where_sql ORDER BY id DESC");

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
                <h1 class="text-white display-5 fw-bold mb-2">مكتبة المنارة والسنكسار والتراث</h1>
                <p class="text-white-50 fs-5 mb-0">سير البطاركة والقديسين ومقالات القراءة والسنكسار القبطي اليومي</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="audio.php" class="btn-default btn-highlighted"><i class="fa-solid fa-music me-1"></i> المكتبة
                    الصوتية والألحان</a>
            </div>
        </div>
    </div>
</div>

<div class="library-section bg-section py-5">
    <div class="container">

        <div class="bg-white p-3 rounded-4 shadow-sm border mb-4">
            <form action="library.php" method="GET" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="ابحث في سير البطاركة أو القديسين أو الكاتب...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="cat">
                        <option value="">كل التصنيفات</option>
                        <option value="patriarchs" <?php echo $category === 'patriarchs' ? 'selected' : ''; ?>>سير
                            البطاركة</option>
                        <option value="saints" <?php echo $category === 'saints' ? 'selected' : ''; ?>>سير القديسين
                        </option>
                        <option value="synaxarium" <?php echo $category === 'synaxarium' ? 'selected' : ''; ?>>السنكسار
                            القبطي</option>
                        <option value="articles" <?php echo $category === 'articles' ? 'selected' : ''; ?>>المقالات
                            الروحية</option>
                        <option value="spiritual" <?php echo $category === 'spiritual' ? 'selected' : ''; ?>>كتابات روحية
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
            <?php if ($lib_res && mysqli_num_rows($lib_res) > 0): ?>
                <?php while ($item = mysqli_fetch_assoc($lib_res)): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 shadow-sm border overflow-hidden h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($item['image_path'] ?? 'images/blog-1.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($item['title']); ?>" style="height: 220px; object-fit: cover;"
                                class="w-100">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <span
                                    class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill mb-2 align-self-start"><?php echo htmlspecialchars($item['category']); ?></span>
                                <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($item['title']); ?></h4>
                                <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                                    <?php echo htmlspecialchars(mb_substr(strip_tags($item['content']), 0, 110)) . '...'; ?>
                                </p>
                                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                    <small class="text-muted"><i class="fa-solid fa-pen-nib text-danger me-1"></i>
                                        <?php echo htmlspecialchars($item['author_name']); ?></small>
                                    <a href="library_view.php?id=<?php echo (int) $item['id']; ?>"
                                        class="text-danger fw-bold small text-decoration-none">قراءة المزيد <i
                                            class="fa-solid fa-arrow-left ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-book-open display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted mb-2">لم يتم العثور على محتوى مطابقة للبحث</h5>
                        <p class="text-muted small">حاول تصفح قسم آخر أو البحث بكلمات مختلفة.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>