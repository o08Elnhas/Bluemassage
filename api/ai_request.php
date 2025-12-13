<?php
// api/ai_request.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/database.php';

$response = ['success' => false, 'message' => '', 'data' => null];

// التحقق من تسجيل الدخول
if (!isLoggedIn()) {
    $response['message'] = 'غير مصرح لك بالوصول.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'طريقة الطلب غير مدعومة.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// تحميل الإعدادات من قاعدة البيانات
try {
    $db = new Database();
    $conn = $db->getConnection();
    $stmt = $conn->prepare("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('ai_enabled','ai_provider','claude_api_key')");
    $stmt->execute();
    $settingsArr = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $s = [];
    foreach ($settingsArr as $row) {
        $s[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    $s = [];
}

// الحصول على الإعدادات
$ai_enabled = isset($s['ai_enabled']) ? (bool)$s['ai_enabled'] : (defined('AI_ENABLED') ? AI_ENABLED : false);
$ai_provider = $s['ai_provider'] ?? (defined('AI_PROVIDER') ? AI_PROVIDER : 'claude-3-haiku-20240307');
$claude_key = $s['claude_api_key'] ?? null;

// التحقق من تفعيل AI
if (!$ai_enabled) {
    $response['message'] = 'خدمة AI معطلة حالياً. يرجى تفعيلها من الإعدادات.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// التحقق من نص الطلب
$prompt = $_POST['prompt'] ?? '';
if (empty($prompt)) {
    $response['message'] = 'نص الطلب فارغ. يرجى إدخال نص لإرساله.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

// التعامل مع طلبات Claude AI
if (strpos($ai_provider, 'claude') !== false) {
    if (empty($claude_key)) {
        $response['message'] = 'مفتاح Claude API غير موفر. يرجى إضافته في الإعدادات.';
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // إعداد الطلب إلى Anthropic API
    $apiUrl = 'https://api.anthropic.com/v1/messages';
    // Use a valid and recent model name.
    $model = defined('AI_DEFAULT_MODEL') ? AI_DEFAULT_MODEL : 'claude-3-haiku-20240307';
    
    $payload = json_encode([
        'model' => $model,
        'max_tokens' => 1024,
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ]
    ]);

    // إرسال الطلب باستخدام cURL
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'x-api-key: ' . $claude_key,
        'anthropic-version: 2023-06-01'
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    // معالجة الأخطاء
    if ($err) {
        $response['message'] = 'خطأ في الاتصال: ' . $err;
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
        // تسجيل الخطأ في قاعدة البيانات
        try {
            $adminId = $_SESSION['admin_id'] ?? null;
            $logStmt = $conn->prepare("INSERT INTO ai_requests (admin_id, prompt, status, error_message) VALUES (?, ?, 'failed', ?)");
            $logStmt->execute([$adminId, $prompt, $err]);
        } catch (Exception $e) {
            error_log('Failed to log AI request error to DB: ' . $e->getMessage());
        }
        
        exit;
    }

    // معالجة الرد
    $responseData = json_decode($result, true);
    
    // التحقق من الخطأ في API
    if ($httpCode !== 200) {
        $errorMsg = $responseData['error']['message'] ?? 'خطأ غير معروف من API';
        $response['message'] = 'خطأ من Claude API: ' . $errorMsg;
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
        // تسجيل الخطأ
        try {
            $adminId = $_SESSION['admin_id'] ?? null;
            $logStmt = $conn->prepare("INSERT INTO ai_requests (admin_id, prompt, status, error_message) VALUES (?, ?, 'failed', ?)");
            $logStmt->execute([$adminId, $prompt, $errorMsg]);
        } catch (Exception $e) {
            error_log('Failed to log AI API error to DB: ' . $e->getMessage());
        }
        
        exit;
    }

    // استخراج الرد من الرسالة الأولى
    if (isset($responseData['content'][0]['text'])) {
        $response['success'] = true;
        $response['data'] = [
            'response' => $responseData['content'][0]['text'],
            'model' => $responseData['model'],
            'stop_reason' => $responseData['stop_reason'] ?? 'end_turn',
            'usage' => $responseData['usage'] ?? []
        ];
        
        // تسجيل الطلب الناجح
        try {
            $adminId = $_SESSION['admin_id'] ?? null;
            $responseText = $responseData['content'][0]['text'];
            $logStmt = $conn->prepare("INSERT INTO ai_requests (admin_id, prompt, response, model, status) VALUES (?, ?, ?, ?, 'completed')");
            $logStmt->execute([$adminId, $prompt, $responseText, $responseData['model']]);
        } catch (Exception $e) {
            error_log('Failed to log successful AI request to DB: ' . $e->getMessage());
        }
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// مزود غير مدعوم
$response['message'] = 'مزود AI غير مدعوم أو غير محدد.';
echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>