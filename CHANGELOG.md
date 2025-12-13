# سجل التعديلات - Changelog

## الإصدار الجديد - تحديث دعم Claude AI

### التاريخ: 13 ديسمبر 2025

---

## الملفات المضافة الجديدة:

### 1. `api/ai_request.php`
- **الغرض:** واجهة برمجية (API) للتواصل مع خدمات Claude AI
- **الميزات:**
  - معالجة طلبات POST من لوحة التحكم
  - التحقق من صلاحيات المسؤول
  - قراءة إعدادات AI من قاعدة البيانات
  - دعم نماذج Claude المختلفة
  - معالجة الأخطاء والردود
  - تسجيل الطلبات في قاعدة البيانات

- **المعاملات (Parameters):**
  ```
  POST /api/ai_request.php
  prompt: النص المراد إرساله إلى Claude AI
  ```

- **الرد (Response):**
  ```json
  {
    "success": true/false,
    "message": "رسالة الحالة",
    "data": {
      "response": "رد Claude AI",
      "model": "اسم النموذج",
      "tokens_used": "عدد الرموز المستخدمة"
    }
  }
  ```

---

## الملفات المعدّلة:

### 1. `admin/dashboard.php`
**التغييرات:**
- إضافة زر جديد "اختبار اتصال Claude AI" (أزرق - #4CAF50)
- إضافة Modal (نافذة منفصلة) لواجهة اختبار AI
- إضافة JavaScript للتعامل مع الطلبات:
  - فتح/إغلاق النافذة
  - إرسال الطلبات إلى `api/ai_request.php`
  - عرض النتائج والأخطاء

**المكونات الجديدة:**
```html
<button id="testAiBtn" class="btn btn-success">
    <i class="fas fa-robot"></i> اختبار اتصال Claude AI
</button>
```

**الواجهة (Modal):**
- حقل إدخال نص (textarea) لإدخال الطلب
- منطقة عرض النتائج
- رسائل الحالة (نجاح/خطأ/قيد الانتظار)
- أزرار (إرسال، إغلاق)

---

### 2. `sql/database.sql`
**الجداول الجديدة:**

#### جدول `ai_requests`
```sql
CREATE TABLE ai_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT,
    prompt TEXT NOT NULL,
    response TEXT,
    model VARCHAR(100),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
);
```

**الأعمدة:**
- `id`: معرّف فريد للطلب
- `admin_id`: معرّف المسؤول الذي أرسل الطلب
- `prompt`: النص المرسل إلى Claude AI
- `response`: رد Claude AI
- `model`: النموذج المستخدم
- `status`: حالة الطلب (قيد الانتظار، مكتمل، فشل)
- `error_message`: رسالة الخطأ إن وجدت
- `created_at`: وقت إنشاء الطلب
- `updated_at`: وقت آخر تحديث

**الإعدادات الجديدة:**
```sql
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('ai_enabled', '0', 'ai'),
('ai_provider', 'claude_haiku_4_5', 'ai'),
('claude_api_key', '', 'ai');
```

---

### 3. `README.md`
**الإضافات:**
- قسم جديد "التحديثات والتغييرات الجديدة"
- توثيق شامل لدعم Claude AI
- شرح الميزات والإعدادات المطلوبة
- هيكل جدول ai_requests

---

## متطلبات التثبيت:

### 1. تحديث قاعدة البيانات:
```bash
# استورد الملف الجديد sql/database.sql في phpMyAdmin
# أو قم بتشغيل الأوامر يدويًا
```

### 2. الحصول على مفتاح Claude API:
- سجل في [Claude API Dashboard](https://console.anthropic.com)
- احصل على مفتاح API جديد
- انسخ المفتاح

### 3. تفعيل AI في الإعدادات:
- ادخل إلى لوحة التحكم
- انتقل إلى "الإعدادات"
- أضف مفتاح Claude API
- فعّل خدمة AI

---

## ملاحظات مهمة:

⚠️ **الأمان:**
- لا تشارك مفتاح API مع أحد
- لا تضع المفتاح في الملفات العامة
- استخدم متغيرات البيئة (Environment Variables) إذا أمكن

⚠️ **الأداء:**
- تسجيل الطلبات قد يؤثر على سرعة النظام
- يُنصح بتنظيف جدول `ai_requests` بانتظام

⚠️ **التكاليف:**
- خدمة Claude AI قد تترتب عليها تكاليف
- راقب استخدامك من خلال لوحة تحكم Anthropic

---

## الملفات المدرجة في هذا التحديث:

- ✅ `api/ai_request.php` (جديد)
- ✅ `admin/dashboard.php` (معدّل)
- ✅ `sql/database.sql` (معدّل)
- ✅ `README.md` (معدّل)
- ✅ `CHANGELOG.md` (هذا الملف)

---

## الخطوات التالية:

1. ✅ نسخ احتياطي من قاعدة البيانات
2. ✅ تحديث قاعدة البيانات بالجداول الجديدة
3. ✅ الحصول على مفتاح Claude API
4. ✅ إضافة المفتاح في الإعدادات
5. ✅ اختبار الاتصال من لوحة التحكم

---

**للمساعدة:** راجع ملف README.md للمزيد من التفاصيل.
