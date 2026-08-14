<?php
require_once 'auth.php';
check_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: 404.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM audio WHERE id = $id LIMIT 1");
$audio = mysqli_fetch_assoc($res);

if (!$audio) {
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
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2">المكتبة الصوتية</span>
                <h1 class="text-white display-5 fw-bold mb-2"><?php echo htmlspecialchars($audio['title']); ?></h1>
                <p class="text-white-50 fs-5 mb-0">المصدر: <?php echo htmlspecialchars($audio['source_name']); ?> |
                    المدة: <?php echo htmlspecialchars($audio['duration']); ?></p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="audio.php" class="btn-default btn-highlighted"><i class="fa-solid fa-arrow-right me-1"></i>
                    العودة للمكتبة الصوتية</a>
            </div>
        </div>
    </div>
</div>

<div class="audio-view-section bg-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-4"
                        style="width: 90px; height: 90px; font-size: 36px;">
                        <i class="fa-solid fa-headphones"></i>
                    </div>

                    <span
                        class="badge bg-danger px-3 py-2 fs-6 mb-3 d-inline-block"><?php echo htmlspecialchars($audio['category']); ?></span>
                    <h3 class="fw-bold mb-3 text-dark"><?php echo htmlspecialchars($audio['title']); ?></h3>

                    <div class="p-3 bg-light rounded-3 mb-4 text-start">
                        <h5 class="fw-bold h6 text-dark mb-2">نبذة وشرح المقطع الصوتي:</h5>
                        <p class="text-muted mb-0" style="line-height: 1.8;">
                            <?php echo nl2br(htmlspecialchars($audio['description'])); ?></p>
                    </div>

                    <div class="p-3 bg-light rounded-4 border mb-4">
                        <audio controls class="w-100">
                            <source src="<?php echo htmlspecialchars($audio['audio_path']); ?>" type="audio/mpeg">
                            متصفحك لا يدعم مشغل الصوتيات.
                        </audio>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>