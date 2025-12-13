<?php
// api/create-booking.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طريقة الطلب غير مدعومة.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    // جمع البيانات
    $offer_id = sanitize($_POST['offer_id'] ?? '');
    $customer_name = sanitize($_POST['customer_name'] ?? '');
    $phone_number = sanitize($_POST['phone_number'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $source = sanitize($_POST['source'] ?? 'website');
    $notes = sanitize($_POST['notes'] ?? '');

    // التحقق من صحة البيانات
    if (empty($offer_id) || empty($customer_name) || empty($phone_number) || empty($address)) {
        $response['message'] = 'يرجى ملء جميع الحقول المطلوبة.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // الحصول على معلومات العرض
    $offerQuery = "SELECT title, price FROM offers WHERE id = :offer_id";
    $offerStmt = $conn->prepare($offerQuery);
    $offerStmt->bindParam(':offer_id', $offer_id);
    $offerStmt->execute();
    $offer = $offerStmt->fetch(PDO::FETCH_ASSOC);

    if (!$offer) {
        $response['message'] = 'الخدمة المختارة غير موجودة.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // إدراج الحجز في قاعدة البيانات
    $query = "INSERT INTO bookings (offer_id, customer_name, phone_number, address, source, notes) 
              VALUES (:offer_id, :customer_name, :phone_number, :address, :source, :notes)";
    $stmt = $conn->prepare($query);

    $stmt->bindParam(':offer_id', $offer_id);
    $stmt->bindParam(':customer_name', $customer_name);
    $stmt->bindParam(':phone_number', $phone_number);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':source', $source);
    $stmt->bindParam(':notes', $notes);

    if ($stmt->execute()) {
        $booking_id = $conn->lastInsertId();
        
        // إنشاء رسالة واتساب
        $whatsapp_message = createWhatsAppMessage(
            $booking_id,
            $customer_name,
            $phone_number,
            $offer['title'],
            $offer['price'],
            $address,
            $notes
        );
        
        // إرسال رسالة واتساب
        $whatsapp_sent = sendWhatsAppMessage($phone_number, $whatsapp_message);
        
        $response['success'] = true;
        $response['message'] = 'تم تسجيل حجزك بنجاح! سيتم التواصل معك عبر واتساب قريباً.';
        $response['booking_id'] = $booking_id;
        $response['whatsapp_sent'] = $whatsapp_sent;

    } else {
        $response['message'] = 'فشل في تسجيل الحجز.';
    }

} catch (Exception $e) {
    $response['message'] = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);

/**
 * إنشاء رسالة واتساب مخصصة
 */
function createWhatsAppMessage($booking_id, $name, $phone, $service, $price, $address, $notes) {
    $message = "🧘‍♀️ *طلب حجز جديد من موقع سبأ للمساج*\n\n";
    $message .= "👤 *الاسم:* $name\n";
    $message .= "📱 *الهاتف:* $phone\n";
    $message .= "💆‍♀️ *الخدمة:* $service\n";
    $message .= "💰 *السعر:* $price ريال\n";
    $message .= "📍 *العنوان:* $address\n";
    $message .= "🆔 *رقم الحجز:* #$booking_id\n";
    
    if (!empty($notes)) {
        $message .= "📝 *ملاحظات:* $notes\n";
    }
    
    $message .= "\n✅ يرجى تأكيد الحجز في أقرب وقت.";
    
    return $message;
}

/**
 * إرسال رسالة واتساب
 * ملاحظة: هذه الدالة تنشئ رابط واتساب للمستخدم لنسخ الرسالة يدويًا
 * للإرسال التلقائي، ستحتاج إلى استخدام WhatsApp Business API
 */
function sendWhatsAppMessage($phone, $message) {
    // إزالة الأحرف غير الرقمية من رقم الهاتف
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    // إذا كان الرقم يبدأ بـ 966 (السعودية)
    if (substr($phone, 0, 3) === '966') {
        $phone = $phone; // يبقى كما هو
    } elseif (substr($phone, 0, 1) === '0') {
        // إذا كان يبدأ بـ 0، استبدله بـ 966
        $phone = '966' . substr($phone, 1);
    }
    
    // إنشاء رابط واتساب
    $whatsapp_url = "https://wa.me/$phone?text=" . urlencode($message);
    
    // حفظ رابط واتساب في قاعدة البيانات (اختياري)
    // يمكن استخدام هذا الرابط لاحقًا للتواصل مع العميل
    
    return true; // نجح إنشاء الرسالة
}
?>
