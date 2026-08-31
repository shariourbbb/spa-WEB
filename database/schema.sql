-- Apon Luxury Spa Database Schema
CREATE DATABASE IF NOT EXISTS apon_spa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apon_spa;

-- Admin Users
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin','editor') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(200) NOT NULL,
    title_bn VARCHAR(200) NOT NULL,
    description_en TEXT,
    description_bn TEXT,
    price DECIMAL(10,2),
    duration VARCHAR(50),
    image VARCHAR(255),
    icon VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Collection Profiles (Therapists)
CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT,
    height VARCHAR(20),
    category VARCHAR(100),
    description TEXT,
    photo VARCHAR(255),
    services TEXT,
    is_available TINYINT(1) DEFAULT 1,
    booking_open TINYINT(1) DEFAULT 1,
    is_visible TINYINT(1) DEFAULT 1,
    is_vip TINYINT(1) DEFAULT 0,
    is_new TINYINT(1) DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(100),
    service_id INT,
    profile_id INT,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE SET NULL
);

-- Subscribers
CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    type ENUM('newsletter','whatsapp','telegram') DEFAULT 'newsletter',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    image VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Packages
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_en VARCHAR(200) NOT NULL,
    title_bn VARCHAR(200) NOT NULL,
    description_en TEXT,
    description_bn TEXT,
    price DECIMAL(10,2),
    original_price DECIMAL(10,2),
    features TEXT,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    is_popular TINYINT(1) DEFAULT 0,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Site Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_group VARCHAR(50) DEFAULT 'general'
);

