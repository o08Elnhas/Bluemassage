<?php
// config/config.php
session_start();

// إعدادات الموقع
define('SITE_NAME', 'سبأ للمساج بجدة');
// اضبط مسار الموقع المحلي (تأكد من تطابق المجلد المحلي)
define('SITE_URL', 'http://localhost/saba_massage_center');
define('ADMIN_URL', SITE_URL . '/admin');

// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'saba_massage_center');
define('DB_USER', 'root');
define('DB_PASS', '');

// إعدادات واتساب
define('WHATSAPP_ENABLED', true);
define('WHATSAPP_NUMBER', '+966593591648');
define('WHATSAPP_MESSAGE_PREFIX', 'سبأ للمساج بجدة - ');

// إعدادات فيسبوك
define('FACEBOOK_PAGE_URL', 'facebook.com/SabaSpaCenter'); // رابط صفحة الفيسبوك
define('WHATSAPP_NUMBER_2', '+966537993624'); // الرقم الثاني
define('FACEBOOK_APP_ID', '');
define('FACEBOOK_APP_SECRET', '');
define('FACEBOOK_PIXEL_ID', '');

// إعدادات الوقت
date_default_timezone_set('Asia/Riyadh');

// تفعيل إعدادات الأمان
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE);

// إعدادات AI (افتراضية) - يمكن تجاوزها من خلال جدول الإعدادات في قاعدة البيانات
define('AI_ENABLED', false); // تعطيل افتراضي (يجب تفعيله من الإعدادات)
define('AI_PROVIDER', 'claude_haiku_4_5'); // مزود الخدمة الافتراضي
define('AI_DEFAULT_MODEL', 'claude-3-5-haiku-20241022'); // نموذج Claude الافتراضي
// ملاحظة: مفاتيح API يجب حفظها في جدول settings تحت المفتاح 'claude_api_key'
// لا تضع مفتاح API مباشرة في الكود!
// دوال مساعدة
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

function formatTime($time) {
    return date('h:i A', strtotime($time));
}

function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge badge-warning">قيد الانتظار</span>',
        'confirmed' => '<span class="badge badge-success">مؤكد</span>',
        'cancelled' => '<span class="badge badge-danger">ملغي</span>',
        'completed' => '<span class="badge badge-info">مكتمل</span>'
    ];
    return $badges[$status] ?? '<span class="badge badge-secondary">غير معروف</span>';
}
?>
