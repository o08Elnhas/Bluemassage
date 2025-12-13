// assets/js/admin.js - Bootstrap 5 Compatible
document.addEventListener('DOMContentLoaded', function() {
    // Initialize features
    initSidebar();
    initForms();
    initDeleteButtons();
    updateCounters();
});

/**
 * Initialize Sidebar Toggle
 */
function initSidebar() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            // Bootstrap offcanvas is handled via data-bs-toggle attribute
            // This is just for reference if custom handling is needed
        });
    }
}

/**
 * Initialize Forms with AJAX Submission
 */
function initForms() {
    const forms = document.querySelectorAll('.ajax-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitForm(this);
        });
    });
}

/**
 * Submit Form via AJAX
 */
async function submitForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(form.action, {
            method: form.method || 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('تم الحفظ بنجاح', 'success');
            
            // Redirect if needed
            if (result.redirect) {
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1500);
            }
            
            // Reload if needed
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

/**
 * Initialize Delete Buttons with Bootstrap Modal Confirmation
 */
function initDeleteButtons() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const itemName = this.getAttribute('data-name') || 'هذا العنصر';
            const deleteUrl = this.getAttribute('data-url');
            
            // Use SweetAlert2 if available, otherwise Bootstrap modal
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: `سيتم حذف ${itemName} ولا يمكن التراجع عن هذا الإجراء`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'نعم، احذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteItem(deleteUrl);
                    }
                });
            } else {
                // Fallback to Bootstrap Modal
                showDeleteModal(itemName, deleteUrl);
            }
        });
    });
}

/**
 * Bootstrap Modal Delete Confirmation
 */
function showDeleteModal(itemName, deleteUrl) {
    const modal = document.getElementById('deleteConfirmModal');
    if (!modal) {
        console.warn('Delete confirmation modal not found');
        if (confirm(`سيتم حذف ${itemName} ولا يمكن التراجع عن هذا الإجراء`)) {
            deleteItem(deleteUrl);
        }
        return;
    }
    
    // Update modal content
    document.getElementById('deleteItemName').textContent = itemName;
    document.getElementById('confirmDeleteBtn').setAttribute('data-delete-url', deleteUrl);
    
    // Show modal using Bootstrap 5
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Handle delete confirmation
    document.getElementById('confirmDeleteBtn').onclick = function() {
        bsModal.hide();
        deleteItem(deleteUrl);
    };
}

/**
 * Delete Item via AJAX
 */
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

/**
 * Update Counters (Optional - if counter API exists)
 */
function updateCounters() {
    // Update counters every 30 seconds if API exists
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

/**
 * Update Individual Counter
 */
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

/**
 * Show Notification (Toast)
 */
function showNotification(message, type = 'info') {
    // Use SweetAlert2 if available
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
        // Fallback to Bootstrap Toast
        showBootstrapToast(message, type);
    }
}

/**
 * Show Bootstrap Toast Notification
 */
function showBootstrapToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) return;
    
    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'success' ? 'bg-success' : 
                    type === 'error' ? 'bg-danger' : 'bg-info';
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center ${bgClass} text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    // Remove element after toast is hidden
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

/**
 * Send WhatsApp Notification
 */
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

/**
 * Update Booking Status
 */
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
