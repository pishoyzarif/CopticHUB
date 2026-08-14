<?php
require_once 'auth.php';

$search = mysqli_real_escape_string($conn, trim($_GET['q'] ?? ''));
$sort = isset($_GET['sort']) && strtolower($_GET['sort']) === 'desc' ? 'DESC' : 'ASC';

$where_clauses = array();
if (!empty($search)) {
    $where_clauses[] = "(`name` LIKE '%$search%' OR `desc` LIKE '%$search%')";
}

$where_sql = "";
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM `jesus` $where_sql");
$count_row = mysqli_fetch_assoc($count_query);
$total_items = (int) ($count_row['total'] ?? 0);

$per_page = 12;
$total_pages = max(1, ceil($total_items / $per_page));
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $total_pages) $page = $total_pages;
$offset = ($page - 1) * $per_page;

$popes_res = mysqli_query($conn, "SELECT id, `name`, `desc`, `img` FROM `jesus` $where_sql ORDER BY id $sort LIMIT $offset, $per_page");

$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$site_base = "$protocol://$host" . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . "/";

require_once 'header.php';
?>

<div class="page-header dark-section py-5" style="background: linear-gradient(135deg, rgba(20,20,35,0.92), rgba(15,15,25,0.95)), url('images/page-header-bg.jpg') no-repeat center center / cover; border-bottom: 2px solid rgba(192, 57, 43, 0.3);">
    <div class="container py-4" style="z-index: 10; position: relative; margin-top: 70px;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-danger fs-6 px-3 py-2 mb-2 rounded-pill shadow-sm">
                    <i class="fa-solid fa-cross me-1"></i> التراث الكنسي القبطي
                </span>
                <h1 class="text-white display-5 fw-bold mb-2">بطاركة الكرازة المرقسية</h1>
                <p class="text-white-50 fs-5 mb-0" style="line-height: 1.8;">
                    سير وتاريخ الآباء بطاركة الإسكندرية العظام من كاروز الديار المصرية القديس مارمرقس الرسول وحتى قداسة البابا تواضروس الثاني
                </p>
            </div>
            <div class="col-lg-4 text-lg-start mt-3 mt-lg-0">
                <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 text-white p-3 rounded-4 backdrop-blur border border-light border-opacity-25">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 22px;">
                        <i class="fa-solid fa-scroll"></i>
                    </div>
                    <div class="text-start">
                        <div class="fs-4 fw-bold"><?php echo $total_items; ?></div>
                        <small class="text-white-50">بطريرك مسجل</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-4 bg-light border-bottom">
    <div class="container">
        <form action="blog.php" method="GET" class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="q" class="form-control border-start-0 py-2" placeholder="ابحث باسم البطريرك أو كلمة في السيرة..." value="<?php echo htmlspecialchars($search); ?>">
                    <?php if (!empty($search)): ?>
                        <a href="blog.php" class="btn btn-outline-secondary d-flex align-items-center" title="إلغاء البحث">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4 col-md-4">
                <div class="input-group shadow-sm">
                    <label class="input-group-text bg-white text-muted"><i class="fa-solid fa-arrow-down-wide-short me-1"></i> الترتيب:</label>
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="asc" <?php echo $sort === 'ASC' ? 'selected' : ''; ?>>الترتيب التاريخي (من الأول للأحدث)</option>
                        <option value="desc" <?php echo $sort === 'DESC' ? 'selected' : ''; ?>>الترتيب العكسي (من الأحدث للأول)</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 d-grid">
                <button type="submit" class="btn btn-danger py-2 fw-semibold shadow-sm">
                    <i class="fa-solid fa-filter me-1"></i> تصفية
                </button>
            </div>
        </form>
    </div>
</div>

