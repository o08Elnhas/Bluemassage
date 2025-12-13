// assets/js/booking.js
let map;
let selectedLocation = null;

document.addEventListener('DOMContentLoaded', function() {
    const bookingForm = document.getElementById('bookingForm');
    
    if (bookingForm) {
        // تحميل العروض
        loadOffers();
        
        // تهيئة الخريطة
        initMap();
        
        // معالجة إرسال النموذج
        bookingForm.addEventListener('submit', handleBookingSubmit);
    }
});

// تحميل العروض من API
async function loadOffers() {
    try {
        const response = await fetch('api/get-offers.php');
        const data = await response.json();
        
        if (data.success && data.offers) {
            populateOffersSelect(data.offers);
        }
    } catch (error) {
        console.error('Error loading offers:', error);
    }
}

// ملء قائمة الخدمات في نموذج الحجز
function populateOffersSelect(offers) {
    const select = document.getElementById('offer');
    if (!select) return;
    
    offers.forEach(offer => {
        const option = document.createElement('option');
        option.value = offer.id;
        option.textContent = `${offer.image_url} ${offer.title} - ${offer.price} ريال`;
        select.appendChild(option);
    });
}

// تهيئة الخريطة
function initMap() {
    // إحداثيات جدة
    const jeddahCoords = [21.5433, 39.1728];
    
    map = L.map('map').setView(jeddahCoords, 12);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // إضافة marker عند النقر على الخريطة
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        // إزالة marker السابق إن وجد
        if (selectedLocation) {
            map.removeLayer(selectedLocation);
        }
        
        // إضافة marker جديد
        selectedLocation = L.marker([lat, lng]).addTo(map);
        
        // تحديث حقل العنوان بالإحداثيات
        const addressInput = document.getElementById('address');
        addressInput.value = `الموقع: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        
        // محاولة الحصول على اسم الموقع (Reverse Geocoding)
        getReverseGeocode(lat, lng);
    });
}

// الحصول على اسم الموقع من الإحداثيات
async function getReverseGeocode(lat, lng) {
    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
        const data = await response.json();
        
        if (data.address) {
            const addressInput = document.getElementById('address');
            const address = data.address.road || data.address.neighbourhood || data.address.suburb || 'جدة';
            addressInput.value = address;
        }
    } catch (error) {
        console.error('Error getting location name:', error);
    }
}

// معالجة إرسال نموذج الحجز
async function handleBookingSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // التحقق من صحة البيانات
    if (!validateBookingForm(form)) {
        return;
    }
    
    // عرض حالة التحميل
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
    submitBtn.disabled = true;
    
    try {
        // تجميع بيانات النموذج
        const formData = new FormData(form);
        
        // إرسال البيانات إلى API
        const response = await fetch('api/create-booking.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // إظهار رسالة النجاح
            showSuccessMessage('تم إرسال الحجز بنجاح! سيتم التواصل معك عبر واتساب قريباً.');
            
            // مسح النموذج
            form.reset();
            
            // إعادة التوجيه بعد ثانيتين
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 2000);
        } else {
            showErrorMessage(result.message || 'حدث خطأ أثناء الحجز');
        }
    } catch (error) {
        console.error('Error:', error);
        showErrorMessage('حدث خطأ في الاتصال بالخادم');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

// التحقق من صحة بيانات النموذج
function validateBookingForm(form) {
    const name = form.querySelector('#name').value.trim();
    const phone = form.querySelector('#phone').value.trim();
    const address = form.querySelector('#address').value.trim();
    const offer = form.querySelector('#offer').value;
    
    // التحقق من الاسم
    if (name.length < 3) {
        showErrorMessage('الاسم يجب أن يكون 3 أحرف على الأقل');
        return false;
    }
    
    // التحقق من رقم الهاتف
    const phoneRegex = /^[0-9+\-\s()]{7,}$/;
    if (!phoneRegex.test(phone)) {
        showErrorMessage('رقم الهاتف غير صحيح');
        return false;
    }
    
    // التحقق من العنوان
    if (address.length < 3) {
        showErrorMessage('العنوان مطلوب');
        return false;
    }
    
    // التحقق من الخدمة
    if (!offer) {
        showErrorMessage('يجب اختيار خدمة');
        return false;
    }
    
    return true;
}

// عرض رسالة النجاح
function showSuccessMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success';
    alertDiv.innerHTML = `
        <i class="fas fa-check-circle"></i>
        ${message}
    `;
    
    const form = document.getElementById('bookingForm');
    if (form) {
        form.insertBefore(alertDiv, form.firstChild);
    }
}

// عرض رسالة الخطأ
function showErrorMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-error';
    alertDiv.innerHTML = `
        <i class="fas fa-exclamation-circle"></i>
        ${message}
    `;
    
    const form = document.getElementById('bookingForm');
    if (form) {
        form.insertBefore(alertDiv, form.firstChild);
        
        // إزالة الرسالة بعد 5 ثواني
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}
