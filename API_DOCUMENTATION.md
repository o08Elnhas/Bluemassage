# توثيق API اختبار Claude AI

## المسار (Endpoint)

```
POST /api/ai_request.php
```

---

## المتطلبات:

1. **تسجيل الدخول:** يجب أن يكون المستخدم مسجلاً دخول كمسؤول
2. **طريقة الطلب:** POST
3. **نوع البيانات:** form-data أو application/x-www-form-urlencoded

---

## معاملات الطلب (Request Parameters)

| المعامل | النوع | المتطلب | الوصف |
|---------|-------|--------|--------|
| `prompt` | string | نعم | النص المراد إرساله إلى Claude AI |

### مثال على الطلب:

```bash
curl -X POST http://localhost/saba_massage_center/api/ai_request.php \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "prompt=مرحبا! ما هو اسمك؟"
```

### مثال على الطلب بـ JavaScript:

```javascript
const formData = new FormData();
formData.append('prompt', 'مرحبا! ما هو اسمك؟');

fetch('/api/ai_request.php', {
    method: 'POST',
    body: formData
})
.then(response => response.json())
.then(data => console.log(data));
```

---

## الرد (Response)

### عند النجاح (HTTP 200):

```json
{
  "success": true,
  "message": "",
  "data": {
    "response": "نص رد Claude AI هنا...",
    "model": "claude-3-5-haiku-20241022",
    "stop_reason": "end_turn",
    "usage": {
      "input_tokens": 15,
      "output_tokens": 42
    }
  }
}
```

### عند الفشل (بدون تسجيل دخول):

```json
{
  "success": false,
  "message": "غير مصرح لك بالوصول.",
  "data": null
}
```

### عند الفشل (خدمة معطلة):

```json
{
  "success": false,
  "message": "خدمة AI معطلة حالياً. يرجى تفعيلها من الإعدادات.",
  "data": null
}
```

### عند الفشل (مفتاح API ناقص):

```json
{
  "success": false,
  "message": "مفتاح Claude API غير موفر. يرجى إضافته في الإعدادات.",
  "data": null
}
```

### عند الفشل (خطأ في الاتصال):

```json
{
  "success": false,
  "message": "خطأ من Claude API: Invalid API key",
  "data": null
}
```

---

## رموز حالات HTTP

| الرمز | الوصف |
|------|--------|
| 200 | الطلب نجح (بغض النظر عن نتيجة AI) |
| 200 | الطلب فشل (يتم إرجاع رسالة خطأ في JSON) |

---

## الإعدادات المطلوبة في قاعدة البيانات

يجب أن تكون الإعدادات التالية موجودة في جدول `settings`:

```sql
SELECT * FROM settings 
WHERE setting_key IN ('ai_enabled', 'ai_provider', 'claude_api_key');
```

| المفتاح | القيمة | الوصف |
|---------|--------|--------|
| `ai_enabled` | 1 أو 0 | تفعيل/تعطيل الخدمة |
| `ai_provider` | claude_haiku_4_5 | نوع المزود |
| `claude_api_key` | sk-ant-... | مفتاح API من Anthropic |

### إضافة الإعدادات:

```php
$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)");
$stmt->execute(['claude_api_key', 'sk-ant-xxxxx', 'ai']);
$stmt->execute(['ai_enabled', '1', 'ai']);
```

---

## الخطوات الأساسية للاستخدام:

### 1. الحصول على مفتاح API

