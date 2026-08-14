<?php
require_once 'auth.php';
check_login();

$user_id = (int) $_SESSION['user_id'];
$msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_artwork'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title'] ?? ''));
    $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
    $category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));

    if (empty($title) || empty($description) || empty($category)) {
        $error_msg = 'يرجى تعبئة كافة حقول العمل الفني.';
    } elseif (!isset($_FILES['artwork_image']) || $_FILES['artwork_image']['error'] !== UPLOAD_ERR_OK) {
        $error_msg = 'يرجى اختيار صورة للعمل الفني.';
    } else {
        $file = $_FILES['artwork_image'];
        $allowed_exts = array('jpg', 'jpeg', 'png', 'webp');
        $allowed_mimes = array('image/jpeg', 'image/png', 'image/webp');

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($ext, $allowed_exts) || !in_array($mime, $allowed_mimes)) {
            $error_msg = 'نوع الملف غير مسموح به، يرجى رفع صورة بصيغة JPG أو PNG أو WEBP فقط.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $error_msg = 'حجم الصورة كبير جداً، الحد الأقصى 5 ميجابايت.';
        } else {
            $filename = 'art_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $target_path = 'uploads/artworks/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                $db_img_path = mysqli_real_escape_string($conn, $target_path);
                $ins_sql = "INSERT INTO artworks (user_id, title, description, category, image_path, votes_count, status)
                            VALUES ($user_id, '$title', '$description', '$category', '$db_img_path', 0, 'active')";
                if (mysqli_query($conn, $ins_sql)) {
                    mysqli_query($conn, "INSERT INTO activities (user_id, activity_title, activity_type, icon_class) VALUES ($user_id, 'رفع عمل فني جديد بمعرض المواهب', 'artwork', 'fa-palette')");
                    $msg = 'تم رفع عملك الفني ونشره بنجاح بمعرض المواهب!';
                } else {
                    $error_msg = 'حدث خطأ في قاعدة البيانات عند حفظ العمل الفني.';
                }
            } else {
                $error_msg = 'فشل نقل الملف المرفوع إلى الخادم.';
            }
        }
    }
}

$category_filter = mysqli_real_escape_string($conn, trim($_GET['cat'] ?? ''));
$where_sql = "";
if (!empty($category_filter)) {
    $where_sql = "WHERE a.category = '$category_filter'";
}

$artworks_res = mysqli_query($conn, "SELECT a.*, u.full_name as author_name FROM artworks a JOIN users u ON a.user_id = u.id $where_sql ORDER BY a.id DESC");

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
                <h1 class="text-white display-5 fw-bold mb-2">معرض الأعمال الفنية والإبداعية</h1>
                <p class="text-white-50 fs-5 mb-0">لوحات فنية، أيقونات قبطية، وأشعار من إبداع مخدومي وخدام المنارة</p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="my_artworks.php" class="btn-default btn-highlighted me-2"><i
                        class="fa-solid fa-images me-1"></i> أعمالي الفنية</a>
            </div>
        </div>
    </div>
</div>

<div class="artworks-section bg-section py-5">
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

        <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border mb-5">
            <h4 class="fw-bold h5 mb-3 text-dark"><i class="fa-solid fa-upload text-danger me-2"></i> رفع عمل فني جديد
                في المعرض</h4>
            <form action="artworks.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="upload_artwork" value="1">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">عنوان العمل الفني</label>
                        <input type="text" class="form-control" name="title"
                            placeholder="مثال: لوحة البابا كيرلس السادس" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">التصنيف الفني</label>
                        <select class="form-select" name="category" required>
                            <option value="رسم تشكيلي">رسم تشكيلي</option>
                            <option value="أيقونات قبطية">أيقونات قبطية</option>
                            <option value="أشعار قبطية">أشعار قبطية</option>
                            <option value="تصميم جرافيك">تصميم جرافيك</option>
                            <option value="أشغال يدوية">أشغال يدوية</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">وصف العمل الفني</label>
                        <textarea class="form-control" name="description" rows="3"
                            placeholder="اكتب نبذة عن الفكرة والخامات المستخدمة..." required></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">الصورة أو الملف المرئي (JPG, PNG, WEBP)</label>
                        <input type="file" class="form-control" name="artwork_image"
                            accept="image/jpeg,image/png,image/webp" required>
                    </div>
                </div>
                <button type="submit" class="btn-default btn-highlighted mt-3 py-2 px-4">رفع ونشر العمل الفني</button>
            </form>
        </div>

        <div class="row g-4">
            <?php if ($artworks_res && mysqli_num_rows($artworks_res) > 0): ?>
                <?php while ($art = mysqli_fetch_assoc($artworks_res)): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="bg-white rounded-4 shadow-sm border overflow-hidden h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($art['image_path']); ?>"
                                alt="<?php echo htmlspecialchars($art['title']); ?>" style="height: 240px; object-fit: cover;"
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
                                    <small class="text-muted"><i class="fa-solid fa-user me-1 text-danger"></i>
                                        <?php echo htmlspecialchars($art['author_name']); ?></small>
                                    <a href="artwork_view.php?id=<?php echo (int) $art['id']; ?>"
                                        class="btn btn-sm btn-outline-danger">التفاصيل والتصويت</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm border">
                        <i class="fa-solid fa-palette display-4 text-muted mb-3"></i>
                        <h5 class="fw-bold text-muted">لا توجد أعمال فنية مرفوعة حالياً</h5>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'footer.php'; ?>