<div class="page-blog py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <?php if (!empty($search)): ?>
            <div class="alert alert-info d-flex align-items-center justify-content-between mb-4 rounded-4 shadow-sm border-0">
                <div>
                    <i class="fa-solid fa-magnifying-glass me-2"></i>
                    نتائج البحث عن: <strong>"<?php echo htmlspecialchars($search); ?>"</strong>
                    (تم العثور على <?php echo $total_items; ?> بطريرك)
                </div>
                <a href="blog.php" class="btn btn-sm btn-outline-dark rounded-pill">عرض كل البطاركة</a>
            </div>
        <?php endif; ?>

        <?php if ($total_items === 0): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm p-5 border">
                <div class="text-muted mb-3" style="font-size: 60px;"><i class="fa-regular fa-folder-open"></i></div>
                <h4 class="fw-bold text-dark mb-2">لم يتم العثور على نتائج</h4>
                <p class="text-muted mb-4">لم نجد أي بطريرك يطابق عبارة البحث "<?php echo htmlspecialchars($search); ?>". جرب البحث بكلمات أخرى.</p>
                <a href="blog.php" class="btn btn-danger px-4 py-2 rounded-pill"><i class="fa-solid fa-rotate-left me-1"></i> إعادة ضبط البحث</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php while ($pope = mysqli_fetch_assoc($popes_res)): 
                    $pope_id = (int) $pope['id'];
                    $pope_name = htmlspecialchars($pope['name']);
                    $img_filename = trim($pope['img']);
                    $img_src = !empty($img_filename) ? "pope/" . htmlspecialchars($img_filename) : "pope/jesus.jpg";
                    
                    $raw_desc = html_entity_decode(strip_tags($pope['desc']), ENT_QUOTES, 'UTF-8');
                    $excerpt = mb_substr($raw_desc, 0, 130, 'UTF-8') . (mb_strlen($raw_desc, 'UTF-8') > 130 ? '...' : '');

                    $single_url = $site_base . "blog-single.php?id=" . $pope_id;
                    $encoded_title = urlencode("سيرة " . $pope['name'] . " - بطاركة الكرازة المرقسية | منصة المنارة");
                    $encoded_url = urlencode($single_url);
                    
                    $wa_share = "https://api.whatsapp.com/send?text=" . $encoded_title . "%20" . $encoded_url;
                    $fb_share = "https://www.facebook.com/sharer/sharer.php?u=" . $encoded_url;
                    $tg_share = "https://t.me/share/url?url=" . $encoded_url . "&text=" . $encoded_title;
                    $tw_share = "https://twitter.com/intent/tweet?text=" . $encoded_title . "&url=" . $encoded_url;
                ?>
                <div class="col-xl-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative pope-card bg-white transition-all">
                        <!-- Image Container -->
                        <div class="position-relative overflow-hidden" style="background: #202025; height: 260px;">
                            <a href="blog-single.php?id=<?php echo $pope_id; ?>" class="d-block w-100 h-100 text-center">
                                <img src="<?php echo $img_src; ?>" 
                                     alt="<?php echo $pope_name; ?>" 
                                     class="w-100 h-100 object-fit-contain p-2 transition-transform"
                                     onerror="this.onerror=null; this.src='pope/jesus.jpg';"
                                     style="object-position: center;">
                            </a>
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-danger bg-opacity-90 px-3 py-2 rounded-pill shadow-sm fs-7">
                                    <i class="fa-solid fa-crown me-1"></i> البطريرك #<?php echo $pope_id; ?>
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body p-4 d-flex flex-column">
                            <h3 class="card-title h5 fw-bold mb-3">
                                <a href="blog-single.php?id=<?php echo $pope_id; ?>" class="text-dark text-decoration-none hover-danger">
                                    <?php echo $pope_name; ?>
                                </a>
                            </h3>

                            <p class="card-text text-muted small flex-grow-1 mb-4" style="line-height: 1.8;">
                                <?php echo htmlspecialchars($excerpt); ?>
                            </p>

                            <!-- Actions and Share Section -->
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                <a href="blog-single.php?id=<?php echo $pope_id; ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                                    قراءة السيرة <i class="fa-solid fa-arrow-left ms-1"></i>
                                </a>

                                <!-- Share dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-none text-muted" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="مشاركة السيرة">
                                        <i class="fa-solid fa-share-nodes"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 border-0 py-2 text-start">
                                        <li><h6 class="dropdown-header text-muted small fw-bold">مشاركة عبر:</h6></li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-success" href="<?php echo $wa_share; ?>" target="_blank">
                                                <i class="fa-brands fa-whatsapp fs-5"></i> واتساب
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-primary" href="<?php echo $fb_share; ?>" target="_blank">
                                                <i class="fa-brands fa-facebook fs-5"></i> فيسبوك
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-info" href="<?php echo $tg_share; ?>" target="_blank">
                                                <i class="fa-brands fa-telegram fs-5"></i> تيليجرام
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-dark" href="<?php echo $tw_share; ?>" target="_blank">
                                                <i class="fa-brands fa-x-twitter fs-5"></i> منصة X
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-secondary btn-copy-link" data-url="<?php echo $single_url; ?>">
                                                <i class="fa-regular fa-copy fs-5"></i> نسخ الرابط
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <?php if ($total_pages > 1): ?>
                <div class="row mt-5">
                    <div class="col-lg-12">
                        <nav aria-label="Page navigation" class="d-flex justify-content-center">
                            <ul class="pagination pagination-md gap-1 shadow-sm bg-white p-2 rounded-4 border">
                                <?php
                                $query_params = array();
                                if (!empty($search)) $query_params['q'] = $search;
                                if ($sort !== 'ASC') $query_params['sort'] = strtolower($sort);

                                function get_page_url($p, $params) {
                                    $params['page'] = $p;
                                    return 'blog.php?' . http_build_query($params);
                                }
                                ?>

                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-3 border-0" href="<?php echo get_page_url($page - 1, $query_params); ?>" aria-label="السابق">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </li>

                                <?php
                                $start_page = max(1, $page - 2);
                                $end_page = min($total_pages, $page + 2);

                                if ($start_page > 1) {
                                    echo '<li class="page-item"><a class="page-link rounded-3 border-0" href="' . get_page_url(1, $query_params) . '">1</a></li>';
                                    if ($start_page > 2) {
                                        echo '<li class="page-item disabled"><span class="page-link border-0">...</span></li>';
                                    }
                                }

                                for ($i = $start_page; $i <= $end_page; $i++):
                                ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link rounded-3 border-0 <?php echo ($page == $i) ? 'bg-danger text-white fw-bold' : ''; ?>" href="<?php echo get_page_url($i, $query_params); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php
                                if ($end_page < $total_pages) {
                                    if ($end_page < $total_pages - 1) {
                                        echo '<li class="page-item disabled"><span class="page-link border-0">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link rounded-3 border-0" href="' . get_page_url($total_pages, $query_params) . '">' . $total_pages . '</a></li>';
                                }
                                ?>

                                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link rounded-3 border-0" href="<?php echo get_page_url($page + 1, $query_params); ?>" aria-label="التالي">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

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
.pope-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.pope-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
}
.pope-card:hover .transition-transform {
    transform: scale(1.04);
}
.transition-transform {
    transition: transform 0.4s ease;
}
.hover-danger:hover {
    color: #c0392b !important;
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