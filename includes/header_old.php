<?php
// header.php
if (!defined('SECURE_ACCESS')) die('Direct access not permitted');

// Для всех переменных из pages (защита от "не определено")
$page = $page ?? '';
$current_lang = $current_lang ?? 'uk';
$page_title = $page_title ?? 'StormHosting UA';
$meta_description = $meta_description ?? 'Надійний хостинг, домени, VDS/VPS, сертифікати, підтримка 24/7 в Україні';
$meta_keywords = $meta_keywords ?? '';
$canonical_url = $canonical_url ?? ($_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
$og_image = $og_image ?? '/assets/images/og-default.jpg';
$body_class = $body_class ?? '';
$available_languages = $available_languages ?? ['uk', 'en'];
$site_email = defined('SITE_EMAIL') ? SITE_EMAIL : 'info@sthost.pro';

// Функции-заглушки если не определены
if (!function_exists('t')) {
    function t($key, $def = '') { return $def ?: $key; }
}
if (!function_exists('escapeOutput')) {
    function escapeOutput($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('generateCSRFToken')) {
    function generateCSRFToken() { return $_SESSION['csrf_token'] ?? ''; }
}

// Массивы для выделения активных разделов
$domain_pages = ['domains', 'register', 'whois', 'dns', 'transfer'];
$hosting_pages = ['hosting', 'shared', 'cloud', 'reseller'];
$vds_pages = ['vds', 'virtual', 'dedicated', 'vds-calc'];
$tools_pages = ['tools', 'site-check', 'http-headers', 'ip-check', 'site-info'];
$info_pages = ['info', 'about', 'quality', 'rules', 'legal', 'faq', 'ssl', 'complaints'];

$is_domains_active = in_array($page, $domain_pages, true);
$is_hosting_active = in_array($page, $hosting_pages, true);
$is_vds_active = in_array($page, $vds_pages, true);
$is_tools_active = in_array($page, $tools_pages, true);
$is_info_active = in_array($page, $info_pages, true);
?>
<!DOCTYPE html>
<html lang="<?=escapeOutput($current_lang)?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- SEO Meta Tags -->
    <title><?=escapeOutput($page_title)?></title>
    <meta name="description" content="<?=escapeOutput($meta_description)?>">
    <meta name="keywords" content="<?=escapeOutput($meta_keywords)?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="StormHosting UA">
    <link rel="canonical" href="<?=escapeOutput($canonical_url)?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?=escapeOutput($page_title)?>">
    <meta property="og:description" content="<?=escapeOutput($meta_description)?>">
    <meta property="og:image" content="<?=escapeOutput($og_image)?>">
    <meta property="og:url" content="<?=escapeOutput($canonical_url)?>">
    <meta property="og:site_name" content="StormHosting UA">
    <meta property="og:locale" content="<?=$current_lang?>_UA">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?=escapeOutput($page_title)?>">
    <meta name="twitter:description" content="<?=escapeOutput($meta_description)?>">
    <meta name="twitter:image" content="<?=escapeOutput($og_image)?>">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="/assets/images/favicon/site.webmanifest">
    
    <!-- Preload Critical Resources -->
    <link rel="preload" href="/assets/css/main.css" as="style">
    <link rel="preload" href="/assets/css/header.css" as="style">
    <link rel="preload" href="/assets/js/main.js" as="script">
    
    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/main.css" rel="stylesheet">
    <link href="/assets/css/header.css" rel="stylesheet">
    
    <!-- Additional CSS for specific pages -->
    <?php if (isset($additional_css) && is_array($additional_css)): ?>
        <?php foreach ($additional_css as $css_file): ?>
            <link rel="stylesheet" href="<?php echo $css_file; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "StormHosting UA",
        "url": "https://sthost.pro",
        "logo": "https://sthost.pro/assets/images/logos/logo.svg",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+380-XX-XXX-XX-XX",
            "contactType": "customer service",
            "areaServed": "UA",
            "availableLanguage": ["Ukrainian", "English"]
        },
        "sameAs": [
            "https://www.facebook.com/stormhostingua",
            "https://t.me/stormhostingua"
        ]
    }
    </script>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?=generateCSRFToken()?>">
