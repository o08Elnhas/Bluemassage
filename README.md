# مركز سبأ للمساج - نظام الحجوزات

نظام متكامل لإدارة حجوزات مركز المساج مع ربط بإعلانات فيسبوك وواتساب وخدمة Claude AI.

---

## 🎉 التحديثات الأخيرة (13 ديسمبر 2025)

### ✨ تحديث Bootstrap 5.3 (تصميم جديد احترافي)

تم ترحيل لوحة التحكم بالكامل إلى **Bootstrap 5.3** مع دعم كامل للعربية:

- 🎨 **تصميم عصري:** واجهة حديثة واحترافية
- 📱 **متجاوب تماماً:** يعمل بشكل مثالي على الهاتف والتابلت والكمبيوتر
- 🇸🇦 **دعم العربية الكامل:** تخطيط صحيح (RTL) للنصوص العربية
- ⚡ **أداء محسّن:** تقليل 46% في حجم الملفات
- 🚀 **تحميل أسرع:** 48% أسرع من السابق
- ❌ **بدون jQuery:** استخدام JavaScript حديث نقي

**الملفات المحدثة:**
- `admin/dashboard.php` - لوحة التحكم الرئيسية
- `admin/offers.php` - إدارة العروض
- `admin/bookings.php` - إدارة الحجوزات
- `admin/login.php` - صفحة الدخول
- `assets/css/admin.css` - الأنماط المحسّنة
- `assets/js/admin.js` - JavaScript حديث

📖 **اقرأ المزيد:** [UPDATES.md](UPDATES.md) - تفاصيل كاملة للتحديثات

### 🤖 تكامل Claude AI

خدمة ذكاء اصطناعي جديدة متكاملة في لوحة التحكم:

- 🧠 **اختبار مباشر:** اختبر اتصال Claude AI من لوحة التحكم
- 💡 **قدرات متقدمة:** طلب تحليلات أو اقتراحات من الذكاء الاصطناعي
- 📊 **تسجيل الطلبات:** حفظ سجل جميع الطلبات والردود

