<?php
// Захист від прямого доступу
define('SECURE_ACCESS', true);

// Конфігурація сторінки
$page = 'shared';
$page_title = 'Віртуальний хостинг - StormHosting UA';
$meta_description = 'Надійний віртуальний хостинг в Україні. cPanel, безкоштовний SSL, щоденні бекапи. Від 99 грн/міс.';
$meta_keywords = 'віртуальний хостинг, shared hosting, хостинг україна, cpanel хостинг';

// Підключення конфігурації та БД
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

// Отримання планів з БД
try {
    $stmt = $pdo->prepare("SELECT * FROM hosting_plans WHERE plan_type = 'shared' AND is_active = 1 ORDER BY price_monthly ASC");
    $stmt->execute();
    $shared_plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback данные
    $shared_plans = [
        [
            'id' => 1,
            'name_ua' => 'Стартовий',
            'disk_space' => 1024, // MB
            'bandwidth' => 10, // GB
            'databases' => 1,
            'email_accounts' => 5,
            'subdomains' => 3,
            'price_monthly' => 99,
            'price_yearly' => 990,
            'is_popular' => 0,
            'setup_fee' => 0
        ],
        [
            'id' => 2,
            'name_ua' => 'Базовий',
            'disk_space' => 5120,
            'bandwidth' => 50,
            'databases' => 5,
            'email_accounts' => 20,
            'subdomains' => 10,
            'price_monthly' => 199,
            'price_yearly' => 1990,
            'is_popular' => 1,
            'setup_fee' => 0
        ],
        [
            'id' => 3,
            'name_ua' => 'Професійний',
            'disk_space' => 10240,
            'bandwidth' => 100,
            'databases' => 10,
            'email_accounts' => 50,
            'subdomains' => 25,
            'price_monthly' => 349,
            'price_yearly' => 3490,
            'is_popular' => 0,
            'setup_fee' => 0
        ],
        [
            'id' => 4,
            'name_ua' => 'Бізнес',
            'disk_space' => 20480,
            'bandwidth' => 200,
            'databases' => 25,
            'email_accounts' => 100,
            'subdomains' => 50,
            'price_monthly' => 599,
            'price_yearly' => 5990,
            'is_popular' => 0,
            'setup_fee' => 0
        ]
    ];
}

// Підключення header
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<!-- Підключення CSS для сторінки -->
<link rel="stylesheet" href="/assets/css/pages/hosting-shared.css">

