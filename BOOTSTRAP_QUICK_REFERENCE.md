# Bootstrap 5 Admin Panel - Quick Reference

## ✅ Migration Complete

All main admin pages have been successfully migrated to **Bootstrap 5.3** with full RTL support.

---

## 📦 What Changed

### Files Updated (6 Total)

| File | Changes |
|------|---------|
| **assets/css/admin.css** | Complete refactor - Bootstrap 5 overrides only |
| **assets/js/admin.js** | Rewritten - No jQuery, Bootstrap 5 compatible |
| **admin/dashboard.php** | Full Bootstrap 5 - Navbar, Offcanvas, Grid |
| **admin/offers.php** | Full Bootstrap 5 - Tables, Badges, Modals |
| **admin/bookings.php** | Full Bootstrap 5 - Tables, Status Badges |
| **admin/login.php** | Bootstrap 5 Form Styling - Gradient Background |

---

## 🎯 Key Features

### ✨ New Components
- ✅ **Sticky Navbar** - Top navigation with hamburger menu
- ✅ **Offcanvas Sidebar** - Right-side menu (RTL-ready)
- ✅ **Bootstrap Modals** - Delete confirmation dialogs
- ✅ **Bootstrap Toasts** - Notification messages
- ✅ **Responsive Grid** - Works on all devices
- ✅ **Status Badges** - Color-coded with Bootstrap classes
- ✅ **Bootstrap Tables** - Hover effects, borders, responsive

### 🛠 Maintained Features
- ✅ AJAX delete functionality
- ✅ Form validation
- ✅ WhatsApp notifications
- ✅ Booking status updates
- ✅ AI Claude integration
- ✅ All PHP backend logic
- ✅ Security measures

---

## 🌍 RTL/Arabic Support

✅ **Full RTL Support Enabled**
- Sidebar appears on **right side**
- Text is **right-aligned**
- Bootstrap RTL CSS included
- All components tested in RTL mode

---

## 📱 Responsive Design

```
Mobile (320px)      → Single column tables
Tablet (768px)      → 2-column layout
Desktop (1024px+)   → Full layout with sidebar
```

---

## 🎨 Color Scheme

```css
Primary:        #8B4513 (Brown)
Primary Dark:   #5D2906 (Dark Brown)
Accent:         #FF9800 (Orange)
Success:        #28a745 (Green)
Danger:         #dc3545 (Red)
Warning:        #ffc107 (Yellow)
Info:           #17a2b8 (Blue)
```

---

## 📚 Bootstrap CDN Links

```html
<!-- CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">

<!-- JavaScript Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

---

## 🔧 Common Bootstrap Classes Used

### Layout
```html
<div class="container-fluid">           <!-- Full width container -->
<div class="row g-4">                   <!-- Grid row with gap -->
<div class="col-md-6 col-lg-3">         <!-- Responsive columns -->
<div class="main-content">              <!-- Page content wrapper -->
```

### Typography
```html
<h1>Heading</h1>                        <!-- h1-h6 -->
<p class="text-muted">Muted text</p>    <!-- Text colors -->
<span class="d-none d-md-inline">Show on tablet+</span>  <!-- Responsive display -->
```

### Tables
```html
<table class="table table-hover table-bordered">
    <thead>...</thead>
    <tbody>...</tbody>
</table>
```

### Buttons
```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-sm btn-warning">Small Warning</button>
<button class="btn btn-danger btn-delete">Delete</button>
```

### Badges
```html
<span class="badge bg-success">Active</span>
<span class="badge bg-danger">Inactive</span>
<span class="badge bg-warning">Pending</span>
```

### Forms
```html
<div class="mb-3">                                  <!-- Form group -->
    <label for="input" class="form-label">Label</label>
    <input type="text" class="form-control" id="input">
</div>

<select class="form-select">                    <!-- Select dropdown -->
    <option>Choose...</option>
</select>
```

### Modals
```html
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">...</div>
            <div class="modal-body">...</div>
            <div class="modal-footer">...</div>
        </div>
    </div>
</div>

<!-- Trigger Modal -->
<button data-bs-toggle="modal" data-bs-target="#myModal">Open Modal</button>
```

### Navbar
```html
<nav class="navbar sticky-top mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0">Brand</span>
        <button class="btn btn-sm" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>
