// vds-dedicated.js - Скрипти для сторінки виділених серверів

document.addEventListener('DOMContentLoaded', function() {
    // Ініціалізація
    initServerAnimation();
    initOrderForm();
    initAnimations();
    init3DServer();
});

// 3D анімація сервера
function init3DServer() {
    const serverChassis = document.querySelector('.server-chassis');
    const serverView = document.querySelector('.server-3d-view');
    
    if (serverChassis && serverView) {
        // Анімація обертання при русі миші
        serverView.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / centerY * -10;
            const rotateY = (x - centerX) / centerX * 10;
            
            serverChassis.style.transform = `rotateY(${rotateY}deg) rotateX(${rotateX}deg)`;
        });
        
        // Повернення до початкової позиції
        serverView.addEventListener('mouseleave', function() {
            serverChassis.style.transform = 'rotateY(-10deg) rotateX(5deg)';
        });
        
        // Анімація кнопки живлення
        const powerButton = document.querySelector('.power-button');
        if (powerButton) {
            powerButton.addEventListener('click', function() {
                this.classList.toggle('active');
                
                // Анімація "включення" сервера
                const drives = document.querySelectorAll('.drive');
                drives.forEach((drive, index) => {
                    setTimeout(() => {
                        drive.classList.add('active');
                    }, index * 100);
                });
                
                showNotification('info', 'Сервер активовано!');
            });
        }
    }
}

// Анімація дискової активності
function initServerAnimation() {
    const drives = document.querySelectorAll('.drive.active');
    
    // Випадкова активність дисків
    setInterval(() => {
        drives.forEach(drive => {
            if (Math.random() > 0.7) {
                drive.style.animationDuration = Math.random() * 2 + 1 + 's';
            }
        });
    }, 3000);
    
    // Анімація LED індикаторів
    const leds = document.querySelectorAll('.status-led');
    leds.forEach((led, index) => {
        led.style.animationDelay = index * 0.3 + 's';
    });
}

// Функція замовлення сервера
window.orderDedicated = function(serverId, serverName, serverPrice) {
    // Заповнення даних в модальному вікні
    document.getElementById('serverId').value = serverId;
    document.getElementById('selectedServer').textContent = serverName;
    document.getElementById('serverPrice').textContent = serverPrice;
    
    // Розрахунок вартості
    calculateDedicatedTotal();
    
    // Показ модального вікна
    const modal = new bootstrap.Modal(document.getElementById('dedicatedOrderModal'));
    modal.show();
};

// Розрахунок загальної вартості
function calculateDedicatedTotal() {
    const basePrice = parseFloat(document.getElementById('serverPrice').textContent) || 0;
    const billingPeriod = document.querySelector('select[name="billing_period"]').value;
    const os = document.querySelector('select[name="os"]').value;
    
    let additionalCost = 0;
    
    // Додаткова вартість за Windows
    if (os.includes('windows')) {
        additionalCost += 2000;
    }
    
    // Додаткові послуги
    if (document.getElementById('additionalIps')?.checked) {
        additionalCost += 500;
    }
    if (document.getElementById('backupStorage')?.checked) {
        additionalCost += 1000;
    }
    if (document.getElementById('managedService')?.checked) {
        additionalCost += 3000;
    }
    if (document.getElementById('ddosProtection')?.checked) {
        additionalCost += 2000;
    }
    
    // Розрахунок знижки
    let discount = 0;
    switch(parseInt(billingPeriod)) {
        case 3:
            discount = 0.05;
            break;
        case 6:
            discount = 0.10;
            break;
        case 12:
            discount = 0.15;
            break;
    }
    
    const monthlyTotal = basePrice + additionalCost;
    const periodTotal = monthlyTotal * billingPeriod;
    const discountAmount = periodTotal * discount;
    const finalTotal = periodTotal - discountAmount;
    
    // Оновлення відображення
    document.getElementById('serverTotal').textContent = `₴${periodTotal.toFixed(0)}`;
    document.getElementById('additionalTotal').textContent = `₴${(additionalCost * billingPeriod).toFixed(0)}`;
    document.getElementById('discountAmount').textContent = `-₴${discountAmount.toFixed(0)}`;
    document.getElementById('finalTotal').textContent = `₴${finalTotal.toFixed(0)}`;
}

