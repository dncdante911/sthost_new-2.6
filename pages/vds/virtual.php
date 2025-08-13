<?php
// Захист від прямого доступу
define('SECURE_ACCESS', true);

// Конфігурація сторінки
$page = 'virtual';
$page_title = 'VPS/VDS сервери - StormHosting UA';
$meta_description = 'Віртуальні приватні сервери VPS/VDS в Україні. KVM віртуалізація, SSD диски, root доступ. Від 299 грн/міс.';
$meta_keywords = 'vps, vds, віртуальний сервер, kvm, ssd vps, root доступ';

// Підключення конфігурації та БД
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

// Отримання VPS планів з БД
try {
    $stmt = $pdo->prepare("SELECT * FROM vps_plans WHERE is_active = 1 ORDER BY price_monthly ASC");
    $stmt->execute();
    $vps_plans = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback дані
    $vps_plans = [
        [
            'id' => 1,
            'name' => 'VPS Start',
            'cpu_cores' => 1,
            'ram' => 1,
            'storage' => 20,
            'bandwidth' => 1,
            'price_monthly' => 299,
            'price_yearly' => 2990,
            'is_popular' => 0
        ],
        [
            'id' => 2,
            'name' => 'VPS Basic',
            'cpu_cores' => 2,
            'ram' => 2,
            'storage' => 40,
            'bandwidth' => 2,
            'price_monthly' => 499,
            'price_yearly' => 4990,
            'is_popular' => 1
        ],
        [
            'id' => 3,
            'name' => 'VPS Pro',
            'cpu_cores' => 4,
            'ram' => 4,
            'storage' => 80,
            'bandwidth' => 3,
            'price_monthly' => 899,
            'price_yearly' => 8990,
            'is_popular' => 0
        ],
        [
            'id' => 4,
            'name' => 'VPS Business',
            'cpu_cores' => 6,
            'ram' => 8,
            'storage' => 160,
            'bandwidth' => 5,
            'price_monthly' => 1599,
            'price_yearly' => 15990,
            'is_popular' => 0
        ]
    ];
}

// Підключення header
?>

<!-- Підключення CSS для сторінки -->
<link rel="stylesheet" href="/assets/css/pages/vds-virtual.css">

<!-- VPS Hero Section -->
<section class="vps-hero">
    <div class="container">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-6">
                <div class="hero-badge mb-3">
                    <i class="bi bi-lightning-charge"></i> KVM Віртуалізація
                </div>
                <h1 class="display-4 fw-bold text-white mb-4">
                    Потужні VPS/VDS сервери
                </h1>
                <p class="lead text-white-50 mb-4">
                    Виділені ресурси, повний root-доступ, KVM віртуалізація. 
                    Ідеальне рішення для веб-додатків, баз даних та проектів що розвиваються.
                </p>
                <div class="hero-features">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>100% SSD NVMe диски</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>KVM віртуалізація</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Root доступ SSH</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>99.9% Uptime SLA</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-actions mt-4">
                    <a href="#plans" class="btn btn-primary btn-lg">
                        <i class="bi bi-server me-2"></i>Обрати сервер
                    </a>
                    <a href="/pages/vds/vds-calc.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-calculator me-2"></i>Калькулятор
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="server-visualization">
                    <div class="server-rack">
                        <div class="server-unit active" data-tooltip="Ваш VPS">
                            <div class="server-lights">
                                <span class="light power"></span>
                                <span class="light network"></span>
                                <span class="light storage"></span>
                            </div>
                            <div class="server-label">VPS #1</div>
                        </div>
                        <div class="server-unit">
                            <div class="server-lights">
                                <span class="light power"></span>
                                <span class="light network"></span>
                                <span class="light storage"></span>
                            </div>
                            <div class="server-label">VPS #2</div>
                        </div>
                        <div class="server-unit">
                            <div class="server-lights">
                                <span class="light power"></span>
                                <span class="light network"></span>
                                <span class="light storage"></span>
                            </div>
                            <div class="server-label">VPS #3</div>
                        </div>
                        <div class="server-unit">
                            <div class="server-lights">
                                <span class="light power"></span>
                                <span class="light network"></span>
                                <span class="light storage"></span>
                            </div>
                            <div class="server-label">VPS #4</div>
                        </div>
                    </div>
                    <div class="performance-monitor">
                        <div class="monitor-item">
                            <span class="label">CPU</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 35%"></div>
                            </div>
                        </div>
                        <div class="monitor-item">
                            <span class="label">RAM</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 60%"></div>
                            </div>
                        </div>
                        <div class="monitor-item">
                            <span class="label">SSD</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VPS Plans -->
