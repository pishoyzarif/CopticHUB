<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: 404.php");
    exit;
}

$res = mysqli_query($conn, "SELECT a.*, u.full_name as author_name FROM artworks a JOIN users u ON a.user_id = u.id WHERE a.id = $id LIMIT 1");
$artwork = mysqli_fetch_assoc($res);

if (!$artwork) {
    header("Location: 404.php");
    exit;
}

$is_owner = ((int)$artwork['user_id'] === $user_id);
$voted_check = mysqli_query($conn, "SELECT id FROM artwork_votes WHERE artwork_id = $id AND user_id = $user_id LIMIT 1");
$has_voted = (mysqli_num_rows($voted_check) > 0);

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
                <h1 class="text-white display-5 fw-bold mb-2"><?php echo htmlspecialchars($artwork['title']); ?></h1>
                <p class="text-white-50 fs-5 mb-0">بواسطة المخدوم/الخادم:
                    <?php echo htmlspecialchars($artwork['author_name']); ?> | قسم
                    <?php echo htmlspecialchars($artwork['category']); ?></p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="artworks.php" class="btn-default btn-highlighted"><i class="fa-solid fa-arrow-right me-1"></i>
                    العودة للمعرض</a>
            </div>
        </div>
    </div>
</div>

<div class="artwork-view-section bg-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border text-center">
                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>"
                        alt="<?php echo htmlspecialchars($artwork['title']); ?>" class="img-fluid rounded-4 mb-4 w-100"
                        style="max-height: 550px; object-fit: cover;">

                    <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
                        <span class="badge bg-danger fs-6 px-3 py-2">إجمالي التصويتات:
                            <?php echo (int) $artwork['votes_count']; ?> صوت</span>
                        <?php if (isset($_GET['vote_error']) && $_GET['vote_error'] === 'own'): ?>
                            <div class="alert alert-warning px-3 py-2 mb-0">لا يمكنك التصويت لعملك الخاص.</div>
                        <?php elseif ($is_owner): ?>
                            <button class="btn btn-secondary btn-lg px-4" disabled><i class="fa-solid fa-lock me-1"></i> لا يمكنك التصويت لعملك الخاص</button>
                        <?php elseif ($has_voted): ?>
                            <button class="btn btn-secondary btn-lg px-4" disabled><i class="fa-solid fa-check me-1"></i> تم
                                تسجيل تصويتك بنجاح لهذا العمل</button>
                        <?php else: ?>
                            <form action="artwork_vote.php" method="POST" class="d-inline">
                                <input type="hidden" name="artwork_id" value="<?php echo (int) $artwork['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-lg px-4"><i
                                        class="fa-solid fa-heart me-1"></i> تصويت للعمل (مره واحدة لكل مستخدم)</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="p-4 bg-light rounded-3 text-start mb-4">
                        <h4 class="fw-bold h5 text-dark mb-2">تفاصيل ونبذة عن العمل:</h4>
                        <p class="text-muted lead mb-0" style="line-height: 1.8;">
                            <?php echo nl2br(htmlspecialchars($artwork['description'])); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>