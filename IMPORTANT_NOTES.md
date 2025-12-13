# ⚠️ نقاط مهمة للمسؤولين

**تاريخ النشر:** 13 ديسمبر 2025  
**الحالة:** ⚠️ يجب القراءة قبل البدء

---

## 🔴 تنبيهات حرجة

### 1. ❌ تغيير كلمة المرور الافتراضية (إلزامي)

```
المستخدم: admin
كلمة المرور الحالية: admin123

⚠️ يجب تغييرها فوراً بعد التثبيت!
```

**الخطوات:**

1. سجّل الدخول بكلمة المرور الحالية
2. انتقل إلى الإعدادات
3. اختر "تغيير كلمة المرور"
4. أدخل كلمة مرور قوية جديدة
5. احفظ الإعدادات

**متطلبات كلمة المرور القوية:**
- ✅ 8 أحرف على الأقل
- ✅ تحتوي على حروف كبيرة وصغيرة
- ✅ تحتوي على أرقام
- ✅ تحتوي على رموز خاصة (!@#$%^&*)

---

### 2. 🔒 تفعيل HTTPS (إلزامي)

```
⚠️ جميع الاتصالات يجب أن تكون آمنة!
```

**على خادم محلي (XAMPP):**
```
- ليس ضروري للتطوير فقط
```

**على خادم استضافة:**
```
- اتصل بمزود الاستضافة
- اطلب شهادة SSL مجانية (Let's Encrypt)
- فعّل HTTPS في الإعدادات
- أعد توجيه HTTP إلى HTTPS
```

**كود إعادة التوجيه (.htaccess):**
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
```

---

### 3. 💾 النسخ الاحتياطية الدورية (إلزامي)

```
⚠️ احفظ نسخة احتياطية يومية!
```

**النسخ الاحتياطية الضرورية:**

#### أ) قاعدة البيانات:
```bash
# يومياً
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql

# أو استخدم phpMyAdmin:
1. افتح phpMyAdmin
2. اختر قاعدة البيانات
3. اضغط Export
4. اختر Format: SQL
5. اضغط Go
```

#### ب) الملفات:
```bash
# احفظ مجلد uploads/ يومياً
# احفظ ملفات config يومياً
# احفظ ملفات admin يومياً
```

#### ج) أتمتة النسخ الاحتياطية:

**على Linux/cPanel:**
```bash
# أنشئ ملف backup.sh:

#!/bin/bash
BACKUP_DIR="/home/username/backups"
DB_NAME="saba_massage_db"
DB_USER="db_user"
DB_PASS="db_password"
DATE=$(date +"%Y%m%d_%H%M%S")

# النسخة الاحتياطية
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql
tar -czf $BACKUP_DIR/uploads_$DATE.tar.gz /public_html/uploads/

# احذف النسخ القديمة (أكثر من 30 يوم)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

# ثم أضفه في cron:
0 2 * * * /home/username/backup.sh
```

---

## 🟠 تحذيرات مهمة

### 4. 🔍 التحقق من المتطلبات

```
قبل التثبيت، تأكد من:

☐ PHP 7.4 أو أحدث
☐ MySQL 5.7 أو أحدث
☐ Apache 2.4 أو أحدث (مع mod_rewrite)
☐ cURL مفعّل (لخدمات API)
☐ GD Library مفعّل (لمعالجة الصور)
☐ 128 MB Memory Limit على الأقل
☐ 50 MB Max Upload Size على الأقل
```

**للتحقق من إصدارات PHP:**
```
أنشئ ملف info.php:

<?php phpinfo(); ?>

ثم افتح: http://localhost/info.php
```

---

### 5. 📁 صلاحيات الملفات والمجلدات

```
الصلاحيات الصحيحة:

📁 uploads/          → 755 (للقراءة والكتابة)
📁 config/           → 750 (للقراءة فقط)
📄 config.php        → 644 (للقراءة فقط)
📄 database.php      → 644 (للقراءة فقط)
```

**على Linux:**
```bash
chmod -R 755 uploads/
chmod -R 750 config/
chmod 644 config/config.php
chmod 644 config/database.php
```

---

### 6. ⚙️ إعدادات PHP الضرورية

**في php.ini:**

```ini
; الحد الأدنى الموصى به:
memory_limit = 128M
max_execution_time = 300
post_max_size = 50M
upload_max_filesize = 50M

; مهم للأمان:
display_errors = Off
log_errors = On
error_log = /var/log/php-errors.log

; لـ Zend OPcache (تحسين الأداء):
opcache.enable = 1
opcache.memory_consumption = 128
```

---

### 7. 🗄️ إعدادات MySQL

```
الحد الأدنى الموصى به:

max_connections = 100
innodb_buffer_pool_size = 256M
innodb_log_file_size = 100M
query_cache_size = 32M
```

**لإنشاء مستخدم منفصل:**

```sql
-- قم بتشغيل في phpMyAdmin SQL:

CREATE USER 'saba_user'@'localhost' IDENTIFIED BY 'strong_password';
CREATE DATABASE saba_massage_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON saba_massage_db.* TO 'saba_user'@'localhost';
FLUSH PRIVILEGES;

-- ثم استورد الملف:
-- sql/database.sql
```

---

## 🟡 ملاحظات مهمة

### 8. 🚨 أخطاء شائعة

#### ❌ خطأ: "Access Denied to Database"
```
السبب: بيانات الاتصال غير صحيحة
الحل:
1. تحقق من config/database.php
2. تحقق من اسم المستخدم وكلمة المرور
3. تحقق من اسم قاعدة البيانات
4. أعد تشغيل MySQL
```

#### ❌ خطأ: "Class 'MySQLi' not found"
```
السبب: MySQLi غير مفعّل في PHP
الحل:
1. افتح php.ini
2. أزل تعليق: ;extension=mysqli
3. أعد تشغيل Apache
```

#### ❌ خطأ: "File Upload Not Working"
```
السبب: صلاحيات خاطئة أو حد أقصى صغير
الحل:
1. تحقق من صلاحيات uploads/
2. تحقق من upload_max_filesize في php.ini
3. تحقق من post_max_size في php.ini
```

#### ❌ خطأ: "الصفحة بطيئة جداً"
```
السبب: أداء ضعيف
الحل:
1. فعّل Caching (تحديث متصفح)
2. استخدم CDN للصور الثابتة
3. عطّل الإضافات غير الضرورية
4. تحقق من استعلامات قاعدة البيانات
```

---

### 9. 📊 مراقبة الأداء

**أدوات قياس الأداء:**

```
🔧 Google PageSpeed Insights
   https://pagespeed.web.dev

🔧 GTmetrix
   https://gtmetrix.com

🔧 WebPageTest
   https://webpagetest.org

🔧 Apache Bench (محلي)
   ab -n 100 http://localhost/
```

**الأداء المستهدف:**

```
⏱️ وقت التحميل: < 2 ثانية
📊 PageSpeed Score: > 80/100
🔍 Largest Contentful Paint: < 2.5s
🔄 Cumulative Layout Shift: < 0.1
⌨️ First Input Delay: < 100ms
```

---

### 10. 🔐 إجراءات الأمان الإضافية

#### أ) تحديثات منتظمة:
```
- حدّث PHP بانتظام
- حدّث MySQL بانتظام
- حدّث الإضافات والمكتبات
- طبّق patches الأمان فوراً
```

#### ب) مراقبة السجلات:
```
- تابع ملفات السجلات يومياً
- ابحث عن محاولات تسجيل دخول فاشلة
- ابحث عن طلبات غريبة
- لاحظ أي تغييرات غير متوقعة
```

#### ج) جدران الحماية (Firewall):
```
- فعّل جدار الحماية على السيرفر
- قيّد الوصول إلى منافذ معينة
- استخدم WAF (Web Application Firewall)
- حظر IP المريب
```

#### د) النسخ الاحتياطية المشفرة:
```
- شفّر النسخ الاحتياطية
- احفظها في مكان آمن خارج السيرفر
- اختبر استعادة النسخ الاحتياطية دورياً
```

---

## 🟢 نقاط إضافية

### 11. 📞 الاتصالات الخارجية

#### Claude AI:
```
- احصل على API Key من: https://console.anthropic.com
- أضفه في: config/config.php
- اختبره من لوحة التحكم
```

#### WhatsApp:
```
- احصل على Access Token من: https://www.twilio.com
- أو من: https://www.whatsapp.com/business/api
- أضفه في: config/config.php
```

#### Facebook Ads:
```
- أنشئ تطبيق من: https://developers.facebook.com
- احصل على App ID و App Secret
- أضفهما في: config/config.php
```

---

### 12. 📈 التوسع المستقبلي

```
🚀 يمكن إضافة:
- تطبيق موبايل
- لوحة معلومات محسّنة
- تقارير متقدمة
- نظام دفع متقدم
- ذكاء اصطناعي محسّن
- دعم لغات إضافية
```

---

## ✅ قائمة فحص ما قبل الإطلاق

```
السيرفر:
☐ PHP 7.4+ مثبت
☐ MySQL 5.7+ مثبت
☐ Apache مع mod_rewrite
☐ cURL و GD مفعّلة
☐ Memory و Upload Limits محددة

قاعدة البيانات:
☐ قاعدة بيانات مُنشأة
☐ ملف database.sql مستورد
☐ جداول موجودة (تحقق من phpMyAdmin)
☐ بيانات اختبار موجودة

الملفات:
☐ جميع الملفات محمّلة
☐ الصلاحيات صحيحة
☐ ملفات config معدّلة
☐ uploads مجلد موجود

الأمان:
☐ كلمة المرور الافتراضية غيّرت
☐ HTTPS مفعّل
☐ أول نسخة احتياطية محفوظة
☐ السجلات تُراقب

الاختبارات:
☐ الموقع يفتح بدون أخطاء
☐ لوحة التحكم تعمل
☐ الحجز يعمل
☐ الإشعارات تُرسل
☐ الصور تحمّل
☐ API يعمل (إن كان مفعّلاً)

الأداء:
☐ الموقع يحمّل بسرعة معقولة
☐ لا توجد أخطاء في Console
☐ الجوال يعمل بشكل صحيح
☐ الجداول تعمل بشكل سلس
```

---

## 🆘 طلب الدعم

**عند واجهة مشكلة:**

1. 📖 اقرأ [DEPLOYMENT.md](DEPLOYMENT.md) - Troubleshooting
2. 💻 افتح أدوات المطور (F12)
3. 🔍 ابحث عن رسائل الأخطاء
4. 📝 سجّل الخطأ الدقيق
5. 📞 تواصل مع الدعم

---

**آخر تحديث:** 13 ديسمبر 2025

