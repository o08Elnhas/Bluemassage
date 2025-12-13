// assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // تحميل العروض
    loadOffers();
    
    // تهيئة القائمة المتجاوبة
    initResponsiveMenu();
});

// تحميل العروض من API
async function loadOffers() {
    try {
        const response = await fetch('api/get-offers.php');
        const data = await response.json();
        
        if (data.success && data.offers) {
            displayOffers(data.offers);
            populateOffersSelect(data.offers);
        }
    } catch (error) {
        console.error('Error loading offers:', error);
    }
}

// عرض العروض في الصفحة الرئيسية
function displayOffers(offers) {
    const container = document.getElementById('offersContainer');
    if (!container) return;
    
    container.innerHTML = '';
    
    offers.forEach(offer => {
        const card = document.createElement('div');
        card.className = 'offer-card';
        card.innerHTML = `
            <div class="offer-image">
                <i class="fas fa-spa"></i>
            </div>
            <h3>${offer.title}</h3>
            <p>${offer.description}</p>
            <div class="offer-duration">
                <i class="fas fa-clock"></i> ${offer.duration} دقيقة
            </div>
            <div class="offer-price">
                ${offer.price} ريال
            </div>
            <a href="booking.html" class="btn btn-primary">احجز الآن</a>
        `;
        container.appendChild(card);
    });
}

// ملء قائمة الخدمات في نموذج الحجز
function populateOffersSelect(offers) {
    const select = document.getElementById('offer');
    if (!select) return;
    
    offers.forEach(offer => {
        const option = document.createElement('option');
        option.value = offer.id;
        option.textContent = `${offer.title} - ${offer.price} ريال`;
        select.appendChild(option);
    });
}

// تهيئة القائمة المتجاوبة
function initResponsiveMenu() {
    const navbar = document.querySelector('.navbar');
    const menu = document.querySelector('.navbar-menu');
    
    if (!navbar || !menu) return;
    
    // إضافة زر القائمة على الأجهزة الصغيرة
    if (window.innerWidth <= 768) {
        // يمكن إضافة منطق إضافي هنا
    }
    
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            // منطق للشاشات الصغيرة
        }
    });
}

// دالة مساعدة لعرض الرسائل
function showMessage(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
        ${message}
    `;
    
    // إدراج الرسالة في أعلى الصفحة
    const firstSection = document.querySelector('section');
    if (firstSection) {
        firstSection.insertBefore(alertDiv, firstSection.firstChild);
        
        // إزالة الرسالة بعد 5 ثواني
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}
