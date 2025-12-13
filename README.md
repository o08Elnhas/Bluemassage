# مركز سبأ للمساج - نظام الحجوزات

نظام متكامل لإدارة حجوزات مركز المساج مع ربط بإعلانات فيسبوك وواتساب وخدمة Claude AI.

## 📚 الملفات التوثيقية الجديدة:

### للتثبيت السريع:
- 🚀 [**QUICK_START.md**](QUICK_START.md) - دليل التثبيت السريع (10 دقائق)

### للتفاصيل الكاملة:
- 📝 [**SUMMARY.md**](SUMMARY.md) - ملخص شامل للتعديلات
- 📖 [**CHANGELOG.md**](CHANGELOG.md) - سجل كامل للتغييرات
- 📘 [**API_DOCUMENTATION.md**](API_DOCUMENTATION.md) - توثيق Claude AI API
- 📑 [**FILES_INDEX.md**](FILES_INDEX.md) - فهرس الملفات والتعديلات

---

## المميزات:

### للمستخدمين:
- عرض العروض والخدمات
- حجز موعد عبر الموقع
- إرسال تأكيد الحجز عبر واتساب (يتطلب إعداد API)
- اختيار وقت وتاريخ مناسب

### للإدارة:
- لوحة تحكم شاملة
- إدارة الحجوزات (عرض، تأكيد، إلغاء)
- إدارة العروض والخدمات
- ربط بإعلانات فيسبوك (يتطلب إعداد API)
- إحصائيات وتقارير
- إعدادات متقدمة
- ✨ **اختبار Claude AI مباشر من لوحة التحكم** (جديد)

## المتطلبات:

1. سيرفر يدعم PHP 7.4 أو أعلى
2. قاعدة بيانات MySQL 5.7 أو أعلى
3. SSL Certificate (للاتصال الآمن بـ APIs)
4. curl مفعل في PHP (لخدمة Claude AI)

## التثبيت:

### للمستخدمين الجدد:
👉 **اتبع دليل التثبيت السريع:** [QUICK_START.md](QUICK_START.md)

### للمستخدمين القدماء:
1. قم بقراءة [SUMMARY.md](SUMMARY.md) للملخص السريع
2. اتبع خطوات [QUICK_START.md](QUICK_START.md) للتحديث
3. استشر [CHANGELOG.md](CHANGELOG.md) للتفاصيل الكاملة

### الخطوات الأساسية:
1. **تحميل الملفات:** قم بفك ضغط الملف ونسخ محتوياته إلى مجلد المشروع على السيرفر (مثل `htdocs` أو `www`).
2. **إعداد قاعدة البيانات:**
   - افتح phpMyAdmin أو أي أداة لإدارة قواعد البيانات.
   - أنشئ قاعدة بيانات جديدة باسم `saba_massage_center`.
   - استورد ملف `sql/database.sql` لإنشاء الجداول والبيانات الأولية.
3. **تكوين الاتصال:**
   - عدل ملف `config/database.php` وأدخل بيانات الاتصال بقاعدة البيانات (إذا كانت مختلفة عن الافتراضية).
   - عدل ملف `config/config.php` لتعيين `SITE_URL` وإعدادات أخرى.
4. **اختبار النظام:**
   - افتح الموقع في المتصفح: `http://localhost/saba-massage-center` (أو مسار سيرفرك).
   - للوحة التحكم: `http://localhost/saba-massage-center/admin/login.php`
   - بيانات الدخول الافتراضية:
     - المستخدم: `admin`
     - كلمة المرور: `admin123` (يجب تغييرها فوراً بعد التثبيت)

## ملاحظة هامة:
كلمة المرور الافتراضية `admin123` في ملف `sql/database.sql` هي قيمة مشفرة (Hash) يجب أن تتطابق مع التشفير المستخدم في ملف `admin/login.php`. القيمة الافتراضية في ملف SQL هي `$2y$10$YourHashedPasswordHere` وهي قيمة وهمية. **يجب عليك تشفير كلمة المرور الخاصة بك باستخدام `password_hash('admin123', PASSWORD_BCRYPT)` وتحديث القيمة في ملف `sql/database.sql` قبل الاستيراد.**

## التحديثات والتغييرات الجديدة:

### تحديث 1: دعم Claude AI ✨ (جديد في 13 ديسمبر 2025)
تم إضافة تكامل جديد مع Claude AI لاختبار واستخدام نماذج الذكاء الاصطناعي.

**التغييرات:**
- **ملف جديد:** `api/ai_request.php` - واجهة برمجية للتواصل مع خدمات Claude AI
- **تحديث:** `admin/dashboard.php` - إضافة زر "اختبار اتصال Claude AI" في لوحة التحكم
- **Modal اختبار AI:** واجهة تفاعلية لاختبار الاتصال بـ Claude AI مباشرة من لوحة التحكم
- **جدول جديد:** `ai_requests` في قاعدة البيانات لتسجيل جميع طلبات AI والردود

**المميزات:**
- إختبار الاتصال بـ Claude AI
- إرسال طلبات نصية واستقبال الردود
- عرض النتائج في واجهة سهلة الاستخدام
- دعم التحقق من صلاحيات المسؤول قبل الوصول
- تسجيل كامل الطلبات والردود في قاعدة البيانات

**الإعدادات المطلوبة:**
- `ai_enabled`: تفعيل/تعطيل خدمة AI (قيمة افتراضية: معطلة)

- `ai_provider`: نوع مزود الخدمة (مثل: claude_haiku_4_5)
- `claude_api_key`: مفتاح API الخاص بـ Claude (يجب إضافته يدويًا)

**هيكل جدول ai_requests:**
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

---

## الربط مع APIs:

### واتساب:
1. سجل في WhatsApp Business API.
2. احصل على Token ورقم الهاتف.
3. عدل إعدادات واتساب في ملف `config/config.php` وفي لوحة التحكم.

### فيسبوك:
1. أنشئ تطبيق فيسبوك.
2. احصل على App ID و App Secret.
3. أضفها في ملف `config/config.php` وفي لوحة التحكم.
4. أضف كود Pixel في صفحات الموقع (إذا لزم الأمر).

## الأمان:
- استخدم HTTPS.
- غيّر بيانات الدخول الافتراضية.
- احفظ نسخة احتياطية دورية.

© 2024 مركز سبأ للمساج