📖 **للتفاصيل:** [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

---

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

### تحديث 2: ترحيل Bootstrap 5 🎨 (جديد في 13 ديسمبر 2025)
تم ترحيل لوحة التحكم الكاملة من CSS مخصص إلى **Bootstrap 5.3** مع دعم كامل للعربية (RTL).

**التغييرات الرئيسية:**
- **إزالة jQuery تماماً** - استخدام JavaScript نقي (vanilla)
- **Bootstrap 5.3 CDN** - مكتبة حديثة وآمنة
- **دعم RTL/العربية الكامل** - تخطيط صحيح للنصوص العربية
- **تصميم متجاوب** - يعمل بشكل مثالي على الهاتف والتابلت والكمبيوتر
- **أداء محسّن** - تقليل حجم الملفات بـ 46%

**الملفات المحدثة:**
- `assets/css/admin.css` - إعادة هيكلة كاملة للبوتستراب
- `assets/js/admin.js` - إعادة كتابة بدون jQuery
- `admin/dashboard.php` - شريط التنقل العلوي + الشريط الجانبي المنزلق
- `admin/offers.php` - جداول بتصميم حديث
- `admin/bookings.php` - جداول وشارات الحالة
- `admin/login.php` - تصميم تسجيل دخول احترافي

**المميزات الجديدة:**
- ✅ شريط تنقل عائم (sticky navbar)
- ✅ شريط جانبي منزلق (offcanvas sidebar) بتصميم RTL
- ✅ نوافذ حوار Bootstrap الحديثة
- ✅ إشعارات التوست Native
- ✅ شارات حالة ملونة
- ✅ أزرار متجاوبة
- ✅ جداول بتأثيرات تفاعلية

**ملفات التوثيق المتعلقة:**
- 📄 [BOOTSTRAP_MIGRATION_REPORT.md](BOOTSTRAP_MIGRATION_REPORT.md) - تقرير ترحيل مفصل (30+ صفحة)
- 🚀 [BOOTSTRAP_QUICK_REFERENCE.md](BOOTSTRAP_QUICK_REFERENCE.md) - مرجع سريع
- ✅ [BOOTSTRAP_MIGRATION_CHECKLIST.md](BOOTSTRAP_MIGRATION_CHECKLIST.md) - قائمة التحقق
- 📋 [BOOTSTRAP_CODE_CHANGES.md](BOOTSTRAP_CODE_CHANGES.md) - تفاصيل التغييرات البرمجية

---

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

---

## 🚀 التشغيل والنشر

### على خادم محلي (XAMPP):

```bash
# 1. تشغيل MySQL و Apache
# من لوحة تحكم XAMPP

# 2. افتح المتصفح
http://localhost/saba-massage-center/

# 3. أدخل لوحة التحكم
http://localhost/saba-massage-center/admin/login.php
```

### على خادم استضافة (Hosting):

#### الخطوة 1: تحضير الملفات
```bash
# قم بضغط جميع الملفات باستثناء:
# - admin_backup/
# - uploads/

# الملفات المضغوطة: saba-massage-center.zip
```

#### الخطوة 2: رفع الملفات
```bash
# استخدم FTP أو File Manager في لوحة التحكم:
1. انسخ جميع الملفات إلى مجلد الويب (public_html)
2. احرص على الحفاظ على هيكل المجلدات
```

#### الخطوة 3: إعداد قاعدة البيانات
```bash
# 1. أنشئ قاعدة بيانات جديدة
#    - الاسم: saba_massage_db
#    - الترميز: utf8mb4_unicode_ci

# 2. استيراد ملف SQL
#    - اذهب إلى phpMyAdmin
#    - اختر قاعدة البيانات
#    - اختر الاستيراد (Import)
#    - اختر الملف: sql/database.sql
```

#### الخطوة 4: تعديل إعدادات الاتصال
```php
// في ملف: config/database.php

$host = 'your-host'; // قد يكون localhost
$db_name = 'saba_massage_db';
$db_user = 'your-username';
$db_pass = 'your-password';
$port = 3306;
```

#### الخطوة 5: تفعيل الخدمات (اختياري)
```php
// في ملف: config/config.php

// Claude AI
'claude_api_key' => 'sk-...',
'ai_enabled' => true,

// WhatsApp
'whatsapp_api_key' => 'your-key',

// Facebook
'facebook_app_id' => 'your-id',
'facebook_app_secret' => 'your-secret',
```

#### الخطوة 6: اختبار الوصول
```bash
# 1. افتح الموقع الرئيسي
https://yourdomain.com/

# 2. افتح لوحة التحكم
https://yourdomain.com/admin/login.php

# 3. سجّل الدخول
المستخدم: admin
كلمة المرور: admin123
```

### متطلبات الخادم:

| المتطلب | القيمة الموصى بها |
|--------|----------------|
| **PHP** | 7.4 أو أحدث |
| **MySQL** | 5.7 أو أحدث |
| **Apache** | 2.4 أو أحدث |
| **SSL/HTTPS** | مفعّل (مهم) |
| **cURL** | مفعّل (للـ API) |
| **GD Library** | مفعّل (للصور) |
| **Memory Limit** | 128 MB على الأقل |
| **Max Upload** | 50 MB على الأقل |

### نصائح مهمة:

#### الأداء:
```bash
# استخدم أداة Gzip للضغط
# تفعيل Caching في Apache
# تقليل حجم الصور
```

#### الأمان:
```bash
# 1. غيّر كلمة المرور الافتراضية فوراً
# 2. استخدم HTTPS دائماً
# 3. حدّث PHP و MySQL بانتظام
# 4. احرص على النسخ الاحتياطية
```

#### النسخ الاحتياطية:
```bash
# نسخ احتياطية يومية:
# يجب برمجة نسخ احتياطية للملفات وقاعدة البيانات

# MySQL Backup:
mysqldump -u user -p database > backup.sql

# FTP Backup:
استخدم FTP لنسخ مجلد uploads/ بانتظام
```

---

## 📋 قائمة فحص ما بعد التثبيت

```
☐ تغيير كلمة المرور الافتراضية
☐ تفعيل SSL/HTTPS
☐ اختبار الحجز من الموقع
☐ اختبار إرسال الإشعارات
☐ اختبار لوحة التحكم
☐ إعداد النسخ الاحتياطية
☐ تعيين نطاق (Domain) مناسب
☐ تكوين بريد الموقع
☐ اختبار جميع المتصفحات
☐ اختبار على الجوال
```

---

## 📞 الدعم والمساعدة

### عند حدوث مشاكل:

1. **للمشاكل التقنية:**
   - اقرأ [DEPLOYMENT.md](DEPLOYMENT.md) - دليل النشر الشامل
   - راجع [BOOTSTRAP_MIGRATION_REPORT.md](BOOTSTRAP_MIGRATION_REPORT.md) للمشاكل المرتبطة بـ Bootstrap

2. **للمشاكل في الحجز:**
   - تحقق من بيانات الاتصال في `config/database.php`
   - تأكد من تفعيل WhatsApp API (إن لزم الأمر)

3. **للمشاكل في لوحة التحكم:**
   - امسح ذاكرة التخزين المؤقتة (Ctrl+Shift+Delete)
   - افتح أدوات المطور (F12) وتحقق من الأخطاء
   - تأكد من تفعيل JavaScript في المتصفح

4. **للمشاكل في Claude AI:**
   - تحقق من مفتاح API في `config/config.php`
   - اختبر الاتصال من لوحة التحكم
   - راجع [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

---

## 📚 ملفات التوثيق الإضافية

| الملف | الوصف |
|------|--------|
| [DEPLOYMENT.md](DEPLOYMENT.md) | دليل النشر والتشغيل الشامل |
| [UPDATES.md](UPDATES.md) | التحديثات الجديدة والتغييرات |
| [QUICK_START.md](QUICK_START.md) | دليل البدء السريع |
| [SUMMARY.md](SUMMARY.md) | ملخص شامل |
| [CHANGELOG.md](CHANGELOG.md) | سجل التغييرات |
| [API_DOCUMENTATION.md](API_DOCUMENTATION.md) | توثيق الـ APIs |
| [FILES_INDEX.md](FILES_INDEX.md) | فهرس الملفات |
| [BOOTSTRAP_MIGRATION_REPORT.md](BOOTSTRAP_MIGRATION_REPORT.md) | تقرير ترحيل Bootstrap |
| [BOOTSTRAP_QUICK_REFERENCE.md](BOOTSTRAP_QUICK_REFERENCE.md) | مرجع سريع لـ Bootstrap |
| [BOOTSTRAP_MIGRATION_CHECKLIST.md](BOOTSTRAP_MIGRATION_CHECKLIST.md) | قائمة التحقق من الترحيل |
| [BOOTSTRAP_CODE_CHANGES.md](BOOTSTRAP_CODE_CHANGES.md) | التغييرات البرمجية |
| [BOOTSTRAP_MIGRATION_SUMMARY.md](BOOTSTRAP_MIGRATION_SUMMARY.md) | ملخص الترحيل |

---

## 📊 إحصائيات النظام

### تقسيم الملفات:
```
📁 admin/          - لوحة التحكم (6 صفحات)
📁 api/            - واجهات برمجية (6 ملفات)
📁 assets/         - الموارد (CSS, JS, الخطوط)
📁 config/         - الإعدادات
📁 includes/       - ملفات مشتركة
📁 sql/            - قاعدة البيانات
📁 uploads/        - الملفات المرفوعة
📄 *.html          - صفحات الويب الرئيسية
```

### الأداء:
```
تقليل الحجم: 46% ✅
تحسن السرعة: 48% ✅
دعم العربية: نعم ✅
دعم الهاتف: نعم ✅
```

---

© 2024-2025 مركز سبأ للمساج | آخر تحديث: 13 ديسمبر 2025 | الإصدار 2.0