<section id="plans" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Тарифні плани VPS/VDS</h2>
            <p class="lead text-muted">Оберіть конфігурацію під ваші потреби</p>
            
            <!-- Billing Toggle -->
            <div class="billing-toggle mt-4">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="billing" id="monthly" checked>
                    <label class="btn btn-outline-primary" for="monthly">Щомісячно</label>
                    
                    <input type="radio" class="btn-check" name="billing" id="yearly">
                    <label class="btn btn-outline-primary" for="yearly">
                        Щорічно <span class="badge bg-success ms-1">-15%</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($vps_plans as $plan): ?>
            <div class="col-lg-3 col-md-6">
                <div class="vps-plan-card <?php echo $plan['is_popular'] ? 'popular' : ''; ?>">
                    <?php if ($plan['is_popular']): ?>
                    <div class="popular-badge">
                        <i class="bi bi-star-fill"></i> Популярний
                    </div>
                    <?php endif; ?>
                    
                    <div class="plan-header">
                        <h4><?php echo htmlspecialchars($plan['name']); ?></h4>
                        <div class="plan-price monthly-price">
                            <sup>₴</sup>
                            <span class="amount"><?php echo $plan['price_monthly']; ?></span>
                            <sub>/міс</sub>
                        </div>
                        <div class="plan-price yearly-price" style="display: none;">
                            <sup>₴</sup>
                            <span class="amount"><?php echo round($plan['price_yearly']/12); ?></span>
                            <sub>/міс</sub>
                            <div class="yearly-total">
                                <?php echo $plan['price_yearly']; ?> ₴/рік
                            </div>
                        </div>
                    </div>
                    
                    <div class="plan-specs">
                        <div class="spec-item">
                            <i class="bi bi-cpu"></i>
                            <div>
                                <strong><?php echo $plan['cpu_cores']; ?> vCPU</strong>
                                <span>Intel Xeon Gold</span>
                            </div>
                        </div>
                        <div class="spec-item">
                            <i class="bi bi-memory"></i>
                            <div>
                                <strong><?php echo $plan['ram']; ?> GB RAM</strong>
                                <span>DDR4 ECC</span>
                            </div>
                        </div>
                        <div class="spec-item">
                            <i class="bi bi-hdd"></i>
                            <div>
                                <strong><?php echo $plan['storage']; ?> GB SSD</strong>
                                <span>NVMe диски</span>
                            </div>
                        </div>
                        <div class="spec-item">
                            <i class="bi bi-speedometer2"></i>
                            <div>
                                <strong><?php echo $plan['bandwidth']; ?> TB</strong>
                                <span>Трафік/місяць</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="plan-features">
                        <ul>
                            <li><i class="bi bi-check-circle text-success"></i> KVM віртуалізація</li>
                            <li><i class="bi bi-check-circle text-success"></i> Root доступ</li>
                            <li><i class="bi bi-check-circle text-success"></i> Dedicated IP</li>
                            <li><i class="bi bi-check-circle text-success"></i> 1 Gbps порт</li>
                            <li><i class="bi bi-check-circle text-success"></i> DDoS захист</li>
                            <li><i class="bi bi-check-circle text-success"></i> Щотижневі бекапи</li>
                        </ul>
                    </div>
                    
                    <div class="plan-footer">
                        <button class="btn btn-primary w-100" 
                                onclick="orderVPS('<?php echo $plan['id']; ?>', '<?php echo htmlspecialchars($plan['name']); ?>', <?php echo $plan['price_monthly']; ?>)">
                            <i class="bi bi-cart-plus me-2"></i>Замовити
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Custom Configuration -->
        <div class="text-center mt-5">
            <p class="mb-3">Потрібна індивідуальна конфігурація?</p>
            <a href="/pages/vds/vds-calc.php" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-sliders me-2"></i>Налаштувати VPS
            </a>
        </div>
    </div>
</section>