1. زر موقع [Anthropic Console](https://console.anthropic.com)
2. سجل حساب جديد أو سجل دخول
3. انتقل إلى قسم API Keys
4. أنشئ مفتاح API جديد
5. انسخ المفتاح (مثال: `sk-ant-v0-abcdef123456...`)

### 2. إضافة المفتاح في قاعدة البيانات

```sql
UPDATE settings 
SET setting_value = 'sk-ant-v0-abcdef123456...' 
WHERE setting_key = 'claude_api_key';
```

### 3. تفعيل الخدمة

```sql
UPDATE settings 
SET setting_value = '1' 
WHERE setting_key = 'ai_enabled';
```

### 4. اختبار الاتصال

- ادخل إلى لوحة التحكم
- اضغط على زر "اختبار اتصال Claude AI"
- أدخل نص اختبار (مثل: "مرحبا")
- اضغط "إرسال"

---

## معالجة الأخطاء الشائعة

### خطأ: "مفتاح Claude API غير موفر"
**الحل:** أضف مفتاح API صحيح في الإعدادات

```sql
UPDATE settings 
SET setting_value = 'sk-ant-xxxxxxxxxxxx' 
WHERE setting_key = 'claude_api_key';
```

### خطأ: "خدمة AI معطلة حالياً"
**الحل:** فعّل الخدمة

```sql
UPDATE settings 
SET setting_value = '1' 
WHERE setting_key = 'ai_enabled';
```

### خطأ: "غير مصرح لك بالوصول"
**الحل:** تأكد من تسجيل دخول كمسؤول

### خطأ: "Invalid API key"
**الحل:** تأكد من صحة مفتاح API وأنه لم ينتهِ

---

## تسجيل الطلبات والردود

جميع الطلبات الناجحة والفاشلة يتم تسجيلها تلقائياً في جدول `ai_requests`:

```sql
SELECT * FROM ai_requests ORDER BY created_at DESC LIMIT 10;
```

### هيكل جدول ai_requests:

| العمود | النوع | الوصف |
|-------|-------|--------|
| `id` | INT | معرّف فريد |
| `admin_id` | INT | معرّف المسؤول |
| `prompt` | TEXT | النص المرسل |
| `response` | TEXT | الرد من Claude |
| `model` | VARCHAR | نموذج Claude المستخدم |
| `status` | ENUM | الحالة (pending, completed, failed) |
| `error_message` | TEXT | رسالة الخطأ إن وجدت |
| `created_at` | TIMESTAMP | وقت الإنشاء |
| `updated_at` | TIMESTAMP | آخر تحديث |

---

## قيود (Limitations)

- **الحد الأقصى للرموز:** 1024 رمز في الرد
- **المصادقة:** يجب أن يكون المسؤول مسجل دخول
- **المهلة الزمنية:** 30 ثانية للانتظار على الرد
- **التنسيق:** يجب أن يكون الطلب POST

---

## الأمان

⚠️ **ملاحظات مهمة:**

1. **لا تشارك مفتاح API:** لا تضع مفتاح API في الكود العام
2. **استخدم متغيرات البيئة:** يفضل حفظ المفتاح في ملف `.env`
3. **تحقق من الصلاحيات:** تأكد من أن المستخدم مصرح به
4. **قم بتنظيف السجلات:** احذف السجلات القديمة بانتظام

---

## أمثلة عملية

### مثال 1: اختبار بسيط

```javascript
async function testAI() {
    const prompt = "ما هي أفضل ممارسات للمساج الاسترخائي؟";
    
    const formData = new FormData();
    formData.append('prompt', prompt);
    
    const response = await fetch('/api/ai_request.php', {
        method: 'POST',
        body: formData
    });
    
    const data = await response.json();
    
    if (data.success) {
        console.log("الرد:", data.data.response);
        console.log("الرموز المستخدمة:", data.data.usage);
    } else {
        console.log("الخطأ:", data.message);
    }
}
```

### مثال 2: طلب مع معالجة الأخطاء

```javascript
async function sendPrompt(text) {
    try {
        const formData = new FormData();
        formData.append('prompt', text);
        
        const response = await fetch('/api/ai_request.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error('خطأ في الشبكة');
        }
        
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message);
        }
        
        return data.data.response;
        
    } catch (error) {
        console.error('حدث خطأ:', error.message);
        return null;
    }
}
```

---

**للمزيد من المعلومات:** راجع ملف CHANGELOG.md و README.md