```

### Offcanvas (Sidebar)
```html
<div class="offcanvas offcanvas-end" tabindex="-1" id="sidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Sidebar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column">
            <a class="nav-link active" href="#">Home</a>
            <a class="nav-link" href="#">Link</a>
        </nav>
    </div>
</div>
```

---

## 🎛 JavaScript Utilities

### Modal Control
```javascript
// Show modal
const modal = new bootstrap.Modal(document.getElementById('myModal'));
modal.show();

// Hide modal
modal.hide();

// Toggle modal
modal.toggle();
```

### Offcanvas Control
```javascript
// Show offcanvas
const offcanvas = new bootstrap.Offcanvas(document.getElementById('sidebar'));
offcanvas.show();

// Hide offcanvas
offcanvas.hide();
```

### Toast Notifications
```javascript
// Bootstrap Toast
const toast = new bootstrap.Toast(document.getElementById('myToast'));
toast.show();

// Via admin.js function
showNotification('Message', 'success');
showNotification('Error message', 'error');
```

### Delete with Modal
```javascript
// Automatically handled by admin.js
button.classList.add('btn-delete');
button.setAttribute('data-url', '/api/delete.php?id=123');
button.setAttribute('data-name', 'Item Name');
```

---

## 🚀 How to Add More Pages

Copy this template to any new admin page:

```php
<?php
require_once '../config/config.php';
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Your PHP logic here
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    
    <!-- Icons & Font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
    
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar sticky-top mb-4">
        <div class="container-fluid">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mb-0">
                <i class="fas fa-spa"></i> مركز سبأ
            </span>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="adminSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">
                <i class="fas fa-spa"></i> لوحة التحكم
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="nav flex-column">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i> <span>الرئيسية</span>
                </a>
                <a href="bookings.php" class="nav-link">
                    <i class="fas fa-calendar"></i> <span>الحجوزات</span>
                </a>
                <a href="offers.php" class="nav-link">
                    <i class="fas fa-gift"></i> <span>العروض</span>
                </a>
                <hr>
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="page-header mb-5">
                <h1><i class="fas fa-icon"></i> Page Title</h1>
            </div>

            <!-- Your Content Here -->
            <div class="admin-section">
                <!-- Content -->
            </div>
        </div>
    </main>

    <!-- Modals -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" dir="rtl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-end">
                    <p>سيتم حذف <strong id="deleteItemName"></strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="position-fixed bottom-0 start-0 p-3"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
```

---

## ❓ FAQ

**Q: Do I need jQuery?**  
A: No, Bootstrap 5 works with vanilla JavaScript.

**Q: Is RTL supported?**  
A: Yes, fully supported via `bootstrap.rtl.min.css`

**Q: Can I customize colors?**  
A: Yes, modify `admin.css` or use CSS variables in `:root`

**Q: How do I add new buttons?**  
A: Use Bootstrap classes: `<button class="btn btn-primary">Click</button>`

**Q: How do I make responsive tables?**  
A: Wrap in `<div class="table-responsive">` for mobile scrolling

**Q: How do I make a modal?**  
A: Use `<div class="modal fade" id="myModal">` structure above

**Q: How do I show notifications?**  
A: Call `showNotification('Message', 'success')`

---

## 📞 Support

For issues or questions:
1. Check [Bootstrap 5 Docs](https://getbootstrap.com/)
2. Verify `admin.js` is loaded
3. Ensure Bootstrap CSS/JS are in correct order
4. Check browser console for errors

---

## 🎓 Learning Resources

- [Bootstrap 5 Official Docs](https://getbootstrap.com/docs/5.3/)
- [Bootstrap RTL Guide](https://getbootstrap.com/docs/5.3/getting-started/rtl/)
- [Bootstrap Components](https://getbootstrap.com/docs/5.3/components/)
- [Bootstrap Utilities](https://getbootstrap.com/docs/5.3/utilities/)

---

**Version:** Bootstrap 5.3.0  
**RTL Support:** ✅ Full Arabic support  
**PHP Logic:** ✅ Unchanged  
**Security:** ✅ All measures preserved  
**Status:** ✅ Production Ready