<!-- Operating Systems -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Операційні системи</h2>
            <p class="lead text-muted">Встановіть будь-яку ОС одним кліком</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/ubuntu.svg" alt="Ubuntu" class="os-logo">
                    <h5>Ubuntu</h5>
                    <p class="text-muted small">20.04, 22.04, 24.04 LTS</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/debian.svg" alt="Debian" class="os-logo">
                    <h5>Debian</h5>
                    <p class="text-muted small">10, 11, 12</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/centos.svg" alt="CentOS" class="os-logo">
                    <h5>CentOS</h5>
                    <p class="text-muted small">7, 8 Stream, 9 Stream</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/windows.svg" alt="Windows" class="os-logo">
                    <h5>Windows Server</h5>
                    <p class="text-muted small">2019, 2022 (+500₴/міс)</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/almalinux.svg" alt="AlmaLinux" class="os-logo">
                    <h5>AlmaLinux</h5>
                    <p class="text-muted small">8, 9</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/rocky.svg" alt="Rocky Linux" class="os-logo">
                    <h5>Rocky Linux</h5>
                    <p class="text-muted small">8, 9</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/fedora.svg" alt="Fedora" class="os-logo">
                    <h5>Fedora</h5>
                    <p class="text-muted small">38, 39, 40</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="os-card">
                    <img src="/assets/images/os/custom.svg" alt="Custom ISO" class="os-logo">
                    <h5>Custom ISO</h5>
                    <p class="text-muted small">Завантажте свій ISO</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Можливості VPS/VDS</h2>
            <p class="lead text-muted">Все що потрібно для вашого проекту</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-1">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5>Миттєва активація</h5>
                    <p class="text-muted">
                        Сервер готовий до роботи через 60 секунд після оплати. 
                        Автоматичне розгортання та налаштування.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-2">
                        <i class="bi bi-terminal"></i>
                    </div>
                    <h5>Повний root доступ</h5>
                    <p class="text-muted">
                        SSH/RDP доступ з правами адміністратора. 
                        Встановлюйте будь-яке ПЗ та налаштування.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-3">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h5>Масштабування</h5>
                    <p class="text-muted">
                        Збільшуйте ресурси в будь-який момент без перезавантаження. 
                        Від 1 до 32 vCPU та до 128 GB RAM.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-4">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>DDoS захист</h5>
                    <p class="text-muted">
                        Безкоштовний базовий захист від DDoS атак до 10 Gbps. 
                        Розширений захист до 480 Gbps доступний опціонально.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-5">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <h5>Автоматичні бекапи</h5>
                    <p class="text-muted">
                        Щотижневі snapshots всього сервера. 
                        Відновлення одним кліком через панель управління.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-6">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h5>Швидка мережа</h5>
                    <p class="text-muted">
                        1 Gbps підключення для кожного VPS. 
                        Прямі канали до IX Ukraine та основних провайдерів.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Control Panel -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Зручна панель управління</h2>
                <p class="lead text-muted mb-4">
                    Керуйте вашим VPS через сучасну веб-панель або API
                </p>
                
                <div class="panel-features">
                    <div class="panel-feature">
                        <i class="bi bi-power text-success"></i>
                        <span>Перезавантаження та вимкнення</span>
                    </div>
                    <div class="panel-feature">
                        <i class="bi bi-terminal text-primary"></i>
                        <span>Веб-консоль (VNC/Serial)</span>
                    </div>
                    <div class="panel-feature">
                        <i class="bi bi-disc text-warning"></i>
                        <span>Перевстановлення ОС</span>
                    </div>
                    <div class="panel-feature">
                        <i class="bi bi-graph-up text-info"></i>
                        <span>Моніторинг ресурсів</span>
                    </div>
                    <div class="panel-feature">
                        <i class="bi bi-camera text-danger"></i>
                        <span>Snapshots та бекапи</span>
                    </div>
                    <div class="panel-feature">
                        <i class="bi bi-network text-secondary"></i>
                        <span>Управління мережею</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="panel-preview">
                    <img src="/assets/images/vps-panel.png" alt="VPS Control Panel" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Часті питання</h2>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="vpsFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Яка різниця між VPS та VDS?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#vpsFAQ">
                            <div class="accordion-body">
                                VPS (Virtual Private Server) та VDS (Virtual Dedicated Server) - це практично одне й те саме. 
                                Ми використовуємо KVM віртуалізацію, яка гарантує повну ізоляцію та виділені ресурси, 
                                тому наші сервери можна називати як VPS, так і VDS.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Як швидко активується VPS?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#vpsFAQ">
                            <div class="accordion-body">
                                VPS активується автоматично протягом 60 секунд після підтвердження оплати. 
                                Ви отримаєте email з даними для доступу (IP адреса, root пароль) та посиланням на панель управління.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Чи можна змінити тарифний план?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#vpsFAQ">
                            <div class="accordion-body">
                                Так, ви можете збільшити ресурси (CPU, RAM, диск) в будь-який момент через панель управління. 
                                Зміни застосовуються після перезавантаження VPS, яке займає менше хвилини.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Які панелі управління можна встановити?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#vpsFAQ">
                            <div class="accordion-body">
                                Ви можете встановити будь-яку панель: ISPmanager, cPanel/WHM, Plesk, VestaCP, CyberPanel, 
                                DirectAdmin та інші. Ми надаємо безкоштовну допомогу з встановленням.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Чи включені бекапи в тариф?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#vpsFAQ">
                            <div class="accordion-body">
                                Так, щотижневі snapshots включені безкоштовно. Ви також можете створювати власні 
                                snapshots в будь-який момент (до 3 штук) та замовити щоденні бекапи за додаткову плату.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section py-5">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2 class="display-5 fw-bold mb-4">Готові запустити VPS?</h2>
            <p class="lead mb-4">
                Отримайте потужний віртуальний сервер за 60 секунд
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="#plans" class="btn btn-light btn-lg">
                    <i class="bi bi-rocket-takeoff me-2"></i>Обрати план
                </a>
                <a href="/pages/vds/vds-calc.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-calculator me-2"></i>Калькулятор
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Order Modal -->
<div class="modal fade" id="vpsOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Замовлення VPS сервера</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="vpsOrderForm">
                    <input type="hidden" name="plan_id" id="vpsPlanId">
                    
                    <div class="order-summary mb-4">
                        <h6>Обраний план: <span id="vpsSelectedPlan"></span></h6>
                        <div class="price-info">
                            <span>Вартість:</span>
                            <strong>₴<span id="vpsPlanPrice"></span>/міс</strong>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Операційна система</label>
                            <select class="form-select" name="os" required>
                                <option value="ubuntu-22">Ubuntu 22.04 LTS</option>
                                <option value="ubuntu-24">Ubuntu 24.04 LTS</option>
                                <option value="debian-11">Debian 11</option>
                                <option value="debian-12">Debian 12</option>
                                <option value="centos-8">CentOS 8 Stream</option>
                                <option value="almalinux-9">AlmaLinux 9</option>
                                <option value="rocky-9">Rocky Linux 9</option>
                                <option value="windows-2022">Windows Server 2022 (+500₴)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Термін оплати</label>
                            <select class="form-select" name="billing_period">
                                <option value="1">1 місяць</option>
                                <option value="3">3 місяці (-5%)</option>
                                <option value="6">6 місяців (-10%)</option>
                                <option value="12" selected>12 місяців (-15%)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hostname</label>
                            <input type="text" class="form-control" name="hostname" placeholder="server.example.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Root пароль</label>
                            <input type="password" class="form-control" name="root_password" 
                                   placeholder="Залиште порожнім для автогенерації">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Додаткові опції</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="additionalIp" name="additional_ip">
                                <label class="form-check-label" for="additionalIp">
                                    Додатковий IP (+150₴/міс)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="dailyBackup" name="daily_backup">
                                <label class="form-check-label" for="dailyBackup">
                                    Щоденні бекапи (+200₴/міс)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="managedService" name="managed">
                                <label class="form-check-label" for="managedService">
                                    Адміністрування сервера (+500₴/міс)
                                </label>
                            </div>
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
                            <span>VPS сервер:</span>
                            <span id="vpsTotal">₴0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Додаткові опції:</span>
                            <span id="vpsOptions">₴0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Знижка:</span>
                            <span class="text-success" id="vpsDiscount">-₴0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Всього:</span>
                            <span id="vpsFinalTotal">₴0</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <button type="submit" class="btn btn-primary" form="vpsOrderForm">
                    <i class="bi bi-check-circle me-2"></i>Підтвердити замовлення
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Підключення JS для сторінки -->
<script src="/assets/js/pages/vds-virtual.js"></script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>