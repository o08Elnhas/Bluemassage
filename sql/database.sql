-- sql/database.sql
CREATE DATABASE IF NOT EXISTS saba_massage_center;
USE saba_massage_center;

-- جدول العروض
CREATE TABLE offers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    duration INT,
    price DECIMAL(10, 2),
    image_url VARCHAR(500), -- سيتم استخدام هذا الحقل لتخزين الأيقونة/الإيموجي
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول الحجوزات
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    offer_id INT,
    customer_name VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    booking_date DATE, -- تم تغييرها لتكون اختيارية
    booking_time TIME, -- تم تغييرها لتكون اختيارية
    address TEXT, -- حقل جديد لتخزين العنوان
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    source ENUM('website', 'facebook', 'instagram', 'whatsapp', 'friend', 'other') DEFAULT 'website',
    facebook_ad_id VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (offer_id) REFERENCES offers(id) ON DELETE SET NULL
);

-- جدول المشرفين
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    full_name VARCHAR(255),
    role ENUM('super_admin', 'admin', 'viewer') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الإعدادات
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_group VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول طلبات AI (تسجيل الطلبات والردود)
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

-- إدراج بيانات أولية
-- كلمة مرور المشرف الافتراضي: admin123 (يجب تغييرها بعد التثبيت)
INSERT INTO admins (username, password_hash, email, full_name, role) 
VALUES ('admin', '$2y$10$YourHashedPasswordHere', 'admin@saba-massage.com', 'مدير النظام', 'super_admin');

-- إدراج العروض الجديدة
INSERT INTO offers (title, description, duration, price, image_url) VALUES
('جلسة المساج الكلاسيكي', 'مساج سويدي استرخائي لمدة ساعة (60 دقيقة). تركيز على العضلات الرئيسية لتخفيف التوتر واستعادة النشاط خلال ساعة واحدة، مثالية للاسترخاء اليومي.', 60, 200, '🧘‍♀️'),
('جلسة الحمام الملكي', 'حمام مغربي تقليدي. تنظيف عميق للبشرة وتجديدها باستخدام المنتجات المغربية التقليدية، لنتائج ملموسة ونضارة فائقة.', 0, 200, '👑'),
('جلسة العناية بالقدمين', 'خدمة باديكير متكاملة. خدمة متكاملة لتقشير وترطيب وتجميل القدمين، لراحة ونظافة لا مثيل لهما.', 0, 150, '🦶'),
('الجرعة العلاجية المكثفة', 'مساج علاجي لمدة ساعة ونصف (90 دقيقة). جلسة مطولة تركز على الأنسجة العميقة والمناطق التي تعاني من الشد المزمن، لتخفيف الآلام بعمق وفعالية.', 90, 280, '💪'),
('تجربة التطهير والاستشفاء (مزدوج)', 'مساج لمدة ساعة + حمام مغربي. دمج فوائد المساج المريح مع تنقية الحمام المغربي، لتحقيق استرخاء داخلي ونضارة خارجية متكاملة.', 60, 350, '🌟'),
('باقة الرفاهية الشاملة', 'باقة متكاملة من خدمات المساج والعناية.', 0, 500, '💎');

-- إدراج إعدادات افتراضية جديدة
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name', 'سبأ للمساج بجدة', 'general'),
('site_email', 'info@saba-massage.com', 'general'),
('site_phone', '+966593591648', 'general'),
('site_address', 'جدة، المملكة العربية السعودية', 'general'),
('whatsapp_number', '+966593591648', 'whatsapp'),
('whatsapp_number_2', '+966537993624', 'whatsapp'),
('working_hours', 'خدمة منزلية وفندقية راقية للرجال والنساء', 'general'),
('facebook_page', 'facebook.com/SabaSpaCenter', 'social'),
('booking_notification', '1', 'notifications'),
('facebook_pixel', '', 'facebook'),
('ai_enabled', '0', 'ai'),
('ai_provider', 'claude_haiku_4_5', 'ai'),
('claude_api_key', '', 'ai');
