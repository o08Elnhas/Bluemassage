# 🚀 دليل التثبيت السريع - Quick Start Guide

**الوقت المتوقع:** 10 دقائق  
**مستوى الصعوبة:** متوسط  
**آخر تحديث:** 13 ديسمبر 2025

---

## 📋 قائمة المحتويات:

1. [المتطلبات](#المتطلبات)
2. [الخطوات الأساسية](#الخطوات-الأساسية)
3. [الحصول على مفتاح API](#الحصول-على-مفتاح-api)
4. [التثبيت في قاعدة البيانات](#التثبيت-في-قاعدة-البيانات)
5. [الاختبار](#الاختبار)
6. [حل المشاكل](#حل-المشاكل)

---

## المتطلبات:

✅ **قبل البدء، تأكد من:**

- [ ] PHP 7.4 أو أعلى
- [ ] MySQL 5.7 أو أعلى
- [ ] curl مفعل في PHP
- [ ] الوصول إلى phpMyAdmin
- [ ] حساب Anthropic (مجاني)

---

## الخطوات الأساسية:

### ✨ الخطوة 1: تنزيل الملفات الجديدة

#### الملفات الجديدة:
```
📁 api/
   └── ai_request.php (جديد)
```

#### الملفات المعدّلة:
```
admin/dashboard.php (استبدل النسخة القديمة)
config/config.php (استبدل النسخة القديمة)
README.md (اختياري)
```

**الطريقة:**
1. حمّل ملف `api/ai_request.php` من المشروع
2. ضعه في مجلد `/api`
3. استبدل الملفات الأخرى بنسخها الجديدة

---

### ✨ الخطوة 2: تحديث قاعدة البيانات

#### أ. افتح phpMyAdmin:
```
رابط: http://localhost/phpmyadmin
قاعدة البيانات: saba_massage_center
```

#### ب. أنشئ جدول جديد:
**انسخ واحدة في علامة التبويب SQL:**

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

#### ج. أضف الإعدادات الجديدة:
```sql
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('ai_enabled', '0', 'ai'),
('ai_provider', 'claude_haiku_4_5', 'ai'),
('claude_api_key', '', 'ai');
```

**تأكد من:**
- ✅ تم إنشاء الجدول بنجاح
- ✅ تم إضافة الإعدادات بنجاح

---

### ✨ الخطوة 3: الحصول على مفتاح Claude API

#### 1. سجل في Anthropic:
```
الرابط: https://console.anthropic.com
البريد: (بريدك)
كلمة المرور: (أي كلمة)
```

#### 2. إنشاء مفتاح API:
```
1. انتقل إلى قسم "API Keys"
2. اضغط "Create Key"
3. سمِّه "saba-massage-center"
4. انسخ المفتاح بالكامل
   مثال: sk-ant-v0-abcdef1234567890...
```

⚠️ **تحذير مهم:**
- هذا المفتاح لا يظهر مرة أخرى!
- احفظه في مكان آمن
- لا تشاركه مع أحد

---

### ✨ الخطوة 4: إضافة مفتاح API في الإعدادات

#### في phpMyAdmin:

1. انتقل إلى جدول `settings`
2. جد صف `claude_api_key`
3. عدّل القيمة وأضف المفتاح:

```sql
UPDATE settings 
SET setting_value = 'sk-ant-v0-abcdef1234567890...' 
WHERE setting_key = 'claude_api_key';
```

**أو يدويًا:**
1. انقر على أيقونة التعديل
2. ألصق المفتاح في حقل "setting_value"
3. احفظ

---

### ✨ الخطوة 5: تفعيل الخدمة

#### في phpMyAdmin:

```sql
UPDATE settings 
SET setting_value = '1' 
WHERE setting_key = 'ai_enabled';
```

**أو يدويًا:**
1. جد صف `ai_enabled`
2. غير القيمة من `0` إلى `1`
3. احفظ

**التحقق:**
```sql
SELECT * FROM settings WHERE setting_key IN ('ai_enabled', 'ai_provider', 'claude_api_key');
```

يجب أن ترى:
```
ai_enabled      | 1
ai_provider     | claude_haiku_4_5
claude_api_key  | sk-ant-v0-...
```

---

## الاختبار:

### ✅ اختبار 1: التحقق من الملفات

```bash
# تحقق من وجود الملفات:
- /api/ai_request.php ✓
- /admin/dashboard.php ✓
- /config/config.php ✓
```

### ✅ اختبار 2: التحقق من قاعدة البيانات

في phpMyAdmin:
```sql
-- يجب أن ترى جدول جديد:
SHOW TABLES LIKE 'ai_requests';

-- يجب أن تكون الإعدادات موجودة:
SELECT * FROM settings WHERE setting_group = 'ai';
```

### ✅ اختبار 3: اختبار الزر في لوحة التحكم

1. افتح لوحة التحكم:
   ```
   http://localhost/saba_massage_center/admin/login.php
   ```

2. سجل دخول:
   ```
   المستخدم: admin
   كلمة المرور: admin123
   ```

3. ادخل إلى الرئيسية (Dashboard)

4. يجب أن تجد زر أزرق جديد:
   ```
   🤖 اختبار اتصال Claude AI
   ```

5. اضغط على الزر

6. أدخل نص:
   ```
   مرحبا! كيف حالك؟
   ```

7. اضغط "إرسال"

### ✅ اختبار 4: التحقق من النتيجة

**يجب أن ترى:**
- ✅ رسالة خضراء: "تم الاتصال بنجاح! ✓"
- ✅ نص الرد من Claude AI
- ✅ معلومات النموذج المستخدم
- ✅ عدد الرموز المستخدمة

**أو قد تحصل على خطأ:**
- ❌ "خدمة AI معطلة حالياً"
- ❌ "مفتاح Claude API غير موفر"
- ❌ "Invalid API key"

---

## حل المشاكل:

### ❌ مشكلة: "خدمة AI معطلة حالياً"

**السبب:** الخدمة غير مفعلة

**الحل:**
```sql
UPDATE settings SET setting_value = '1' 
WHERE setting_key = 'ai_enabled';
```

---

### ❌ مشكلة: "مفتاح Claude API غير موفر"

**السبب:** لم تضف مفتاح API

**الحل:**
```sql
UPDATE settings SET setting_value = 'sk-ant-v0-...' 
WHERE setting_key = 'claude_api_key';
```

---

### ❌ مشكلة: "Invalid API key"

**السبب:** المفتاح خاطئ أو انتهى صلاحيته

**الحل:**
1. تحقق من المفتاح في Anthropic Console
2. أنشئ مفتاح جديد
3. حدّث في الإعدادات

---

### ❌ مشكلة: الزر لا يظهر

**السبب:** لم تحدّث `dashboard.php`

**الحل:**
1. استبدل `admin/dashboard.php` بنسخة جديدة
2. امسح ذاكرة المتصفح (Ctrl+Shift+Delete)
3. أعد تحميل الصفحة

---

### ❌ مشكلة: خطأ في قاعدة البيانات

**السبب:** لم تنشئ جدول `ai_requests`

**الحل:**
1. افتح phpMyAdmin
2. انسخ كود الجدول الجديد
3. اختر database → SQL
4. ألصق الكود واضغط Execute

---

## 🎉 تم الانتهاء!

إذا وصلت إلى هنا بدون أخطاء:

✅ التثبيت اكتمل بنجاح!  
✅ الخدمة جاهزة للاستخدام!  
✅ يمكنك البدء باستخدام Claude AI!

---

## 📖 الخطوات التالية:

1. **اقرأ التوثيق:**
   - `API_DOCUMENTATION.md` - لفهم API
   - `CHANGELOG.md` - لمعرفة كل التفاصيل

2. **جرّب أشياء جديدة:**
   - أرسل طلبات مختلفة
   - لاحظ الردود والأخطاء
   - تفحص جدول `ai_requests` للسجلات

3. **الأمان:**
   - احفظ مفتاح API في مكان آمن
   - لا تشاركه مع أحد
   - غيّر كلمة مرور الإدارة

---

## 💬 الدعم والمساعدة:

**للمزيد من المعلومات:**
- 📖 اقرأ `SUMMARY.md`
- 📖 اقرأ `API_DOCUMENTATION.md`
- 📖 اقرأ `CHANGELOG.md`
- 🔗 زر https://docs.anthropic.com

---

## ⏱️ ملخص الوقت:

| الخطوة | الوقت |
|-------|-------|
| تنزيل الملفات | 2 دقيقة |
| تحديث قاعدة البيانات | 3 دقائق |
| الحصول على المفتاح | 3 دقائق |
| الإضافة في الإعدادات | 2 دقيقة |
| الاختبار | 2 دقيقة |
| **المجموع** | **~12 دقيقة** |

---

**بهنيك بالاستخدام! 🎉**
