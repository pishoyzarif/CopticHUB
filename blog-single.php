<?php
require_once 'auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: blog.php");
    exit;
}

// Fetch current Pope
$stmt_res = mysqli_query($conn, "SELECT * FROM `jesus` WHERE id = $id LIMIT 1");
$pope = mysqli_fetch_assoc($stmt_res);

if (!$pope) {
    header("Location: blog.php");
    exit;
}

$pope_id = (int) $pope['id'];
$pope_name = htmlspecialchars($pope['name']);
$img_filename = trim($pope['img']);
$img_src = !empty($img_filename) ? "pope/" . htmlspecialchars($img_filename) : "pope/jesus.jpg";

// Fetch Previous & Next Pope for chronological navigation
$prev_res = mysqli_query($conn, "SELECT id, `name`, `img` FROM `jesus` WHERE id < $pope_id ORDER BY id DESC LIMIT 1");
$prev_pope = mysqli_fetch_assoc($prev_res);

$next_res = mysqli_query($conn, "SELECT id, `name`, `img` FROM `jesus` WHERE id > $pope_id ORDER BY id ASC LIMIT 1");
$next_pope = mysqli_fetch_assoc($next_res);

// Fetch 4 Related / Random popes for sidebar
$related_res = mysqli_query($conn, "SELECT id, `name`, `img`, LEFT(`desc`, 80) as snippet FROM `jesus` WHERE id != $pope_id ORDER BY RAND() LIMIT 4");

// Build sharing URLs
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$current_url = "$protocol://$host" . $_SERVER['REQUEST_URI'];
$site_base = "$protocol://$host" . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . "/";

$encoded_title = urlencode("سيرة " . $pope['name'] . " - بطاركة الكرازة المرقسية | منصة المنارة");
$encoded_url = urlencode($current_url);

$wa_share = "https://api.whatsapp.com/send?text=" . $encoded_title . "%20" . $encoded_url;
$fb_share = "https://www.facebook.com/sharer/sharer.php?u=" . $encoded_url;
$tg_share = "https://t.me/share/url?url=" . $encoded_url . "&text=" . $encoded_title;
$tw_share = "https://twitter.com/intent/tweet?text=" . $encoded_title . "&url=" . $encoded_url;

require_once 'header.php';
?>

