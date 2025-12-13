// assets/js/admin.js
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة التواريخ
    initDatePickers();
    
    // تهيئة جداول البيانات
    initDataTables();
    
    // معالجة النماذج
    initForms();
    
    // تحديث العدادات
    updateCounters();
    
    // تفعيل الحذف مع التأكيد
    initDeleteButtons();
});

function initDatePickers() {
    // تفعيل انتقاء التواريخ
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        input.min = new Date().toISOString().split('T')[0];
    });
}

function initDataTables() {
    // إذا كانت مكتبة DataTables موجودة
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/ar.json'
            },
            order: [[0, 'desc']],
            responsive: true
        });
    }
}

function initForms() {
    const forms = document.querySelectorAll('.ajax-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm(this);
        });
    });
}

async function submitForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // عرض حالة التحميل
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(form.action, {
            method: form.method,
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('تم الحفظ بنجاح', 'success');
            
            // إعادة التوجيه إذا كان مطلوباً
            if (result.redirect) {
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1500);
            }
            
            // إعادة تحميل الصفحة إذا كان مطلوباً
            if (result.reload) {
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        } else {
            showNotification(result.message || 'حدث خطأ أثناء الحفظ', 'error');
        }
    } catch (error) {
        showNotification('حدث خطأ في الاتصال', 'error');
        console.error('Error:', error);
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

function initDeleteButtons() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const itemName = this.getAttribute('data-name') || 'هذا العنصر';
            const deleteUrl = this.getAttribute('data-url');
            
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: `سيتم حذف ${itemName} ولا يمكن التراجع عن هذا الإجراء`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteItem(deleteUrl);
                }
            });
        });
    });
}

async function deleteItem(url) {
    try {
        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('تم الحذف بنجاح', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification(result.message || 'حدث خطأ أثناء الحذف', 'error');
        }
    } catch (error) {
        showNotification('حدث خطأ في الاتصال', 'error');
        console.error('Error:', error);
    }
}

function updateCounters() {
    // تحديث العدادات كل 30 ثانية
    setInterval(() => {
        fetch('/api/get-counters.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCounter('pendingCount', data.pending);
                    updateCounter('todayCount', data.today);
                    updateCounter('totalCount', data.total);
                }
            })
            .catch(error => console.error('Error updating counters:', error));
    }, 30000);
}

function updateCounter(elementId, value) {
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = value;
        element.classList.add('updated');
        setTimeout(() => {
            element.classList.remove('updated');
        }, 1000);
    }
}

function showNotification(message, type = 'info') {
    // استخدام SweetAlert2 إذا كان موجوداً
    if (typeof Swal !== 'undefined') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-start',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
        
        Toast.fire({
            icon: type,
            title: message
        });
    } else {
        // بديل بسيط
        alert(message);
    }
}

// دالة لإرسال رسالة واتساب
async function sendWhatsAppNotification(bookingId) {
    try {
        const response = await fetch(`/api/send-booking-notification.php?id=${bookingId}`);
        const result = await response.json();
        
        if (result.success) {
            showNotification('تم إرسال الإشعار بنجاح', 'success');
        } else {
            showNotification(result.message || 'فشل إرسال الإشعار', 'error');
        }
    } catch (error) {
        showNotification('حدث خطأ في الاتصال', 'error');
        console.error('Error:', error);
    }
}

// دالة لتحديث حالة الحجز
async function updateBookingStatus(bookingId, status) {
    try {
        const response = await fetch('/api/update-booking-status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: bookingId, status: status })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('تم تحديث الحالة بنجاح', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification(result.message || 'حدث خطأ أثناء التحديث', 'error');
        }
    } catch (error) {
        showNotification('حدث خطأ في الاتصال', 'error');
        console.error('Error:', error);
    }
}
