<?php
require_once 'auth.php';
check_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: 404.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM library WHERE id = $id LIMIT 1");
$article = mysqli_fetch_assoc($res);

if (!$article) {
    header("Location: 404.php");
    exit;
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
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">مكتبة المنارة</span>
                <h1 class="text-white display-5 fw-bold mb-2"><?php echo htmlspecialchars($article['title']); ?></h1>
                <p class="text-white-50 fs-5 mb-0">المصدر: <?php echo htmlspecialchars($article['author_name']); ?> |
                    التصنيف: <?php echo htmlspecialchars($article['category']); ?></p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="library.php" class="btn-default btn-highlighted"><i class="fa-solid fa-arrow-right me-1"></i>
                    العودة للمكتبة</a>
            </div>
        </div>
    </div>
</div>

<div class="library-view-section bg-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                    <?php if (!empty($article['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($article['image_path']); ?>"
                            alt="<?php echo htmlspecialchars($article['title']); ?>" class="img-fluid rounded-4 mb-4 w-100"
                            style="max-height: 450px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                        <span
                            class="badge bg-danger px-3 py-2 fs-6"><?php echo htmlspecialchars($article['category']); ?></span>
                        <small class="text-muted"><i class="fa-solid fa-clock me-1"></i> تاربخ النشر:
                            <?php echo htmlspecialchars($article['created_at']); ?></small>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4 text-start">
                        <h4 class="fw-bold h5 text-dark mb-3">تفاصيل الموضوع وسيرة القديس:</h4>
                        <p class="text-dark lead mb-0" style="line-height: 2.0; font-size: 1.15rem;">
                            <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>