<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_artwork'])) {
    $art_id = (int) $_POST['artwork_id'];
    if ($art_id > 0) {
        $check_own = mysqli_query($conn, "SELECT image_path FROM artworks WHERE id = $art_id AND user_id = $user_id LIMIT 1");
        if ($check_own && mysqli_num_rows($check_own) > 0) {
            $art_file = mysqli_fetch_assoc($check_own);
            if (!empty($art_file['image_path']) && file_exists($art_file['image_path'])) {
                @unlink($art_file['image_path']);
            }
            mysqli_query($conn, "DELETE FROM artworks WHERE id = $art_id AND user_id = $user_id");
            $msg = 'تم حذف العمل الفني بنجاح.';
        }
    }
}

$my_artworks = mysqli_query($conn, "SELECT * FROM artworks WHERE user_id = $user_id ORDER BY id DESC");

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
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">معرض المواهب</span>
                <h1 class="text-white display-5 fw-bold mb-2">معرض أعمالي الفنية المرفوعة</h1>
                <p class="text-white-50 fs-5 mb-0">إدارة ومتابعة تصويتات اللوحات والأعمال الخاصة بك</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="artworks.php" class="btn-default btn-highlighted me-2"><i class="fa-solid fa-plus me-1"></i>
                    رفع عمل جديد</a>
            </div>
        </div>
    </div>
</div>

<div class="my-artworks-section bg-section py-5">
    <div class="container">

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success text-center small mb-4 rounded-3 border-0 py-2">
                <i class="fa-solid fa-circle-check me-1"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if ($my_artworks && mysqli_num_rows($my_artworks) > 0): ?>
                <?php while ($art = mysqli_fetch_assoc($my_artworks)): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 shadow-sm border overflow-hidden h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($art['image_path']); ?>"
                                alt="<?php echo htmlspecialchars($art['title']); ?>" style="height: 220px; object-fit: cover;"
                                class="w-100">
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span
                                        class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill"><?php echo htmlspecialchars($art['category']); ?></span>
                                    <span class="badge bg-danger"><i class="fa-solid fa-heart me-1"></i>
                                        <?php echo (int) $art['votes_count']; ?> صوت</span>
                                </div>
                                <h4 class="fw-bold h5 mb-2 text-dark"><?php echo htmlspecialchars($art['title']); ?></h4>
                                <p class="text-muted small mb-3 flex-grow-1">
                                    <?php echo htmlspecialchars(mb_substr($art['description'], 0, 90)) . '...'; ?></p>

                                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                    <a href="artwork_view.php?id=<?php echo (int) $art['id']; ?>"
                                        class="btn btn-sm btn-outline-danger">معاينة</a>
                                    <form action="my_artworks.php" method="POST" class="d-inline">
                                        <input type="hidden" name="delete_artwork" value="1">
                                        <input type="hidden" name="artwork_id" value="<?php echo (int) $art['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger"><i
                                                class="fa-solid fa-trash me-1"></i> حذف العمل</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-images display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted mb-2">لم تقم برفع أعمال فنية بعد</h5>
                        <a href="artworks.php" class="btn-default btn-highlighted mt-3">رفع أول عمل فني لك الآن</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>