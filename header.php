<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="منصة CopticHub - منصة المنارة الرقمية لخدمة الكنيسة القبطية الأرثوذكسية">
	<meta name="keywords" content="الكنيسة القبطية الأرثوذكسية, المنارة, الخدام, المخدومين, مواهب, احتياجات الخدمة, السنكسار, الألحان, مساعد المنارة">
	<meta name="author" content="CopticHub">
    <title>CopticHub | منصة المنارة - المساحة الرقمية لخدمة الكنيسة القبطية الأرثوذكسية</title>
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link href="css/all.min.css" rel="stylesheet" media="screen">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
	<link href="css/slicknav.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/swiper-bundle.min.css">
	<link href="css/animate.css" rel="stylesheet">
	<link rel="stylesheet" href="css/magnific-popup.css">
	<link rel="stylesheet" href="css/mousecursor.css">
	<link rel="stylesheet" href="css/plyr.css">
	<link href="css/custom.css" rel="stylesheet" media="screen">
	<link href="css/rtl.css" rel="stylesheet" media="screen">
	<style>
		.goog-te-banner-frame, .skiptranslate { display: none !important; }
		body { top: 0 !important; }
		.goog-te-gadget { font-size: 0 !important; }
		.goog-te-gadget select { display: none !important; }
		#langSelect { background: #222; color: #fff; border: 1px solid #444; border-radius: 8px; padding: 8px 12px; font-size: 13px; font-family: 'Cairo', sans-serif; cursor: pointer; outline: none; }
		#langSelect:hover { border-color: var(--accent-color, #c0392b); }
		#langSelect option { background: #fff; color: #333; padding: 6px; }
	</style>
</head>
<body>

	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="images/loader.svg" alt="المنارة"></div>
		</div>
	</div>

	<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
						<div class="brand-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: var(--accent-color); color: #ffffff; font-size: 20px;">
							<i class="fa-solid fa-church"></i>
						</div>
						<span class="fw-bold text-white fs-4 ms-2">منصة <span style="color: var(--accent-color);">المنارة</span></span>
					</a>

                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                                <li class="nav-item"><a class="nav-link" href="index.php#about">عن المنارة</a></li>
                                
                                <li class="nav-item submenu"><a class="nav-link" href="#">خدمات المنارة</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="talents.php">مواهب المنارة</a></li>
                                        <li class="nav-item"><a class="nav-link" href="opportunities.php">احتياجات الخدمة</a></li>
                                        <li class="nav-item"><a class="nav-link" href="artworks.php">معرض المواهب</a></li>
                                        <li class="nav-item"><a class="nav-link" href="schedule.php">جدول الخدمة</a></li>
                                        <li class="nav-item"><a class="nav-link" href="attendance.php">تسجيل الحضور</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item submenu"><a class="nav-link" href="#">المكتبة والتراث</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="blog.php">بطاركة الكرازة المرقسية</a></li>
                                        <li class="nav-item"><a class="nav-link" href="library.php">مكتبة المنارة والسنكسار</a></li>
                                        <li class="nav-item"><a class="nav-link" href="audio.php">الألحان والتراث القبطي</a></li>
                                        <li class="nav-item"><a class="nav-link" href="announcements.php">آخر أخبار الخدمة</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item"><a class="nav-link" href="assistant.php">مساعد المنارة AI</a></li>
                            </ul>
                        </div>
                        
                        <div class="header-btn d-flex align-items-center gap-2">

                            <select id="langSelect" onchange="translateTo(this.value)" title="Language / اللغة">
                                <option value="" disabled selected>🌐 Language</option>
                                <option value="ar">🇪🇬 العربية</option>
                                <option value="en">🇬🇧 English</option>
                                <option value="fr">🇫🇷 Français</option>
                                <option value="de">🇩🇪 Deutsch</option>
                                <option value="it">🇮🇹 Italiano</option>
                                <option value="es">🇪🇸 Español</option>
                                <option value="pt">🇵🇹 Português</option>
                                <option value="ru">🇷🇺 Русский</option>
                                <option value="tr">🇹🇷 Türkçe</option>
                                <option value="el">🇬🇷 Ελληνικά</option>
                            </select>

                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="dashboard.php" class="btn-default btn-highlighted py-2 px-3 fs-6">
                                    <i class="fa-solid fa-gauge ms-1"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                                </a>
                                <a href="profile.php" class="btn-default py-2 px-3 fs-6 bg-secondary text-white" title="الملف الشخصي">
                                    <i class="fa-solid fa-user"></i>
                                </a>
                                <a href="logout.php" class="btn-default py-2 px-3 fs-6 bg-dark text-white" title="تسجيل الخروج">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn-default btn-highlighted">تسجيل الدخول</a>
                            <?php endif; ?>
                        </div>
                    </div>
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>

<div id="google_translate_element" style="display:none;"></div>

<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'ar',
        includedLanguages: 'ar,en,fr,de,it,es,pt,ru,tr,el',
        autoDisplay: false
    }, 'google_translate_element');
}
function translateTo(lang) {
    if (!lang) return;
    var gt = document.querySelector('.goog-te-combo');
    if (gt) {
        gt.value = lang;
        gt.dispatchEvent(new Event('change'));
    }
}
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
