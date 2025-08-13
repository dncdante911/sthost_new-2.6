// vds-virtual.js - Скрипти для сторінки VPS/VDS серверів

document.addEventListener('DOMContentLoaded', function() {
    // Ініціалізація
    initBillingToggle();
    initServerAnimation();
    initPerformanceMonitor();
    initOrderForm();
    initAnimations();
});

// Перемикач тарифів (місячний/річний)
function initBillingToggle() {
    const billingToggle = document.querySelectorAll('input[name="billing"]');
    const monthlyPrices = document.querySelectorAll('.monthly-price');
    const yearlyPrices = document.querySelectorAll('.yearly-price');
    
    billingToggle.forEach(toggle => {
        toggle.addEventListener('change', function() {
            if (this.id === 'yearly') {
                monthlyPrices.forEach(price => {
                    price.style.display = 'none';
                });
                yearlyPrices.forEach(price => {
                    price.style.display = 'block';
                    price.style.animation = 'fadeIn 0.3s ease';
                });
            } else {
                monthlyPrices.forEach(price => {
                    price.style.display = 'block';
                    price.style.animation = 'fadeIn 0.3s ease';
                });
                yearlyPrices.forEach(price => {
                    price.style.display = 'none';
                });
            }
        });
    });
}

// Анімація серверної стійки
function initServerAnimation() {
    const serverUnits = document.querySelectorAll('.server-unit');
    
    // Випадкова активація серверів
    setInterval(() => {
        const randomIndex = Math.floor(Math.random() * serverUnits.length);
        serverUnits.forEach(unit => unit.classList.remove('active'));
        serverUnits[randomIndex].classList.add('active');
        
        // Анімація світлодіодів
        const lights = serverUnits[randomIndex].querySelectorAll('.light');
        lights.forEach((light, index) => {
            setTimeout(() => {
                light.style.animation = 'none';
                setTimeout(() => {
                    light.style.animation = 'blink 2s infinite';
                }, 10);
            }, index * 100);
        });
    }, 3000);
    
    // Hover ефект з tooltip
    serverUnits.forEach(unit => {
        unit.addEventListener('mouseenter', function() {
            const tooltip = this.dataset.tooltip;
            if (tooltip) {
                showTooltip(this, tooltip);
            }
        });
        
        unit.addEventListener('mouseleave', function() {
            hideTooltip();
        });
    });
}

// Монітор продуктивності
function initPerformanceMonitor() {
    const progressBars = document.querySelectorAll('.performance-monitor .progress-bar');
    
    // Анімація прогрес-барів
    function animateProgress() {
        progressBars.forEach(bar => {
            const currentWidth = parseInt(bar.style.width);
            const variation = Math.random() * 20 - 10; // ±10%
            let newWidth = currentWidth + variation;
            
            // Обмеження значень
            newWidth = Math.max(20, Math.min(80, newWidth));
            
            bar.style.width = newWidth + '%';
            
            // Зміна кольору в залежності від навантаження
            if (newWidth > 70) {
                bar.style.background = 'linear-gradient(90deg, #ef4444 0%, #f87171 100%)';
            } else if (newWidth > 50) {
                bar.style.background = 'linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%)';
            } else {
                bar.style.background = 'linear-gradient(90deg, #10b981 0%, #34d399 100%)';
            }
        });
    }
    
    // Оновлення кожні 2 секунди
    setInterval(animateProgress, 2000);
}

// Функція замовлення VPS
window.orderVPS = function(planId, planName, planPrice) {
    // Заповнення даних в модальному вікні
    document.getElementById('vpsPlanId').value = planId;
    document.getElementById('vpsSelectedPlan').textContent = planName;
    document.getElementById('vpsPlanPrice').textContent = planPrice;
    
    // Розрахунок вартості
    calculateVPSTotal();
    
    // Показ модального вікна
    const modal = new bootstrap.Modal(document.getElementById('vpsOrderModal'));
    modal.show();
};