<!-- Page Header Start -->
<div class="page-header dark-section py-5" style="background: linear-gradient(135deg, rgba(20,20,35,0.92), rgba(15,15,25,0.95)), url('images/page-header-bg.jpg') no-repeat center center / cover; border-bottom: 2px solid rgba(192, 57, 43, 0.3);">
    <div class="container py-4" style="z-index: 10; position: relative; margin-top: 70px;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="blog.php" class="text-white-50 text-decoration-none">بطاركة الكرازة المرقسية</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $pope_name; ?></li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm">
                        <i class="fa-solid fa-crown me-1"></i> البطريرك رقم #<?php echo $pope_id; ?>
                    </span>
                    <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill border border-light border-opacity-25">
                        الكرازة المرقسية
                    </span>
                </div>
                <h1 class="text-white display-5 fw-bold mb-0"><?php echo $pope_name; ?></h1>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <a href="blog.php" class="btn btn-outline-light rounded-pill px-4 py-2">
                    <i class="fa-solid fa-arrow-right me-1"></i> كل سير البطاركة
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Single Pope Detail Section -->
<div class="page-single-post py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            
            <!-- Main Content Column -->
            <div class="col-lg-8">
                <article class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4">
                    
                    <!-- Portrait & Header Card -->
                    <div class="row align-items-center g-4 mb-4 pb-4 border-bottom">
                        <div class="col-md-5 text-center">
                            <div class="pope-portrait-wrapper p-2 bg-dark rounded-4 shadow-sm position-relative overflow-hidden" style="max-width: 280px; margin: 0 auto;">
                                <img src="<?php echo $img_src; ?>" 
                                     alt="<?php echo $pope_name; ?>" 
                                     class="img-fluid rounded-3 w-100" 
                                     onerror="this.onerror=null; this.src='pope/jesus.jpg';"
                                     style="max-height: 340px; object-fit: contain; background: #1a1a24;">
                            </div>
                        </div>

                        <div class="col-md-7">
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold mb-2">
                                <i class="fa-solid fa-church me-1"></i> الكنيسة القبطية الأرثوذكسية
                            </span>
                            <h2 class="h3 fw-bold text-dark mb-3"><?php echo $pope_name; ?></h2>
                            <p class="text-muted small mb-4" style="line-height: 1.8;">
                                سيرة مباركة من تاريخ آباء الكنيسة القبطية الأرثوذكسية، الذين حفظوا الإيمان المستقيم وسلّموا الوديعة المقدسة عبر الأجيال.
                            </p>

                            <!-- Social Share Bar (Top) -->
                            <div class="p-3 bg-light rounded-4 border">
                                <div class="small fw-bold text-dark mb-2 d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-share-nodes text-danger"></i> شارك السيرة:
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?php echo $wa_share; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 d-flex align-items-center gap-1" title="مشاركة عبر واتساب">
                                        <i class="fa-brands fa-whatsapp"></i> <span class="d-none d-sm-inline">واتساب</span>
                                    </a>
                                    <a href="<?php echo $fb_share; ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 d-flex align-items-center gap-1" title="مشاركة عبر فيسبوك">
                                        <i class="fa-brands fa-facebook-f"></i> <span class="d-none d-sm-inline">فيسبوك</span>
                                    </a>
                                    <a href="<?php echo $tg_share; ?>" target="_blank" class="btn btn-sm btn-info text-white rounded-pill px-3 d-flex align-items-center gap-1" title="مشاركة عبر تيليجرام">
                                        <i class="fa-brands fa-telegram"></i> <span class="d-none d-sm-inline">تيليجرام</span>
                                    </a>
                                    <a href="<?php echo $tw_share; ?>" target="_blank" class="btn btn-sm btn-dark rounded-pill px-3 d-flex align-items-center gap-1" title="مشاركة عبر X">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-copy-link d-flex align-items-center gap-1" data-url="<?php echo $current_url; ?>" title="نسخ رابط الصفحة">
                                        <i class="fa-regular fa-copy"></i> <span class="d-none d-sm-inline">نسخ الرابط</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Biography Narrative Content -->
                    <div class="pope-bio-content mt-4">
                        <h3 class="h5 fw-bold text-danger mb-4 pb-2 border-bottom d-inline-block">
                            <i class="fa-solid fa-book-bible me-2"></i> تفاصيل السيرة والتاريخ الكنسي:
                        </h3>

                        <div class="bio-text text-dark" style="font-size: 1.12rem; line-height: 2.2; text-align: justify;">
                            <?php
                            $desc_text = html_entity_decode($pope['desc'], ENT_QUOTES, 'UTF-8');
                            
                            // Split by multiple newlines into paragraphs
                            $paragraphs = preg_split('/\r\n\r\n|\n\n|\r\r/', trim($desc_text));
                            
                            foreach ($paragraphs as $para) {
                                $para = trim($para);
                                if (empty($para)) continue;

                                // Check if paragraph is a title or quote
                                if (mb_strlen($para, 'UTF-8') < 90 && (str_contains($para, 'نياحة') || str_contains($para, 'استشهاد') || str_contains($para, 'تذكار') || str_contains($para, 'البابا'))) {
                                    echo '<div class="alert alert-secondary border-start border-4 border-danger bg-light p-3 rounded-3 my-3 fw-bold text-dark">';
                                    echo '<i class="fa-solid fa-cross text-danger me-2"></i> ' . nl2br(htmlspecialchars($para));
                                    echo '</div>';
                                } elseif (str_contains($para, 'صلاته تكون معنا') || str_contains($para, 'بركة صلاته') || str_contains($para, 'ولربنا المجد')) {
                                    echo '<div class="p-3 my-3 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 text-danger fw-bold text-center">';
                                    echo '✨ ' . htmlspecialchars($para) . ' ✨';
                                    echo '</div>';
                                } else {
                                    echo '<p class="mb-3">' . nl2br(htmlspecialchars($para)) . '</p>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Social Share Bar (Bottom) -->
                    <div class="pt-4 mt-5 border-top">
                        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 bg-light p-3 rounded-4">
                            <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="fa-solid fa-heart text-danger"></i> انشر السيرة ونال بركتها:
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?php echo $wa_share; ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 d-flex align-items-center gap-1">
                                    <i class="fa-brands fa-whatsapp"></i> واتساب
                                </a>
                                <a href="<?php echo $fb_share; ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 d-flex align-items-center gap-1">
                                    <i class="fa-brands fa-facebook-f"></i> فيسبوك
                                </a>
                                <a href="<?php echo $tg_share; ?>" target="_blank" class="btn btn-sm btn-info text-white rounded-pill px-3 d-flex align-items-center gap-1">
                                    <i class="fa-brands fa-telegram"></i> تيليجرام
                                </a>
                                <a href="<?php echo $tw_share; ?>" target="_blank" class="btn btn-sm btn-dark rounded-pill px-3 d-flex align-items-center gap-1">
                                    <i class="fa-brands fa-x-twitter"></i> X
                                </a>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 btn-copy-link d-flex align-items-center gap-1" data-url="<?php echo $current_url; ?>">
                                    <i class="fa-regular fa-copy"></i> نسخ الرابط
                                </button>
                                <button onclick="window.print();" class="btn btn-sm btn-outline-dark rounded-pill px-3 d-flex align-items-center gap-1" title="طباعة السيرة">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                            </div>
                        </div>
                    </div>

                </article>

                <!-- Chronological Navigation (Prev & Next Pope) -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <?php if ($prev_pope): ?>
                            <a href="blog-single.php?id=<?php echo $prev_pope['id']; ?>" class="card h-100 p-3 text-decoration-none bg-white rounded-4 border shadow-sm transition-all hover-nav-card">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-light text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                        <i class="fa-solid fa-arrow-right fs-5"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <small class="text-muted d-block mb-1">البطريرك السابق #<?php echo $prev_pope['id']; ?></small>
                                        <h6 class="fw-bold text-dark mb-0 text-truncate"><?php echo htmlspecialchars($prev_pope['name']); ?></h6>
                                    </div>
                                </div>
                            </a>
                        <?php else: ?>
                            <div class="card h-100 p-3 bg-white rounded-4 border text-muted opacity-50">
                                <small>بداية التاريخ الكنسي</small>
                                <div class="fw-bold">القديس مارمرقس الرسول</div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <?php if ($next_pope): ?>
                            <a href="blog-single.php?id=<?php echo $next_pope['id']; ?>" class="card h-100 p-3 text-decoration-none bg-white rounded-4 border shadow-sm transition-all hover-nav-card text-start">
                                <div class="d-flex align-items-center justify-content-between gap-3">
                                    <div class="overflow-hidden">
                                        <small class="text-muted d-block mb-1">البطريرك التالي #<?php echo $next_pope['id']; ?></small>
                                        <h6 class="fw-bold text-dark mb-0 text-truncate"><?php echo htmlspecialchars($next_pope['name']); ?></h6>
                                    </div>
                                    <div class="rounded-circle bg-light text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                        <i class="fa-solid fa-arrow-left fs-5"></i>
                                    </div>
                                </div>
                            </a>
                        <?php else: ?>
                            <div class="card h-100 p-3 bg-white rounded-4 border text-muted opacity-50 text-start">
                                <small>آخر البطاركة في السلسلة</small>
                                <div class="fw-bold">أطال الله حياة قداسة البابا</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4">
                <aside class="d-flex flex-column gap-4">
                    
                    <!-- Search Widget -->
                    <div class="bg-white p-4 rounded-4 shadow-sm border">
                        <h4 class="h6 fw-bold text-dark mb-3">
                            <i class="fa-solid fa-magnifying-glass text-danger me-1"></i> ابحث في سير البطاركة
                        </h4>
                        <form action="blog.php" method="GET">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control" placeholder="اسم البطريرك أو كلمة...">
                                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <!-- Suggested Popes Widget -->
                    <div class="bg-white p-4 rounded-4 shadow-sm border">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h4 class="h6 fw-bold text-dark mb-0">
                                <i class="fa-solid fa-book-open text-danger me-1"></i> سير بطاركة آخرين
                            </h4>
                            <a href="blog.php" class="small text-danger text-decoration-none">عرض الكل</a>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <?php while ($related = mysqli_fetch_assoc($related_res)): 
                                $r_id = (int) $related['id'];
                                $r_name = htmlspecialchars($related['name']);
                                $r_img = !empty(trim($related['img'])) ? "pope/" . htmlspecialchars(trim($related['img'])) : "pope/jesus.jpg";
                            ?>
                            <a href="blog-single.php?id=<?php echo $r_id; ?>" class="d-flex align-items-center gap-3 text-decoration-none p-2 rounded-3 hover-bg-light transition-all">
                                <img src="<?php echo $r_img; ?>" 
                                     alt="<?php echo $r_name; ?>" 
                                     class="rounded-3 flex-shrink-0 bg-dark object-fit-cover"
                                     onerror="this.onerror=null; this.src='pope/jesus.jpg';"
                                     style="width: 55px; height: 55px;">
                                <div class="overflow-hidden">
                                    <span class="badge bg-light text-secondary border fs-8 mb-1">#<?php echo $r_id; ?></span>
                                    <h6 class="text-dark small fw-bold mb-0 text-truncate"><?php echo $r_name; ?></h6>
                                </div>
                            </a>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <!-- Quick Links Box -->
                    <div class="bg-danger bg-opacity-10 p-4 rounded-4 border border-danger border-opacity-25">
                        <div class="d-flex align-items-center gap-2 mb-2 text-danger">
                            <i class="fa-solid fa-robot fs-4"></i>
                            <h5 class="h6 fw-bold mb-0">مساعد المنارة الذكي</h5>
                        </div>
                        <p class="small text-muted mb-3">
                            هل تريد التعمق في عصر البطريرك وأهم المعالم الكنسية واللاهوتية في زمانه؟ اسأل مساعد المنارة الآن!
                        </p>
                        <a href="assistant.php" class="btn btn-danger btn-sm w-100 rounded-pill fw-semibold">
                            <i class="fa-solid fa-comments me-1"></i> فتح مساعد المنارة
                        </a>
                    </div>

                </aside>
            </div>

        </div>
    </div>
</div>

<!-- Copy Link Toast Notification -->
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index: 1090;">
    <div id="copyToast" class="toast align-items-center text-white bg-dark border-0 rounded-4 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex p-2">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check text-success fs-5"></i>
                <span>تم نسخ رابط السيرة بنجاح!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<style>
.hover-nav-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-nav-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}
.hover-bg-light:hover {
    background-color: #f8f9fa;
}
.fs-7 { font-size: 0.82rem; }
.fs-8 { font-size: 0.72rem; }
@media print {
    .main-header, .page-header, .main-footer, .sidebar, aside, .btn, .breadcrumb, .toast {
        display: none !important;
    }
    body {
        background: #fff !important;
    }
    article {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toastEl = document.getElementById('copyToast');
    var toast = new bootstrap.Toast(toastEl, { delay: 2500 });

    document.querySelectorAll('.btn-copy-link').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var url = this.getAttribute('data-url');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function() {
                    toast.show();
                });
            } else {
                var temp = document.createElement('input');
                document.body.appendChild(temp);
                temp.value = url;
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                toast.show();
            }
        });
    });
});
</script>

<?php require_once 'footer.php'; ?>