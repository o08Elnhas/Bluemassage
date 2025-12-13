<?php
// api/save-settings.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    $response['message'] = 'غير مصرح لك بالوصول.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طريقة الطلب غير مدعومة.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    // البيانات المرسلة
    $data = $_POST;

    // حلقة لتحديث كل إعداد
    foreach ($data as $key => $value) {
        $setting_key = sanitize($key);
        $setting_value = sanitize($value);

        // تحديد مجموعة الإعدادات (تبسيطاً)
        $setting_group = 'general';
        if (strpos($setting_key, 'whatsapp') !== false) {
            $setting_group = 'whatsapp';
        } elseif (strpos($setting_key, 'facebook') !== false) {
            $setting_group = 'facebook';
        } elseif ($setting_key === 'booking_notification') {
            $setting_group = 'notifications';
        }

        // استخدام UPSERT (INSERT ON DUPLICATE KEY UPDATE)
        $query = "INSERT INTO settings (setting_key, setting_value, setting_group) 
                  VALUES (:key, :value, :group)
                  ON DUPLICATE KEY UPDATE setting_value = :value";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':key', $setting_key);
        $stmt->bindParam(':value', $setting_value);
        $stmt->bindParam(':group', $setting_group);
        $stmt->execute();
    }

    $response['success'] = true;
    $response['message'] = 'تم حفظ الإعدادات بنجاح.';

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