// Розрахунок загальної вартості VPS
function calculateVPSTotal() {
    const basePrice = parseFloat(document.getElementById('vpsPlanPrice').textContent) || 0;
    const billingPeriod = document.querySelector('select[name="billing_period"]').value;
    const os = document.querySelector('select[name="os"]').value;
    
    let additionalCost = 0;
    
    // Додаткова вартість за Windows
    if (os.includes('windows')) {
        additionalCost += 500;
    }
    
    // Додаткові опції
    if (document.getElementById('additionalIp').checked) {
        additionalCost += 150;
    }
    if (document.getElementById('dailyBackup').checked) {
        additionalCost += 200;
    }
    if (document.getElementById('managedService').checked) {
        additionalCost += 500;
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
    document.getElementById('vpsTotal').textContent = `₴${periodTotal.toFixed(0)}`;
    document.getElementById('vpsOptions').textContent = `₴${(additionalCost * billingPeriod).toFixed(0)}`;
    document.getElementById('vpsDiscount').textContent = `-₴${discountAmount.toFixed(0)}`;
    document.getElementById('vpsFinalTotal').textContent = `₴${finalTotal.toFixed(0)}`;
}

// Обробка форми замовлення
function initOrderForm() {
    const form = document.getElementById('vpsOrderForm');
    
    if (form) {
        // Оновлення ціни при зміні параметрів
        form.addEventListener('change', calculateVPSTotal);
        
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
                plan_id: formData.get('plan_id'),
                os: formData.get('os'),
                billing_period: formData.get('billing_period'),
                hostname: formData.get('hostname'),
                root_password: formData.get('root_password'),
                additional_ip: formData.get('additional_ip') ? true : false,
                daily_backup: formData.get('daily_backup') ? true : false,
                managed: formData.get('managed') ? true : false,
                first_name: formData.get('first_name'),
                last_name: formData.get('last_name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                total: document.getElementById('vpsFinalTotal').textContent
            };
            
            // Показ індикатора завантаження
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Обробка...';
            
            // Відправка на сервер
            fetch('/api/orders/vps.php', {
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
                    showNotification('success', 'VPS сервер буде активовано протягом 60 секунд! Дані для доступу відправлено на email.');
                    
                    // Закриття модального вікна
                    bootstrap.Modal.getInstance(document.getElementById('vpsOrderModal')).hide();
                    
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

// Показ tooltip
function showTooltip(element, text) {
    const tooltip = document.createElement('div');
    tooltip.className = 'custom-tooltip';
    tooltip.textContent = text;
    tooltip.style.cssText = `
        position: absolute;
        background: #1f2937;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.875rem;
        white-space: nowrap;
        z-index: 1000;
        pointer-events: none;
    `;
    
    document.body.appendChild(tooltip);
    
    const rect = element.getBoundingClientRect();
    tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
}

function hideTooltip() {
    const tooltip = document.querySelector('.custom-tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

// Показ повідомлень
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show notification`;
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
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
                
                // Послідовна анімація для план-карток
                if (entry.target.classList.contains('vps-plan-card')) {
                    const cards = document.querySelectorAll('.vps-plan-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.animation = 'fadeInUp 0.5s ease forwards';
                        }, index * 100);
                    });
                }
                
                // Анімація для OS карток
                if (entry.target.classList.contains('os-card')) {
                    const cards = document.querySelectorAll('.os-card');
                    cards.forEach((card, index) => {
                        setTimeout(() => {
                            card.style.animation = 'fadeIn 0.5s ease forwards';
                        }, index * 50);
                    });
                }
            }
        });
    }, observerOptions);
    
    // Спостереження за елементами
    document.querySelectorAll('.vps-plan-card, .os-card, .feature-card').forEach(el => {
        observer.observe(el);
    });
    
    // Паралакс ефект для hero
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.vps-hero');
        
        if (hero) {
            hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });
}

// Анімація при наведенні на OS картки
document.querySelectorAll('.os-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        const logo = this.querySelector('.os-logo');
        if (logo) {
            logo.style.animation = 'bounce 0.5s ease';
        }
    });
    
    card.addEventListener('mouseleave', function() {
        const logo = this.querySelector('.os-logo');
        if (logo) {
            logo.style.animation = '';
        }
    });
});

// Плавна прокрутка до якорів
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
    
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    .notification {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
`;
document.head.appendChild(style);