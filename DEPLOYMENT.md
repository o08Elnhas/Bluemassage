# 🚀 دليل التشغيل والنشر - مركز سبأ للمساج

**آخر تحديث:** 13 ديسمبر 2025  
**الإصدار:** 2.0 (Bootstrap 5.3 + Claude AI)

---

## 📋 المحتويات

1. [المتطلبات](#المتطلبات)
2. [التثبيت الأول](#التثبيت-الأول)
3. [التحديث من النسخة السابقة](#التحديث-من-النسخة-السابقة)
4. [إعدادات الإنتاج](#إعدادات-الإنتاج)
5. [اختبار النظام](#اختبار-النظام)
6. [استكشاف الأخطاء](#استكشاف-الأخطاء)
7. [النسخ الاحتياطية](#النسخ-الاحتياطية)

---

## المتطلبات

### متطلبات السيرفر
```
✓ PHP 7.4 أو أعلى (مختبر على PHP 8.0+)
✓ MySQL 5.7 أو أعلى
✓ OpenSSL (للـ HTTPS)
✓ cURL (لخدمات Claude AI)
✓ GD Library (معالجة الصور)
✓ mod_rewrite (للروابط الصديقة - اختياري)
```

### متطلبات العميل
```
✓ متصفح حديث (Chrome, Firefox, Safari, Edge)
✓ JavaScript مفعل
✓ دعم CSS3 و Flexbox
✓ RTL Support (للعربية)
```

### المكتبات والخدمات (اختيارية)
```
• WhatsApp Business API (لإرسال الإشعارات)
• Facebook App (لإعلانات فيسبوك)
• Claude AI API (لخدمات الذكاء الاصطناعي)
```

---

## التثبيت الأول

### الخطوة 1: تحضير الملفات

```bash
# نسخ الملفات إلى جذر الويب
cp -r saba_massage_center /var/www/html/

# أو على Windows
xcopy saba_massage_center C:\xampp\htdocs\ /E /I /Y
```

### الخطوة 2: إعدادات الملفات

```bash
# تعيين الأذونات (Linux)
chmod 755 /var/www/html/saba_massage_center
chmod 755 /var/www/html/saba_massage_center/uploads
chmod 755 /var/www/html/saba_massage_center/uploads/offers
chmod 755 /var/www/html/saba_massage_center/uploads/profile

# أو على Windows (تأكد من أن المستخدم يملك الصلاحيات)
```

### الخطوة 3: إعداد قاعدة البيانات

```bash
# 1. فتح phpMyAdmin
# http://localhost/phpmyadmin

# 2. إنشاء قاعدة بيانات جديدة
CREATE DATABASE saba_massage_center CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 3. استيراد الجدول من ملف SQL
# اختر قاعدة البيانات الجديدة
# ثم: استيراد > اختر sql/database.sql
```

### الخطوة 4: تكوين الاتصال

**تحرير ملف `config/database.php`:**

```php
<?php
// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');      // عنوان السيرفر (عادة localhost)
define('DB_USER', 'root');           // اسم المستخدم
define('DB_PASS', '');               // كلمة المرور
define('DB_NAME', 'saba_massage_center');  // اسم قاعدة البيانات
```

**تحرير ملف `config/config.php`:**

```php
<?php
// عنوان الموقع
define('SITE_URL', 'http://localhost/saba_massage_center/');
// أو على السيرفر
define('SITE_URL', 'https://yourdomain.com/');

// المسار المطلق للملفات
define('SITE_PATH', '/var/www/html/saba_massage_center/');
// أو على Windows
define('SITE_PATH', 'C:\\xampp\\htdocs\\saba_massage_center\\');

// بيانات WhatsApp (اختيارية)
define('WHATSAPP_API_TOKEN', 'your_token_here');
define('WHATSAPP_PHONE_ID', 'your_phone_id_here');

// بيانات Claude AI (اختيارية)
define('CLAUDE_API_KEY', 'your_api_key_here');
define('CLAUDE_API_URL', 'https://api.anthropic.com/v1/');
```

### الخطوة 5: اختبار التثبيت

```bash
# 1. افتح المتصفح واذهب إلى:
http://localhost/saba_massage_center/

# 2. لوحة التحكم:
http://localhost/saba_massage_center/admin/login.php

# 3. بيانات الدخول الافتراضية:
# المستخدم: admin
# كلمة المرور: admin123

# ⚠️ يجب تغيير كلمة المرور فوراً!
```

---

## التحديث من النسخة السابقة

### للتحديث من النسخة 1.0 إلى 2.0

#### الخطوة 1: نسخ احتياطية

```bash
# إنشاء نسخة احتياطية من قاعدة البيانات
mysqldump -u root -p saba_massage_center > backup_v1.sql

# إنشاء نسخة احتياطية من الملفات
cp -r /var/www/html/saba_massage_center /backup/saba_v1_backup/
```

#### الخطوة 2: تحديث الملفات

تحديث الملفات التالية من الإصدار الجديد:

**ملفات CSS و JavaScript:**
- `assets/css/admin.css` - ❌ **تم حذف النسخة القديمة تماماً**
- `assets/js/admin.js` - ❌ **تم إعادة كتابة بدون jQuery**

**صفحات الإدارة:**
- `admin/dashboard.php`
- `admin/bookings.php`
- `admin/offers.php`
- `admin/login.php`

**الملفات الأخرى:**
- `api/ai_request.php` - ✨ **جديد في النسخة 2.0**

#### الخطوة 3: تحديث قاعدة البيانات

```sql
-- إضافة جدول سجل طلبات AI (إذا لم يكن موجوداً)
CREATE TABLE IF NOT EXISTS ai_requests (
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

#### الخطوة 4: اختبار التحديث

```bash
# 1. امسح ذاكرة التخزين المؤقتة للمتصفح
# Ctrl+Shift+Delete (على معظم المتصفحات)

# 2. اختبر لوحة التحكم
http://localhost/saba_massage_center/admin/dashboard.php

# 3. تحقق من:
# ✓ ظهور شريط التنقل العلوي
# ✓ عمل الزر الجانبي (على الهاتف)
# ✓ الجداول تظهر بشكل صحيح
# ✓ الحذف يعمل بدون أخطاء
```

---

## إعدادات الإنتاج

### 1. الأمان

**تحديث كلمة المرور:**

```php
// في admin/login.php أو من لوحة التحكم
$newPassword = 'your_secure_password';
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

// تحديث في قاعدة البيانات:
UPDATE admins SET password_hash = '$2y$10$...' WHERE id = 1;
```

**تفعيل HTTPS:**

```php
// في config/config.php
define('SITE_URL', 'https://yourdomain.com/');

// في .htaccess (اختياري)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

**تحديث رؤوس الأمان:**

```php
// في رأس كل صفحة PHP
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
```

### 2. الأداء

**تفعيل التخزين المؤقت:**

```php
// في config/config.php
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // ساعة واحدة
```

**ضغط الملفات:**

```bash
# تثبيت Gzip على Apache
a2enmod deflate
systemctl restart apache2
```

### 3. النسخ الاحتياطية

**إعداد النسخ الاحتياطية التلقائية:**

```bash
# إنشاء سكريبت backup.sh
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/saba_massage"

# نسخ احتياطية من قاعدة البيانات
mysqldump -u root -p saba_massage_center > $BACKUP_DIR/db_$DATE.sql

# نسخ احتياطية من الملفات
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/html/saba_massage_center

# حذف النسخ القديمة (أكثر من 30 يوم)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

echo "Backup completed: $DATE"
```

**جدولة النسخ الاحتياطية:**

```bash
# إضافة Cron Job (كل يوم في الساعة 2 صباحاً)
0 2 * * * /path/to/backup.sh
```

---

## اختبار النظام

### 1. اختبار الواجهة الأمامية

```
□ عرض الصفحة الرئيسية
□ عرض قائمة الخدمات/العروض
□ عملية الحجز الكاملة
□ التحقق من الرسائل الخطأ
□ عرض النموذج على الجوال
```

### 2. اختبار لوحة التحكم

```
□ تسجيل الدخول بنجاح
□ عرض لوحة التحكم
□ عرض الحجوزات
□ عرض الإحصائيات
□ عملية الحذف (مع تأكيد)
□ تعديل البيانات
□ عرض الشريط الجانبي على الجوال
```

### 3. اختبار Bootstrap 5 (جديد)

```
□ الشريط العلوي يظهر بشكل صحيح
□ زر القائمة يعمل على الجوال
□ الجداول متجاوبة
□ الأزرار بتصميم Bootstrap
□ النوافذ المنبثقة تعمل
□ الإشعارات تظهر بشكل صحيح
□ RTL يعمل للعربية
```

### 4. اختبار APIs

```
□ اختبار Claude AI (إذا تم التفعيل)
□ اختبار WhatsApp (إذا تم التفعيل)
□ اختبار Facebook Ads (إذا تم التفعيل)
```

### 5. اختبار الأمان

```
□ SQL Injection (حماية معطلة)
□ XSS (حماية معطلة)
□ CSRF (حماية معطلة)
□ Authentication (حماية معطلة)
```

---

## استكشاف الأخطاء

### مشكلة: "الجداول لا تظهر بشكل صحيح"

**الحل:**

```bash
# 1. امسح ذاكرة التخزين المؤقتة
# Ctrl+Shift+Delete

# 2. تأكد من تحميل Bootstrap CSS
# افتح أدوات المطور (F12) وتحقق من Network tab

# 3. تحقق من رسالة الأخطاء في Console
```

### مشكلة: "لا يمكن الاتصال بقاعدة البيانات"

**الحل:**

```bash
# 1. تحقق من بيانات الاتصال في config/database.php
# 2. تأكد من تشغيل MySQL
sudo systemctl status mysql

# 3. اختبر الاتصال:
mysql -u root -p -h localhost -D saba_massage_center
```

### مشكلة: "كلمة المرور المدخلة غير صحيحة"

**الحل:**

```php
// في phpMyAdmin، قم بتشفير كلمة المرور
$password = 'your_password';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo $hash; // انسخ هذا القيمة

// ثم في قاعدة البيانات:
UPDATE admins SET password_hash = 'copied_hash' WHERE id = 1;
```

### مشكلة: "الأيقونات لا تظهر"

**الحل:**

```bash
# تأكد من تحميل Font Awesome
# يجب أن يكون هناك CDN في رأس الصفحة:
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
```

---

## النسخ الاحتياطية

### النسخ اليدوية

```bash
# نسخ احتياطية من قاعدة البيانات
mysqldump -u root -p saba_massage_center > backup_$(date +%Y%m%d).sql

# نسخ احتياطية من الملفات
tar -czf saba_backup_$(date +%Y%m%d).tar.gz /var/www/html/saba_massage_center
```

### استعادة النسخة الاحتياطية

```bash
# استعادة قاعدة البيانات
mysql -u root -p saba_massage_center < backup_20251213.sql

# استعادة الملفات
tar -xzf saba_backup_20251213.tar.gz -C /var/www/html/
```

---

## معلومات الإصدار

| الإصدار | التاريخ | المميزات |
|---------|---------|---------|
| **2.0** | 13/12/2025 | Bootstrap 5.3 + Claude AI |
| 1.0 | الأصلي | النظام الأساسي |

---

## ملاحظات مهمة

⚠️ **قبل النشر على السيرفر:**

1. ✅ غيّر كلمة المرور الافتراضية
2. ✅ فعّل HTTPS/SSL
3. ✅ إعدادات قاعدة البيانات آمنة
4. ✅ أنشئ نسخة احتياطية
5. ✅ اختبر جميع الوظائف
6. ✅ راجع سجلات الأخطاء

---

## الدعم والمساعدة

**ملفات التوثيق المتاحة:**

- 📖 [README.md](README.md) - نظرة عامة
- 🚀 [QUICK_START.md](QUICK_START.md) - تثبيت سريع
- 📝 [SUMMARY.md](SUMMARY.md) - ملخص التعديلات
- 📋 [CHANGELOG.md](CHANGELOG.md) - سجل التغييرات
- 📘 [API_DOCUMENTATION.md](API_DOCUMENTATION.md) - توثيق APIs
- 🎨 [BOOTSTRAP_MIGRATION_REPORT.md](BOOTSTRAP_MIGRATION_REPORT.md) - تقرير ترحيل Bootstrap

---

**آخر تحديث:** 13 ديسمبر 2025  
**النسخة:** 2.0.0