-- Insert default admin
INSERT INTO admin_users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$YourHashedPasswordHere', 'Administrator', 'admin@aponspa.com', 'admin');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_group) VALUES
('site_name_en', 'APON Luxury Spa', 'general'),
('site_name_bn', 'অপন লাক্সারি স্পা', 'general'),
('site_tagline', 'Relax • Refresh • Rejuvenate', 'general'),
('phone', '+880 1911-068484', 'contact'),
('whatsapp', '+8801234567890', 'contact'),
('telegram', '@aponspaofficial', 'contact'),
('email', 'info@aponspa.com', 'contact'),
('address', '123 Wellness Street, Dhaka, Bangladesh', 'contact'),
('address_bn', '১২৩ ওয়েলনেস স্ট্রিট, ঢাকা, বাংলাদেশ', 'contact'),
('saturday_thursday_hours', '10:00 AM - 10:00 PM', 'general'),
('friday_hours', '02:00 PM - 10:00 PM', 'general'),
('facebook', '#', 'social'),
('instagram', '#', 'social'),
('whatsapp_channel', '#', 'social'),
('telegram_channel', '#', 'social'),
('about_en', 'At Apon Luxury Spa & Wellness, we believe in the power of relaxation and self-care. Our mission is to provide a serene escape where you can unwind, rejuvenate and restore your inner balance.', 'about'),
('about_bn', 'আমরা বিশ্বাস করি বিশ্রাম ও আত্ম-যত্নের শক্তিতে। আমাদের লক্ষ্য একটি শান্তিপূর্ণ আশ্রয় প্রদান করা যেখানে আপনি বিশ্রাম নিতে, পুনর্জীবিত হতে এবং আপনার অভ্যন্তরীণ ভারসাম্য পুনরুদ্ধার করতে পারেন।', 'about'),
('hero_title_en', 'Experience True Relaxation', 'general'),
('hero_title_bn', 'আরাম, শান্তি ও বিলাসিতার একটি নিখুঁত অভিজ্ঞতা', 'general'),
('hero_subtitle', 'Discover the perfect blend of luxury and wellness. Your journey to a better you starts here.', 'general'),
('hero_badge', 'RELAX. REJUVENATE. RENEW.', 'hero'),
('hero_description', 'Discover the perfect blend of luxury and wellness. Your journey to a better you starts here.', 'hero'),
('about_stats_clients', '5000', 'about'),
('about_stats_services', '50', 'about'),
('about_stats_therapists', '20', 'about'),
('about_tag', 'ABOUT US', 'about'),
('about_title', 'A Sanctuary for Body Mind & Soul', 'about'),
('facility_1_title_en', 'Entrance', 'facility'),
('facility_1_title_bn', 'স্পা প্রবেশপথ', 'facility'),
('facility_1_desc_bn', 'সহজে খুঁজে পেতে ও বিরামে প্রবেশের জন্য সুন্দর প্রবেশপথ।', 'facility'),
('facility_1_icon', 'fa-door-open', 'facility'),
('facility_2_title_en', 'Reception', 'facility'),
('facility_2_title_bn', 'অভ্যর্থনা ও অপেক্ষার স্থান', 'facility'),
('facility_2_desc_bn', 'সুন্দর ও গোছানো রিসেপশন এলাকা এবং আরামদায়ক অপেক্ষার ব্যবস্থা।', 'facility'),
('facility_2_icon', 'fa-concierge-bell', 'facility'),
('facility_3_title_en', 'Treatment Room', 'facility'),
('facility_3_title_bn', 'সেবা প্রদানের কক্ষ', 'facility'),
('facility_3_desc_bn', 'পরিচ্ছন্ন, আরামদায়ক ও শান্ত পরিবেশে সেবা গ্রহণের জন্য প্রস্তুত কক্ষ।', 'facility'),
('facility_3_icon', 'fa-bed', 'facility'),
('facility_4_title_en', 'Spa Environment', 'facility'),
('facility_4_title_bn', 'স্পা পরিবেশ', 'facility'),
('facility_4_desc_bn', 'শান্ত, পরিচ্ছন্ত ও মনোরম পরিবেশ যা সম্পূর্ণ আরাম অনুভব করতে সাহায্য করে।', 'facility'),
('facility_4_icon', 'fa-leaf', 'facility'),
('facility_5_title_en', 'Parking', 'facility'),
('facility_5_title_bn', 'পার্কিং সুবিধা', 'facility'),
('facility_5_desc_bn', 'গাড়ি নিয়ে আসা অতিথিদের জন্য সুবিধাজনক পার্কিং ব্যবস্থা রয়েছে।', 'facility'),
('facility_5_icon', 'fa-parking', 'facility'),
('facility_6_title_en', 'Treatment Setup', 'facility'),
('facility_6_title_bn', 'সেবা প্রদানের প্রস্তুতি', 'facility'),
('facility_6_desc_bn', 'প্রিমিয়াম প্রোডাক্ট ও সঠিক ব্যবহার দিয়ে সেবার জন্য প্রস্তুত আমরা।', 'facility'),
('facility_6_icon', 'fa-spa', 'facility'),
('facility_7_title_en', 'Room Details', 'facility'),
('facility_7_title_bn', 'কমের বিস্তারিত', 'facility'),
('facility_7_desc_bn', 'কমের ইন্টেরিয়র, আলো, পরিবেশন ও অন্যান্য সুবিধার এক ঝলক।', 'facility'),
('facility_7_icon', 'fa-bath', 'facility'),
('trust_1_icon', 'fa-shield-alt', 'trust'),
('trust_1_title_bn', '100% পরিচিত ও মানসম্মত', 'trust'),
('trust_1_desc_en', '100% Certified & Quality Assured', 'trust'),
('trust_2_icon', 'fa-lock', 'trust'),
('trust_2_title_bn', 'সম্পূর্ণ গোপনীয়তা নিশ্চিত', 'trust'),
('trust_2_desc_en', 'Complete Privacy Guaranteed', 'trust'),
('trust_3_icon', 'fa-user-tie', 'trust'),
('trust_3_title_bn', 'প্রফেশনাল ও অভিজ্ঞ থেরাপিস্ট', 'trust'),
('trust_3_desc_en', 'Professional & Expert Therapists', 'trust'),
('trust_4_icon', 'fa-gem', 'trust'),
('trust_4_title_bn', 'প্রিমিয়াম কোয়ালিটি প্রোডাক্ট ব্যবহার', 'trust'),
('trust_4_desc_en', 'Premium Quality Products Used', 'trust'),
('cta_title_bn', 'আজই বুকিং করুন', 'cta'),
('cta_subtitle_bn', 'আপনার আরাম, আমাদের দায়িত্ব', 'cta'),
('cta_url', 'booking.php', 'cta'),
('cta_btn_text', 'BOOK NOW', 'cta'),
('footer_desc', 'Relax. Rejuvenate. Renew. Your well-being is our priority.', 'footer'),
('footer_copyright', 'All Rights Reserved.', 'footer'),
('feature_1_icon', 'fa-gem', 'features'),
('feature_1_title', 'LUXURY & COMFORT', 'features'),
('feature_1_desc', 'Premium ambiance for your ultimate relaxation.', 'features'),
('feature_2_icon', 'fa-leaf', 'features'),
('feature_2_title', 'NATURAL PRODUCTS', 'features'),
('feature_2_desc', 'We use 100% natural & organic products.', 'features'),
('feature_3_icon', 'fa-user-md', 'features'),
('feature_3_title', 'EXPERT THERAPISTS', 'features'),
('feature_3_desc', 'Certified professionals with years of experience.', 'features'),
('feature_4_icon', 'fa-heart', 'features'),
('feature_4_title', 'HOLISTIC WELLNESS', 'features'),
('feature_4_desc', 'Relax your body, calm your mind & uplift your soul.', 'features'),
('meta_title', 'APON Luxury Spa - Relax, Refresh, Rejuvenate', 'seo'),
('meta_description', 'Experience the perfect blend of luxury and wellness at Apon Luxury Spa.', 'seo'),
('meta_keywords', 'spa, luxury spa, massage, wellness, relaxation, Dhaka', 'seo'),
('holiday_text', 'Closed on Public Holidays', 'hours'),
('footer_website', 'www.aponspa.com', 'footer');