// Обробка форми замовлення
function initOrderForm() {
    const form = document.getElementById('dedicatedOrderForm');
    
    if (form) {
        // Оновлення ціни при зміні параметрів
        form.addEventListener('change', calculateDedicatedTotal);
        
        // Відправка форми
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Валідація
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                return;
            }
            
            // Збір даних
            const formData = new FormData(this);
            const orderData = {
                server_id: formData.get('server_id'),
                os: formData.get('os'),
                billing_period: formData.get('billing_period'),
                additional_ips: formData.get('additional_ips') ? true : false,
                backup_storage: formData.get('backup_storage') ? true : false,
                managed: formData.get('managed') ? true : false,
                ddos_pro: formData.get('ddos_pro') ? true : false,
                first_name: formData.get('first_name'),
                last_name: formData.get('last_name'),
                company: formData.get('company'),
                edrpou: formData.get('edrpou'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                comment: formData.get('comment'),
                total: document.getElementById('finalTotal').textContent
            };
            
            // Показ індикатора завантаження
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Обробка...';
            
            // Відправка на сервер
            fetch('/api/orders/dedicated.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('success', 'Замовлення прийнято! Сервер буде готовий протягом 15-60 хвилин. Деталі відправлено на email.');
                    
                    // Закриття модального вікна
                    bootstrap.Modal.getInstance(document.getElementById('dedicatedOrderModal')).hide();
                    
                    // Очищення форми
                    form.reset();
                    form.classList.remove('was-validated');
                } else {
                    showNotification('error', data.message || 'Помилка при замовленні. Спробуйте ще раз.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Помилка з\'єднання. Перевірте інтернет-підключення.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
}

// Анімації при скролі
function initAnimations() {
    // Intersection Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                
                // Анімація серверних карток
                if (entry.target.classList.contains('server-card')) {
                    entry.target.style.animation = 'fadeInUp 0.5s ease forwards';
                }
                
                // Анімація use case карток
                if (entry.target.classList.contains('use-case-card')) {
                    const cards = document.querySelectorAll('.use-case-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.animation = 'fadeIn 0.5s ease forwards';
                        }, index * 100);
                    });
                }
                
                // Анімація статистики дата-центру
                if (entry.target.classList.contains('dc-stats')) {
                    animateStats();
                }
            }
        });
    }, observerOptions);
    
    // Спостереження за елементами
    document.querySelectorAll('.server-card, .use-case-card, .feature-card, .dc-stats').forEach(el => {
        observer.observe(el);
    });
    
    // Паралакс ефект
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.dedicated-hero');
        
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });
}

// Анімація статистики
function animateStats() {
    const stats = document.querySelectorAll('.dc-stats .value');
    
    stats.forEach(stat => {
        const target = parseInt(stat.textContent.replace(/\D/g, ''));
        let current = 0;
        const increment = target / 50;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            
            // Форматування залежно від типу
            if (stat.textContent.includes('%')) {
                stat.textContent = Math.floor(current) + '%';
            } else if (stat.textContent.includes('+')) {
                stat.textContent = Math.floor(current) + '+';
            } else {
                stat.textContent = Math.floor(current);
            }
        }, 30);
    });
}

// Показ повідомлень
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show notification`;
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
            <div>${message}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        max-width: 500px;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Автоматичне закриття
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Плавна прокрутка
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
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

// Додаткові стилі для анімацій
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    .notification {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .power-button.active {
        background: radial-gradient(circle, #10b981 0%, #059669 100%) !important;
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.8);
    }
`;
document.head.appendChild(style);