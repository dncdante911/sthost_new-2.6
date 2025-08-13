<?php
// Захист від прямого доступу
define('SECURE_ACCESS', true);

// Конфігурація сторінки
$page = 'dedicated';
$page_title = 'Виділені сервери - StormHosting UA';
$meta_description = 'Потужні виділені сервери в Україні. Intel Xeon, AMD EPYC процесори, до 1TB RAM, NVMe диски. Повний контроль над залізом.';
$meta_keywords = 'виділений сервер, dedicated server, фізичний сервер, bare metal, колокація';

// Підключення конфігурації та БД
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

// Отримання серверів з БД
try {
    $stmt = $pdo->prepare("SELECT * FROM dedicated_servers WHERE is_available = 1 ORDER BY price_monthly ASC");
    $stmt->execute();
    $servers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback дані
    $servers = [
        [
            'id' => 1,
            'name' => 'Entry Server',
            'cpu' => 'Intel Xeon E-2288G',
            'cpu_cores' => 8,
            'cpu_threads' => 16,
            'cpu_freq' => '3.7-5.0 GHz',
            'ram' => 16,
            'ram_type' => 'DDR4 ECC',
            'storage' => '2x 500GB ssd',
            'raid' => 'RAID 1',
            'bandwidth' => 10,
            'port_speed' => '1 Gbps',
            'price_monthly' => 4999,
            'setup_fee' => 0,
            'is_popular' => 0
        ],
        [
            'id' => 2,
            'name' => 'Business Server',
            'cpu' => 'Intel Xeon Gold 6226R',
            'cpu_cores' => 16,
            'cpu_threads' => 32,
            'cpu_freq' => '2.9-3.9 GHz',
            'ram' => 64,
            'ram_type' => 'DDR4 ECC',
            'storage' => '2x 1TB NVMe',
            'raid' => 'RAID 1',
            'bandwidth' => 20,
            'port_speed' => '1 Gbps',
            'price_monthly' => 7999,
            'setup_fee' => 0,
            'is_popular' => 1
        ],
        [
            'id' => 3,
            'name' => 'Power Server',
            'cpu' => 'AMD EPYC 7443',
            'cpu_cores' => 24,
            'cpu_threads' => 48,
            'cpu_freq' => '2.85-4.0 GHz',
            'ram' => 128,
            'ram_type' => 'DDR4 ECC',
            'storage' => '4x 2TB NVMe',
            'raid' => 'RAID 10',
            'bandwidth' => 50,
            'port_speed' => '10 Gbps',
            'price_monthly' => 12999,
            'setup_fee' => 0,
            'is_popular' => 0
        ],
        [
            'id' => 4,
            'name' => 'Enterprise Server',
            'cpu' => '2x AMD EPYC 7763',
            'cpu_cores' => 128,
            'cpu_threads' => 256,
            'cpu_freq' => '2.45-3.5 GHz',
            'ram' => 512,
            'ram_type' => 'DDR4 ECC',
            'storage' => '8x 4TB NVMe',
            'raid' => 'RAID 10',
            'bandwidth' => 100,
            'port_speed' => '10 Gbps',
            'price_monthly' => 24999,
            'setup_fee' => 2000,
            'is_popular' => 0
        ]
    ];
}

// Підключення header
?>

<!-- Підключення CSS для сторінки -->
<link rel="stylesheet" href="/assets/css/pages/vds-dedicated.css">