<!-- Shared Hosting Hero -->
<section class="shared-hero">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold text-white mb-4">Віртуальний хостинг</h1>
                <p class="lead text-white-50 mb-4">
                    Ідеальне рішення для особистих сайтів, блогів та невеликих бізнес-проектів. 
                    Простий у налаштуванні, надійний та доступний за ціною.
                </p>
                <div class="hero-features mb-4">
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <div class="feature-check">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>cPanel панель управління</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-check">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Автоматичне встановлення CMS</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-check">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Безкоштовний SSL сертифікат</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-check">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Щоденні резервні копії</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-price">
                    <span class="price-label">Тарифи від</span>
                    <span class="price-amount">99 ₴</span>
                    <span class="price-period">/місяць</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cpanel-preview">
                    <div class="browser-mockup">
                        <div class="browser-header">
                            <div class="browser-controls">
                                <span class="control close"></span>
                                <span class="control minimize"></span>
                                <span class="control maximize"></span>
                            </div>
                            <div class="browser-url">cpanel.sthost.pro</div>
                        </div>
                        <div class="browser-content">
                            <div class="cpanel-dashboard">
                                <div class="cpanel-section">
                                    <i class="bi bi-file-earmark"></i>
                                    <span>Файл менеджер</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-database"></i>
                                    <span>MySQL БД</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-envelope"></i>
                                    <span>Email акаунти</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-bar-chart"></i>
                                    <span>Статистика</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-shield-lock"></i>
                                    <span>SSL/TLS</span>
                                </div>
                                <div class="cpanel-section">
                                    <i class="bi bi-arrow-repeat"></i>
                                    <span>Бекапи</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shared Hosting Plans -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Тарифні плани віртуального хостингу</h2>
            <p class="lead text-muted">Оберіть план що підходить для вашого проекту</p>
            
            <!-- Billing Toggle -->
            <div class="billing-toggle mt-4">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="billing" id="monthly" checked>
                    <label class="btn btn-outline-primary" for="monthly">Щомісячно</label>
                    
                    <input type="radio" class="btn-check" name="billing" id="yearly">
                    <label class="btn btn-outline-primary" for="yearly">
                        Щорічно <span class="badge bg-success ms-1">-20%</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($shared_plans as $plan): ?>
            <div class="col-lg-3 col-md-6">
                <div class="plan-card <?php echo $plan['is_popular'] ? 'popular' : ''; ?>">
                    
                    <?php if ($plan['is_popular']): ?>
                    <div class="popular-badge">
                        <i class="bi bi-star-fill"></i> Популярний
                    </div>
                    <?php endif; ?>
                    
                    <div class="plan-header">
                        <h4 class="plan-name"><?php echo htmlspecialchars($plan['name_ua']); ?></h4>
                        <div class="plan-price monthly-price">
                            <sup class="currency">₴</sup>
                            <span class="amount"><?php echo $plan['price_monthly']; ?></span>
                            <sub class="period">/міс</sub>
                        </div>
                        <div class="plan-price yearly-price" style="display: none;">
                            <sup class="currency">₴</sup>
                            <span class="amount"><?php echo round($plan['price_yearly']/12); ?></span>
                            <sub class="period">/міс</sub>
                            <div class="yearly-total">
                                <?php echo $plan['price_yearly']; ?> ₴/рік
                            </div>
                        </div>
                    </div>
                    
                    <div class="plan-features">
                        <ul class="features-list">
                            <li>
                                <i class="bi bi-hdd-stack"></i>
                                <strong><?php echo round($plan['disk_space']/1024, 1); ?> ГБ</strong> SSD диску
                            </li>
                            <li>
                                <i class="bi bi-speedometer2"></i>
                                <strong><?php echo $plan['bandwidth']; ?> ГБ</strong> трафіку/міс
                            </li>
                            <li>
                                <i class="bi bi-database"></i>
                                <strong><?php echo $plan['databases']; ?></strong> MySQL БД
                            </li>
                            <li>
                                <i class="bi bi-envelope"></i>
                                <strong><?php echo $plan['email_accounts']; ?></strong> email адрес
                            </li>
                            <li>
                                <i class="bi bi-diagram-3"></i>
                                <strong><?php echo $plan['subdomains']; ?></strong> субдоменів
                            </li>
                            <li class="separator"></li>
                            <li>
                                <i class="bi bi-shield-check text-success"></i>
                                Безкоштовний SSL
                            </li>
                            <li>
                                <i class="bi bi-arrow-repeat text-primary"></i>
                                Щоденні бекапи
                            </li>
                            <li>
                                <i class="bi bi-gear text-info"></i>
                                cPanel управління
                            </li>
                            <li>
                                <i class="bi bi-headset text-warning"></i>
                                Підтримка 24/7
                            </li>
                        </ul>
                    </div>
                    
                    <div class="plan-footer">
                        <button class="btn btn-primary btn-lg w-100 order-btn" 
                                data-plan-id="<?php echo $plan['id']; ?>"
                                data-plan-name="<?php echo htmlspecialchars($plan['name_ua']); ?>"
                                data-plan-price="<?php echo $plan['price_monthly']; ?>">
                            <i class="bi bi-cart-plus me-2"></i>Замовити
                        </button>
                        <div class="money-back">
                            <i class="bi bi-shield-check"></i>
                            30 днів гарантія повернення
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Детальне порівняння планів</h2>
            <p class="lead text-muted">Всі технічні характеристики в одній таблиці</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover comparison-table">
                <thead>
                    <tr>
                        <th>Характеристика</th>
                        <?php foreach ($shared_plans as $plan): ?>
                        <th class="text-center"><?php echo htmlspecialchars($plan['name_ua']); ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Місячна вартість</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center">
                            <span class="price-highlight"><?php echo $plan['price_monthly']; ?> ₴</span>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Дисковий простір</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center"><?php echo round($plan['disk_space']/1024, 1); ?> ГБ</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Місячний трафік</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center"><?php echo $plan['bandwidth']; ?> ГБ</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>MySQL бази даних</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center"><?php echo $plan['databases']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Email акаунти</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center"><?php echo $plan['email_accounts']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Субдомени</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center"><?php echo $plan['subdomains']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>PHP версії</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center">5.6 - 8.3</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Безкоштовний SSL</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center">
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Щоденні бекапи</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center">
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td><strong>Підтримка 24/7</strong></td>
                        <?php foreach ($shared_plans as $plan): ?>
                        <td class="text-center">
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Що входить у всі тарифи</h2>
            <p class="lead text-muted">Повний набір інструментів для успішного веб-проекту</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-1">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <h5>cPanel панель управління</h5>
                    <p class="text-muted">
                        Зручна та інтуїтивна панель управління хостингом з українською локалізацією.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-2">
                        <i class="bi bi-download"></i>
                    </div>
                    <h5>Автоматичне встановлення CMS</h5>
                    <p class="text-muted">
                        WordPress, Joomla, Drupal, OpenCart та 100+ інших CMS через Softaculous.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-3">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5>Безкоштовний SSL сертифікат</h5>
                    <p class="text-muted">
                        Let's Encrypt SSL сертифікати автоматично встановлюються та продовжуються.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-4">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <h5>Автоматичні бекапи</h5>
                    <p class="text-muted">
                        Щоденні резервні копії з можливістю відновлення за останні 30 днів.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-5">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <h5>Підтримка всіх PHP версій</h5>
                    <p class="text-muted">
                        Від PHP 5.6 до 8.3 з можливістю переключення для кожного домену.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-6">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5>Технічна підтримка 24/7</h5>
                    <p class="text-muted">
                        Кваліфікована підтримка українською мовою. Середній час відповіді - 15 хвилин.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Часті питання</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="sharedFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Що таке віртуальний хостинг?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#sharedFAQ">
                            <div class="accordion-body">
                                Віртуальний (shared) хостинг - це тип хостингу, при якому на одному фізичному сервері 
                                розміщується декілька сайтів. Це найбільш доступний за ціною варіант хостингу, 
                                ідеальний для початківців та невеликих проектів.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Чи можна встановити WordPress?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#sharedFAQ">
                            <div class="accordion-body">
                                Так, WordPress встановлюється автоматично одним кліком через Softaculous. 
                                Також підтримуються Joomla, Drupal, OpenCart та більше 100 інших CMS та скриптів.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Чи є безкоштовне перенесення сайту?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#sharedFAQ">
                            <div class="accordion-body">
                                Так, ми безкоштовно переносимо ваш сайт з попереднього хостинг-провайдера. 
                                Процес займає від 1 до 24 годин в залежності від розміру сайту.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Як швидко активується хостинг?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#sharedFAQ">
                            <div class="accordion-body">
                                Хостинг активується автоматично протягом 5-15 хвилин після підтвердження оплати. 
                                Ви отримаєте email з даними для доступу до панелі управління.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Чи можна змінити тарифний план?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#sharedFAQ">
                            <div class="accordion-body">
                                Так, ви можете підвищити тарифний план в будь-який момент без переривання роботи сайту. 
                                Зниження тарифу доступне при продовженні послуги.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2 class="display-5 fw-bold mb-4">Готові почати?</h2>
            <p class="lead mb-4">
                Оберіть тарифний план та отримайте 30 днів безкоштовного тестування
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="#plans" class="btn btn-light btn-lg">
                    <i class="bi bi-rocket-takeoff me-2"></i>Обрати план
                </a>
                <a href="/pages/info/contacts.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-headset me-2"></i>Консультація
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Замовлення віртуального хостингу</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="orderForm">
                    <input type="hidden" name="plan_id" id="planId">
                    
                    <div class="order-summary mb-4">
                        <h6>Обраний план: <span id="selectedPlan"></span></h6>
                        <div class="price-info">
                            <span>Вартість:</span>
                            <strong>₴<span id="planPrice"></span>/міс</strong>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Термін оплати</label>
                            <select class="form-select" name="billing_period" id="billingPeriod">
                                <option value="1">1 місяць</option>
                                <option value="3">3 місяці (-5%)</option>
                                <option value="6">6 місяців (-10%)</option>
                                <option value="12" selected>12 місяців (-20%)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Домен</label>
                            <select class="form-select" name="domain_action">
                                <option value="new">Зареєструвати новий</option>
                                <option value="transfer">Перенести існуючий</option>
                                <option value="existing">Вже маю домен</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Доменне ім'я</label>
                            <input type="text" class="form-control" name="domain" placeholder="example.com.ua">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ім'я *</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Прізвище *</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Телефон *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="total-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Хостинг:</span>
                            <span id="hostingTotal">₴0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Знижка:</span>
                            <span class="text-success" id="discountAmount">-₴0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Всього:</span>
                            <span id="totalPrice">₴0</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <button type="submit" class="btn btn-primary" form="orderForm">
                    <i class="bi bi-check-circle me-2"></i>Підтвердити замовлення
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Підключення JS для сторінки -->
<script src="/assets/js/pages/hosting-shared.js"></script>

 <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>