</head>
<body class="<?=escapeOutput($body_class)?>">
    
    <!-- Skip to content for accessibility -->
    <a href="#main-content" class="skip-to-content">Перейти до змісту</a>
    
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Завантаження...</span>
            </div>
            <div class="preloader-text">StormHosting UA</div>
        </div>
    </div>
    
    <!-- Header -->
    <header class="header">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="bi bi-telephone"></i>
                                <a href="tel:+380-XX-XXX-XX-XX">+380 XX XXX XX XX</a>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:<?=$site_email?>"><?=$site_email?></a>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-clock"></i>
                                <span>Підтримка 24/7</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="top-bar-right">
                            <!-- Language Switcher -->
                            <div class="language-switcher dropdown">
                                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-globe"></i> <?=strtoupper($current_lang)?>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach($available_languages as $lang): ?>
                                        <li>
                                            <a class="dropdown-item<?=($current_lang===$lang)?' active':''?>" 
                                               href="?lang=<?=$lang?>">
                                                <?=strtoupper($lang)?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <!-- Auth Links -->
                            <div class="auth-links">
                                <a href="/auth/login" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-box-arrow-in-right"></i> Вхід
                                </a>
                                <a href="/auth/register" class="btn btn-primary btn-sm">
                                    <i class="bi bi-person-plus"></i> Реєстрація
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" id="mainNavbar">
            <div class="container">
                <!-- Brand -->
                <a class="navbar-brand" href="/">
                    <img src="/assets/images/logos/logo.svg" alt="StormHosting UA" class="logo">
                    <span class="brand-text">Storm<span class="text-primary">Hosting</span> <small class="text-muted">UA</small></span>
                </a>
                
                <!-- Mobile Menu Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <!-- Navigation Menu -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <!-- Головна -->
                        <li class="nav-item">
                            <a class="nav-link<?=($page === 'home') ? ' active' : ''?>" href="/">
                                <i class="bi bi-house"></i> Головна
                            </a>
                        </li>
                        
                        <!-- Домени -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_domains_active?' active':''?>" 
                               href="#" 
                               id="domainsDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-globe"></i> Домени
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="domainsDropdown">
                                <li>
                                    <a class="dropdown-item<?=($page==='register')?' active':''?>" href="/pages/domains/register.php">
                                        <i class="bi bi-plus-circle"></i> Зареєструвати домен
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='whois')?' active':''?>" href="/pages/domains/whois.php">
                                        <i class="bi bi-search"></i> WHOIS перевірка
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='dns')?' active':''?>" href="/pages/domains/dns.php">
                                        <i class="bi bi-dns"></i> DNS перевірка
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='transfer')?' active':''?>" href="/pages/domains/transfer.php">
                                        <i class="bi bi-arrow-left-right"></i> Трансфер домену
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item<?=($page==='domains')?' active':''?>" href="/pages/domains/domains.php">
                                        <i class="bi bi-collection"></i> Всі послуги доменів
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Хостинг -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_hosting_active?' active':''?>" 
                               href="#" 
                               id="hostingDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-server"></i> Хостинг
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="hostingDropdown">
                                <li>
                                    <a class="dropdown-item<?=($page==='shared')?' active':''?>" href="/pages/hosting/shared.php">
                                        <i class="bi bi-share"></i> Віртуальний хостинг
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='cloud')?' active':''?>" href="/pages/hosting/cloud.php">
                                        <i class="bi bi-cloud"></i> Хмарний хостинг
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='reseller')?' active':''?>" href="/pages/hosting/reseller.php">
                                        <i class="bi bi-shop"></i> Реселерський хостинг
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item<?=($page==='hosting')?' active':''?>" href="/pages/hosting/hosting.php">
                                        <i class="bi bi-collection"></i> Всі рішення хостингу
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- VDS/VPS -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_vds_active?' active':''?>" 
                               href="#" 
                               id="vdsDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-hdd-stack"></i> VDS/VPS
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="vdsDropdown">
                                <li>
                                    <a class="dropdown-item<?=($page==='virtual')?' active':''?>" href="/pages/vds/virtual.php">
                                        <i class="bi bi-cloud-arrow-up"></i> Віртуальні сервери
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='dedicated')?' active':''?>" href="/pages/vds/dedicated.php">
                                        <i class="bi bi-pc-display"></i> Виділені сервери
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='vds-calc')?' active':''?>" href="/pages/vds/vds-calc.php">
                                        <i class="bi bi-calculator"></i> Калькулятор VDS
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item<?=($page==='vds')?' active':''?>" href="/pages/vds/vds.php">
                                        <i class="bi bi-collection"></i> Всі VDS рішення
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Інструменти -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_tools_active?' active':''?>" 
                               href="#" 
                               id="toolsDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-tools"></i> Інструменти
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="toolsDropdown">
                                <li>
                                    <a class="dropdown-item<?=($page==='site-check')?' active':''?>" href="/pages/tools/site-check.php">
                                        <i class="bi bi-check-circle"></i> Перевірка сайту
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='http-headers')?' active':''?>" href="/pages/tools/http-headers.php">
                                        <i class="bi bi-list-ul"></i> HTTP заголовки
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='ip-check')?' active':''?>" href="/pages/tools/ip-check.php">
                                        <i class="bi bi-geo-alt"></i> Перевірка IP
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='site-info')?' active':''?>" href="/pages/tools/site-info.php">
                                        <i class="bi bi-info-circle"></i> Інформація про сайт
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Інформація -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?=$is_info_active?' active':''?>" 
                               href="#" 
                               id="infoDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="bi bi-info-circle"></i> Інформація
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="infoDropdown">
                                <li>
                                    <a class="dropdown-item<?=($page==='about')?' active':''?>" href="/pages/info/about.php">
                                        <i class="bi bi-building"></i> Про компанію
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='quality')?' active':''?>" href="/pages/info/quality.php">
                                        <i class="bi bi-shield-check"></i> Гарантія якості
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='rules')?' active':''?>" href="/pages/info/rules.php">
                                        <i class="bi bi-file-text"></i> Правила надання послуг
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='legal')?' active':''?>" href="/pages/info/legal.php">
                                        <i class="bi bi-briefcase"></i> Юридична інформація
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='faq')?' active':''?>" href="/pages/info/faq.php">
                                        <i class="bi bi-question-circle"></i> Часті питання
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='ssl')?' active':''?>" href="/pages/info/ssl.php">
                                        <i class="bi bi-shield-lock"></i> SSL сертифікати
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item<?=($page==='complaints')?' active':''?>" href="/pages/info/complaints.php">
                                        <i class="bi bi-journal-text"></i> Книга скарг
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Контакти -->
                        <li class="nav-item">
                            <a class="nav-link<?=($page==='contacts')?' active':''?>" href="/pages/contacts.php">
                                <i class="bi bi-telephone"></i> Контакти
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Удалили кнопку "Отримати хостинг" -->
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Flash Messages Container -->
    <div id="flash-messages">
        <?php if (function_exists('getFlashMessage')): ?>
            <?php echo getFlashMessage(); ?>
        <?php endif; ?>
    </div>
    
    <!-- Main Content -->
    <main id="main-content" class="main-content">
        
        <!-- Breadcrumbs для внутренних страниц -->
        <?php if ($page !== 'home' && $page !== ''): ?>
        <nav aria-label="breadcrumb" class="bg-light">
            <div class="container">
                <ol class="breadcrumb py-3 mb-0">
                    <li class="breadcrumb-item">
                        <a href="/" class="text-decoration-none">
                            <i class="bi bi-house"></i>
                            <?php echo t('nav_home', 'Головна'); ?>
                        </a>
                    </li>
                    <?php
                    // Генерируем breadcrumbs в зависимости от страницы
                    if ($is_domains_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/domains/domains.php" class="text-decoration-none">' . t('nav_domains', 'Домени') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'domains') {
                            $page_titles = [
                                'register' => t('domains_register', 'Реєстрація домену'),
                                'whois' => t('domains_whois', 'WHOIS перевірка'),
                                'dns' => t('domains_dns', 'DNS перевірка'),
                                'transfer' => t('domains_transfer', 'Трансфер домену')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_hosting_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/hosting/hosting.php" class="text-decoration-none">' . t('nav_hosting', 'Хостинг') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'hosting') {
                            $page_titles = [
                                'shared' => t('hosting_shared', 'Віртуальний хостинг'),
                                'cloud' => t('hosting_cloud', 'Хмарний хостинг'),
                                'reseller' => t('hosting_reseller', 'Реселерський хостинг')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_vds_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/vds/vds.php" class="text-decoration-none">' . t('nav_vds', 'VDS/VPS') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'vds') {
                            $page_titles = [
                                'virtual' => t('vds_virtual', 'Віртуальні сервери'),
                                'dedicated' => t('vds_dedicated', 'Виділені сервери'),
                                'vds-calc' => t('vds_calc', 'Калькулятор VDS')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($is_tools_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/tools/" class="text-decoration-none">' . t('nav_tools', 'Інструменти') . '</a>';
                        echo '</li>';
                        
                        $page_titles = [
                            'site-check' => t('tools_site_check', 'Перевірка сайту'),
                            'http-headers' => t('tools_http_headers', 'HTTP заголовки'),
                            'ip-check' => t('tools_ip_check', 'Перевірка IP'),
                            'site-info' => t('tools_site_info', 'Інформація про сайт')
                        ];
                        if (isset($page_titles[$page])) {
                            echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                        }
                    } elseif ($is_info_active) {
                        echo '<li class="breadcrumb-item">';
                        echo '<a href="/pages/info/" class="text-decoration-none">' . t('nav_info', 'Інформація') . '</a>';
                        echo '</li>';
                        
                        if ($page !== 'info') {
                            $page_titles = [
                                'about' => t('info_about', 'Про компанію'),
                                'quality' => t('info_quality', 'Гарантія якості'),
                                'rules' => t('info_rules', 'Правила надання послуг'),
                                'legal' => t('info_legal', 'Юридична інформація'),
                                'faq' => t('info_faq', 'Часті питання'),
                                'ssl' => t('info_ssl', 'SSL сертифікати'),
                                'complaints' => t('info_complaints', 'Книга скарг')
                            ];
                            if (isset($page_titles[$page])) {
                                echo '<li class="breadcrumb-item active" aria-current="page">' . $page_titles[$page] . '</li>';
                            }
                        }
                    } elseif ($page === 'contacts') {
                        echo '<li class="breadcrumb-item active" aria-current="page">' . t('nav_contacts', 'Контакти') . '</li>';
                    } else {
                        echo '<li class="breadcrumb-item active" aria-current="page">' . escapeOutput($page_title) . '</li>';
                    }
                    ?>
                </ol>
            </div>
        </nav>
        <?php endif; ?>

        <!-- Промо баннер для акций (показывается на внутренних страницах) -->
        <?php if ($page !== 'home' && $page !== '' && !isset($hide_promo_banner)): ?>
        <div class="promo-banner bg-gradient-primary text-white py-2" id="promoBanner">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <small class="d-flex align-items-center">
                            <i class="bi bi-gift me-2"></i>
                            <strong><?php echo t('promo_text', 'Акція! Знижка 50% на всі тарифи хостингу до кінця місяця!'); ?></strong>
                        </small>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="/pages/hosting/shared.php" class="btn btn-light btn-sm">
                            <?php echo t('promo_button', 'Детальніше'); ?>
                        </a>
                        <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    <!-- JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/main.js"></script>
    
    <!-- Additional JS for specific pages -->
    <?php if (isset($additional_js) && is_array($additional_js)): ?>
        <?php foreach ($additional_js as $js_file): ?>
            <script src="<?php echo $js_file; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preloader
        const preloader = document.getElementById('preloader');
        if (preloader) {
            setTimeout(() => {
                preloader.classList.add('hidden');
                setTimeout(() => {
                    preloader.remove();
                }, 500);
            }, 1000);
        }
        
        // Navbar scroll effect
        const navbar = document.getElementById('mainNavbar');
        if (navbar) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }
        
        // Close dropdowns on outside click
        document.addEventListener('click', function(e) {
            const dropdowns = document.querySelectorAll('.dropdown-menu.show');
            dropdowns.forEach(dropdown => {
                if (!dropdown.parentElement.contains(e.target)) {
                    const toggle = dropdown.parentElement.querySelector('[data-bs-toggle="dropdown"]');
                    if (toggle) {
                        bootstrap.Dropdown.getInstance(toggle)?.hide();
                    }
                }
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
    </script>