<!-- Dedicated Hero Section -->
<section class="dedicated-hero">
    <div class="container">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-6">
                <div class="hero-badge mb-3">
                    <i class="bi bi-pc-display-horizontal"></i> Bare Metal Servers
                </div>
                <h1 class="display-4 fw-bold text-white mb-4">
                    Виділені сервери для вимогливих проектів
                </h1>
                <p class="lead text-white-50 mb-4">
                    Повний контроль над апаратним забезпеченням. Intel Xeon та AMD EPYC процесори, 
                    до 1TB RAM, NVMe накопичувачі. Ідеально для високонавантажених проектів.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-value">15 хв</div>
                        <div class="stat-label">Налаштування</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">99.99%</div>
                        <div class="stat-label">Uptime SLA</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">24/7</div>
                        <div class="stat-label">Підтримка</div>
                    </div>
                </div>
                <div class="hero-actions mt-4">
                    <a href="#servers" class="btn btn-primary btn-lg">
                        <i class="bi bi-server me-2"></i>Обрати сервер
                    </a>
                    <a href="/pages/vds/vds-calc.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-gear me-2"></i>Конфігуратор
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="server-3d-view">
                    <div class="server-chassis">
                        <div class="server-front">
                            <div class="drive-bay">
                                <div class="drive active"></div>
                                <div class="drive active"></div>
                                <div class="drive active"></div>
                                <div class="drive active"></div>
                            </div>
                            <div class="drive-bay">
                                <div class="drive active"></div>
                                <div class="drive active"></div>
                                <div class="drive"></div>
                                <div class="drive"></div>
                            </div>
                            <div class="control-panel">
                                <div class="power-button"></div>
                                <div class="status-led power"></div>
                                <div class="status-led network"></div>
                                <div class="status-led storage"></div>
                            </div>
                        </div>
                        <div class="server-specs-overlay">
                            <div class="spec-line">
                                <i class="bi bi-cpu"></i> До 256 ядер
                            </div>
                            <div class="spec-line">
                                <i class="bi bi-memory"></i> До 1TB RAM
                            </div>
                            <div class="spec-line">
                                <i class="bi bi-hdd-stack"></i> До 100TB NVMe
                            </div>
                            <div class="spec-line">
                                <i class="bi bi-ethernet"></i> До 100 Gbps
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dedicated Servers -->
<section id="servers" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Готові конфігурації серверів</h2>
            <p class="lead text-muted">Оберіть сервер або створіть власну конфігурацію</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($servers as $server): ?>
            <div class="col-lg-6">
                <div class="server-card <?php echo $server['is_popular'] ? 'popular' : ''; ?>">
                    <?php if ($server['is_popular']): ?>
                    <div class="popular-badge">
                        <i class="bi bi-star-fill"></i> Найпопулярніший
                    </div>
                    <?php endif; ?>
                    
                    <div class="server-header">
                        <h4><?php echo htmlspecialchars($server['name']); ?></h4>
                        <div class="server-price">
                            <sup>₴</sup>
                            <span class="amount"><?php echo $server['price_monthly']; ?></span>
                            <sub>/міс</sub>
                        </div>
                        <?php if ($server['setup_fee'] > 0): ?>
                        <div class="setup-fee">
                            + <?php echo $server['setup_fee']; ?> ₴ налаштування
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="server-specs">
                        <div class="spec-group">
                            <h6><i class="bi bi-cpu"></i> Процесор</h6>
                            <p class="mb-1"><?php echo htmlspecialchars($server['cpu']); ?></p>
                            <small class="text-muted">
                                <?php echo $server['cpu_cores']; ?> ядер / <?php echo $server['cpu_threads']; ?> потоків
                                • <?php echo $server['cpu_freq']; ?>
                            </small>
                        </div>
                        
                        <div class="spec-group">
                            <h6><i class="bi bi-memory"></i> Оперативна пам'ять</h6>
                            <p class="mb-1"><?php echo $server['ram']; ?> GB <?php echo $server['ram_type']; ?></p>
                            <small class="text-muted">Можливе розширення до <?php echo $server['ram'] * 2; ?> GB</small>
                        </div>
                        
                        <div class="spec-group">
                            <h6><i class="bi bi-hdd-stack"></i> Накопичувачі</h6>
                            <p class="mb-1"><?php echo htmlspecialchars($server['storage']); ?></p>
                            <small class="text-muted"><?php echo $server['raid']; ?> • Hot-swap</small>
                        </div>
                        
                        <div class="spec-group">
                            <h6><i class="bi bi-ethernet"></i> Мережа</h6>
                            <p class="mb-1"><?php echo $server['port_speed']; ?> порт</p>
                            <small class="text-muted"><?php echo $server['bandwidth']; ?> TB трафіку/міс</small>
                        </div>
                    </div>
                    
                    <div class="server-features">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle text-success"></i>
                                    <span>IPMI/iDRAC</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle text-success"></i>
                                    <span>DDoS захист</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle text-success"></i>
                                    <span>5 IP адрес</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-item">
                                    <i class="bi bi-check-circle text-success"></i>
                                    <span>KVM over IP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="server-footer">
                        <button class="btn btn-primary w-100" 
                                onclick="orderDedicated('<?php echo $server['id']; ?>', '<?php echo htmlspecialchars($server['name']); ?>', <?php echo $server['price_monthly']; ?>)">
                            <i class="bi bi-cart-plus me-2"></i>Замовити сервер
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Custom Configuration CTA -->
        <div class="custom-config-cta mt-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3>Потрібна індивідуальна конфігурація?</h3>
                    <p class="mb-0">Створіть сервер з унікальними параметрами під ваші завдання</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="/pages/vds/vds-calc.php" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-sliders me-2"></i>Конфігуратор серверів
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Переваги виділених серверів</h2>
            <p class="lead text-muted">Максимальна продуктивність для ваших проектів</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-1">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h5>100% виділені ресурси</h5>
                    <p class="text-muted">
                        Всі ресурси сервера належать тільки вам. Немає сусідів, 
                        немає впливу на продуктивність.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-2">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <h5>Повний контроль</h5>
                    <p class="text-muted">
                        Root/Administrator доступ, вибір ОС, налаштування BIOS, 
                        управління RAID масивами.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-3">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5>Максимальна безпека</h5>
                    <p class="text-muted">
                        Фізична ізоляція, hardware firewall, DDoS захист до 480 Gbps, 
                        приватні VLAN.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-4">
                        <i class="bi bi-display"></i>
                    </div>
                    <h5>IPMI/iDRAC доступ</h5>
                    <p class="text-muted">
                        Віддалене управління сервером на апаратному рівні. 
                        KVM over IP, віртуальні носії.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-5">
                        <i class="bi bi-arrow-up-right-circle"></i>
                    </div>
                    <h5>Масштабування</h5>
                    <p class="text-muted">
                        Додавання RAM, дисків, додаткових IP адрес. 
                        Міграція на більш потужний сервер.
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon gradient-6">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5>Керований хостинг</h5>
                    <p class="text-muted">
                        Опціональне адміністрування: налаштування, моніторинг, 
                        оновлення, резервне копіювання.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Use Cases -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Для яких завдань підходять</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="use-case-card">
                    <div class="use-case-icon">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <h5>Стрімінг та CDN</h5>
                    <p>Відео-хостинг, live-трансляції, розподілення контенту</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="use-case-card">
                    <div class="use-case-icon">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h5>Machine Learning</h5>
                    <p>Навчання моделей, обробка великих даних, GPU обчислення</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="use-case-card">
                    <div class="use-case-icon">
                        <i class="bi bi-hdd-network"></i>
                    </div>
                    <h5>Віртуалізація</h5>
                    <p>Proxmox, VMware, Hyper-V для хостингу VPS/VDS</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Data Center Info -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Дата-центр в Україні</h2>
                <p class="lead text-muted mb-4">
                    Сертифікований Tier III дата-центр в Києві з найвищим рівнем надійності
                </p>
                
                <div class="dc-features">
                    <div class="dc-feature">
                        <i class="bi bi-lightning-charge text-warning"></i>
                        <div>
                            <strong>Безперебійне живлення</strong>
                            <p class="mb-0 text-muted">2N+1 резервування, дизель-генератори</p>
                        </div>
                    </div>
                    <div class="dc-feature">
                        <i class="bi bi-thermometer-snow text-info"></i>
                        <div>
                            <strong>Клімат-контроль</strong>
                            <p class="mb-0 text-muted">N+1 системи охолодження, 20±2°C</p>
                        </div>
                    </div>
                    <div class="dc-feature">
                        <i class="bi bi-shield-lock text-success"></i>
                        <div>
                            <strong>Фізична безпека</strong>
                            <p class="mb-0 text-muted">24/7 охорона, біометричний доступ</p>
                        </div>
                    </div>
                    <div class="dc-feature">
                        <i class="bi bi-ethernet text-primary"></i>
                        <div>
                            <strong>Мережеве підключення</strong>
                            <p class="mb-0 text-muted">10+ провайдерів, IX Ukraine</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="dc-image">
                    <img src="/assets/images/datacenter.jpg" alt="Data Center" class="img-fluid rounded shadow">
                    <div class="dc-stats">
                        <div class="stat">
                            <div class="value">Tier III</div>
                            <div class="label">Сертифікація</div>
                        </div>
                        <div class="stat">
                            <div class="value">99.99%</div>
                            <div class="label">Uptime</div>
                        </div>
                        <div class="stat">
                            <div class="value">2000+</div>
                            <div class="label">Серверів</div>
                        </div>
                    </div>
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
                <div class="accordion" id="dedicatedFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Як швидко активується виділений сервер?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#dedicatedFAQ">
                            <div class="accordion-body">
                                Готові конфігурації активуються протягом 15-60 хвилин після оплати. 
                                Індивідуальні конфігурації - від 24 до 72 годин в залежності від комплектації.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Які операційні системи можна встановити?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#dedicatedFAQ">
                            <div class="accordion-body">
                                Будь-які: Windows Server, Ubuntu, Debian, CentOS, AlmaLinux, Rocky Linux, 
                                FreeBSD, VMware ESXi, Proxmox та інші. Також можна завантажити власний ISO.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Чи можна апгрейдити сервер?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#dedicatedFAQ">
                            <div class="accordion-body">
                                Так, можна додати оперативну пам'ять, диски, змінити RAID конфігурацію. 
                                Для апгрейду процесора потрібна міграція на інший сервер.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Що таке IPMI/iDRAC?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#dedicatedFAQ">
                            <div class="accordion-body">
                                Це система віддаленого управління сервером на апаратному рівні. 
                                Дозволяє перезавантажувати сервер, переглядати консоль, монтувати ISO образи 
                                навіть якщо ОС не відповідає.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Чи включено резервне копіювання?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#dedicatedFAQ">
                            <div class="accordion-body">
                                Базове резервне копіювання не включено. Ви можете замовити автоматичні 
                                бекапи на зовнішнє сховище або налаштувати власну систему резервного копіювання.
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
            <h2 class="display-5 fw-bold mb-4">Готові до максимальної продуктивності?</h2>
            <p class="lead mb-4">
                Отримайте потужний виділений сервер для ваших проектів
            </p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="#servers" class="btn btn-light btn-lg">
                    <i class="bi bi-server me-2"></i>Обрати сервер
                </a>
                <a href="/pages/info/contacts.php" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-telephone me-2"></i>Консультація
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Order Modal -->
<div class="modal fade" id="dedicatedOrderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Замовлення виділеного сервера</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="dedicatedOrderForm">
                    <input type="hidden" name="server_id" id="serverId">
                    
                    <div class="order-summary mb-4">
                        <h6>Обраний сервер: <span id="selectedServer"></span></h6>
                        <div class="price-info">
                            <span>Вартість:</span>
                            <strong>₴<span id="serverPrice"></span>/міс</strong>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Операційна система</label>
                            <select class="form-select" name="os" required>
                                <option value="none">Без ОС</option>
                                <option value="ubuntu-22">Ubuntu 22.04 LTS</option>
                                <option value="debian-12">Debian 12</option>
                                <option value="almalinux-9">AlmaLinux 9</option>
                                <option value="rocky-9">Rocky Linux 9</option>
                                <option value="windows-2022">Windows Server 2022 (+2000₴/міс)</option>
                                <option value="proxmox">Proxmox VE</option>
                                <option value="esxi">VMware ESXi</option>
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
                        <div class="col-12 mb-3">
                            <label class="form-label">Додаткові послуги</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="additionalIps" name="additional_ips">
                                <label class="form-check-label" for="additionalIps">
                                    Додаткові 8 IP адрес (+500₴/міс)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="backupStorage" name="backup_storage">
                                <label class="form-check-label" for="backupStorage">
                                    Резервне сховище 1TB (+1000₴/міс)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="managedService" name="managed">
                                <label class="form-check-label" for="managedService">
                                    Повне адміністрування (+3000₴/міс)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ddosProtection" name="ddos_pro">
                                <label class="form-check-label" for="ddosProtection">
                                    DDoS захист Pro до 480 Gbps (+2000₴/міс)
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
                            <label class="form-label">Компанія</label>
                            <input type="text" class="form-control" name="company">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ЄДРПОУ</label>
                            <input type="text" class="form-control" name="edrpou">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Телефон *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Коментар</label>
                            <textarea class="form-control" name="comment" rows="3" 
                                      placeholder="Особливі вимоги до конфігурації"></textarea>
                        </div>
                    </div>
                    
                    <div class="total-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Сервер:</span>
                            <span id="serverTotal">₴0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Додаткові послуги:</span>
                            <span id="additionalTotal">₴0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Знижка:</span>
                            <span class="text-success" id="discountAmount">-₴0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Всього:</span>
                            <span id="finalTotal">₴0</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Скасувати</button>
                <button type="submit" class="btn btn-primary" form="dedicatedOrderForm">
                    <i class="bi bi-check-circle me-2"></i>Підтвердити замовлення
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Підключення JS для сторінки -->
<script src="/assets/js/pages/vds-dedicated.js"></script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>-card">