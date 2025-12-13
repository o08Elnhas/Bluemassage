<?php
// admin/settings.php
require_once '../config/config.php';
require_once '../config/database.php';

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    redirect('login.php');
}

$db = new Database();
$conn = $db->getConnection();

// الحصول على الإعدادات
$query = "SELECT * FROM settings";
$stmt = $conn->prepare($query);
$stmt->execute();
$settingsArray = $stmt->fetchAll(PDO::FETCH_ASSOC);

// تحويل الإعدادات إلى مصفوفة مفتاح-قيمة
$settings = [];
foreach ($settingsArray as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات - مركز سبأ للمساج</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-container">
    <!-- الشريط الجانبي -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-spa"></i> <span>سبأ</span></h2>
            <p>لوحة التحكم</p>
        </div>
        
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> <span>الرئيسية</span></a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar"></i> <span>الحجوزات</span></a></li>
                <li><a href="offers.php"><i class="fas fa-gift"></i> <span>العروض</span></a></li>
                <li><a href="facebook-ads.php"><i class="fab fa-facebook"></i> <span>فيسبوك</span></a></li>
                <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> <span>الإعدادات</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>تسجيل الخروج</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="admin-main">
        <!-- رأس الصفحة -->
        <div class="admin-header">
            <h1><i class="fas fa-cog"></i> الإعدادات</h1>
            <div class="admin-user">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['admin_name'] ?? 'مدير'; ?></span>
            </div>
        </div>

        <!-- الإعدادات العامة -->
        <div class="admin-section">
            <h2><i class="fas fa-globe"></i> الإعدادات العامة</h2>
            
            <form class="ajax-form" action="api/save-settings.php" method="POST">
                <div class="form-group">
                    <label class="form-label">اسم الموقع</label>
                    <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="site_email" class="form-control" value="<?php echo htmlspecialchars($settings['site_email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="tel" name="site_phone" class="form-control" value="<?php echo htmlspecialchars($settings['site_phone'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">العنوان</label>
                    <input type="text" name="site_address" class="form-control" value="<?php echo htmlspecialchars($settings['site_address'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">ساعات العمل</label>
                    <input type="text" name="working_hours" class="form-control" value="<?php echo htmlspecialchars($settings['working_hours'] ?? ''); ?>" placeholder="مثال: 9:00 صباحاً - 10:00 مساءً">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> حفظ الإعدادات
                </button>
            </form>
        </div>

        <!-- إعدادات واتساب -->
        <div class="admin-section">
            <h2><i class="fab fa-whatsapp"></i> إعدادات واتساب</h2>
            
            <form class="ajax-form" action="api/save-settings.php" method="POST">
                <div class="form-group">
                    <label class="form-label">رقم واتساب</label>
                    <input type="tel" name="whatsapp_number" class="form-control" value="<?php echo htmlspecialchars($settings['whatsapp_number'] ?? ''); ?>" required>
                    <small style="color: #666;">أدخل الرقم بصيغة دولية مثل: +966123456789</small>
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="booking_notification" name="booking_notification" value="1" <?php echo ($settings['booking_notification'] ?? 0) ? 'checked' : ''; ?>>
                    <label for="booking_notification">تفعيل إشعارات الحجز عبر واتساب</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> حفظ الإعدادات
                </button>
            </form>
        </div>

        <!-- إعدادات الأمان -->
        <div class="admin-section">
            <h2><i class="fas fa-lock"></i> إعدادات الأمان</h2>
            
            <form class="ajax-form" action="api/change-password.php" method="POST">
                <div class="form-group">
                    <label class="form-label">كلمة المرور الحالية</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> تغيير كلمة المرور
                </button>
            </form>
        </div>

        <!-- إعدادات AI -->
        <div class="admin-section">
            <h2><i class="fas fa-robot"></i> إعدادات AI</h2>
            
            <form class="ajax-form" action="api/save-settings.php" method="POST">
                <div class="form-group checkbox">
                    <input type="checkbox" id="ai_enabled" name="ai_enabled" value="1" <?php echo ((isset($settings['ai_enabled']) && $settings['ai_enabled']) || (defined('AI_ENABLED') && AI_ENABLED)) ? 'checked' : ''; ?>>
                    <label for="ai_enabled">تفعيل Claude Haiku 4.5 لجميع العملاء</label>
                </div>

                <div class="form-group">
                    <label class="form-label">مزود AI (افتراضي)</label>
                    <input type="text" name="ai_provider" class="form-control" value="<?php echo htmlspecialchars($settings['ai_provider'] ?? (defined('AI_PROVIDER') ? AI_PROVIDER : 'claude_haiku_4_5')); ?>" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">مفتاح API لـ Claude (سري)</label>
                    <input type="password" name="claude_api_key" class="form-control" value="<?php echo htmlspecialchars($settings['claude_api_key'] ?? ''); ?>">
                    <small style="color:#666;">أدخل مفتاح API الخاص بمزود Claude هنا. اتركه فارغاً لاستخدام وضع الاختبار.</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> حفظ إعدادات AI
                </button>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