-- Insert sample services
INSERT INTO services (title_en, title_bn, description_en, description_bn, price, duration, icon) VALUES
('Swedish Massage', 'সুইডিশ মসাজ', 'Relaxes muscles, improves circulation and relieves stress.', 'পেশী শিথিল করে, রক্ত সংবহন উন্নত করে এবং চাপ দূর করে।', 3500, '60 min', 'fa-spa'),
('Facial Treatment', 'ফেশিয়াল ট্রিটমেন্ট', 'Rejuvenate your skin and bring out your natural glow.', 'আপনার ত্বককে পুনর্জীবিত করুন এবং প্রাকৃতিক উজ্জ্বলতা ফিরিয়ে আনুন।', 2500, '45 min', 'fa-face-smile'),
('Aromatherapy', 'অ্যারোমাথেরাপি', 'Natural essential oils for deep relaxation and healing.', 'গভীর বিশ্রাম ও নিরাময়ের জন্য প্রাকৃতিক অত্যাবশ্যক তেল।', 4000, '75 min', 'fa-leaf'),
('Hot Stone Therapy', 'হট স্টোন থেরাপি', 'Eases muscle tension and promotes deep relaxation.', 'পেশীর উত্তেজনা কমায় এবং গভীর বিশ্রামকে উদ্দীপিত করে।', 5000, '90 min', 'fa-fire'),
('Body Scrub', 'বডি স্ক্রাব', 'Exfoliate and nourish your skin for a silky smooth feel.', 'মসৃণ অনুভূতির জন্য আপনার ত্বককে এক্সফোলিয়েট ও পুষ্টি দিন।', 3000, '45 min', 'fa-wind'),
('Couples Massage', 'কাপলস মসাজ', 'Share a relaxing experience with your loved one.', 'আপনার প্রিয়জনের সাথে একটি বিশ্রামমূলক অভিজ্ঞতা ভাগ করুন।', 7000, '90 min', 'fa-heart');

-- Insert sample profiles
INSERT INTO profiles (name, age, height, category, description, services, is_available, booking_open, is_visible, is_vip, display_order) VALUES
('Maya', 25, '5\'5"', 'Wellness Specialist', 'Professional wellness specialist providing premium relaxation and therapeutic services.', 'Relaxation,Therapy,Body Massage,Aromatherapy', 1, 1, 1, 1, 1),
('Isha', 23, '5\'4"', 'Wellness Specialist', 'Expert in traditional and modern wellness techniques for ultimate relaxation.', 'Relaxation,Massage,Facial,Wellness', 1, 1, 1, 0, 2),
('Zara', 26, '5\'6"', 'Therapy Expert', 'Certified therapist specializing in deep tissue and hot stone therapy.', 'Therapy,Hot Stone,Deep Tissue,Sports', 0, 0, 1, 0, 3);

-- Insert sample packages
INSERT INTO packages (title_en, title_bn, description_en, description_bn, price, original_price, features, is_active, is_popular) VALUES
('Basic Relaxation', 'বেসিক রিল্যাক্সেশন', 'Perfect starter package for stress relief.', 'চাপ মুক্তির জন্য আদর্শ স্টার্টার প্যাকেজ।', 5000, 7000, 'Swedish Massage,Face Mask,Herbal Tea', 1, 0),
('Premium Wellness', 'প্রিমিয়াম ওয়েলনেস', 'Complete wellness experience with premium services.', 'প্রিমিয়াম সেবা সহ সম্পূর্ণ ওয়েলনেস অভিজ্ঞতা।', 10000, 15000, 'Swedish Massage,Hot Stone,Aromatherapy,Face Treatment,Herbal Tea', 1, 1),
('VIP Luxury', 'ভিআইপি লাক্সারি', 'Ultimate luxury spa experience for discerning clients.', 'সুনির্দিষ্ট ক্লায়েন্টদের জন্য চূড়ান্ত বিলাসী স্পা অভিজ্ঞতা।', 20000, 30000, 'All Services,Private Room,Premium Products,VIP Lounge,Complimentary Drinks', 1, 0);

-- Insert sample gallery
INSERT INTO gallery (title, image, category, display_order) VALUES
('Spa Interior', 'gallery-1.jpg', 'interior', 1),
('Massage Room', 'gallery-2.jpg', 'rooms', 2),
('Relaxation Area', 'gallery-3.jpg', 'interior', 3),
('Treatment Room', 'gallery-4.jpg', 'rooms', 4),
('Pool Area', 'gallery-5.jpg', 'facilities', 5),
('Reception', 'gallery-6.jpg', 'interior', 6);
