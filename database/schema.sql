-- VCM AI QR - MySQL Schema for cPanel / Production Deployment
-- Import this file into phpMyAdmin, then set DB_CONNECTION=mysql in .env.
-- Note: On first page load, Schema::migrateAndSeed() also creates tables & demo accounts automatically if empty!

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    price_monthly DECIMAL(10,2) DEFAULT 0,
    price_yearly DECIMAL(10,2) DEFAULT 0,
    features_json TEXT,
    max_businesses INT DEFAULT 1,
    is_popular INT DEFAULT 0,
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'business_user',
    phone VARCHAR(40),
    plan_id INT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    last_login_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS businesses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    branch_id VARCHAR(60) NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    category VARCHAR(100) DEFAULT 'Local Business',
    description TEXT,
    phone VARCHAR(40),
    email VARCHAR(160),
    address VARCHAR(255),
    google_review_url VARCHAR(500),
    keywords_json TEXT,
    brand_color VARCHAR(20) DEFAULT '#5a3b7d',
    logo_url VARCHAR(255),
    total_scans INT DEFAULT 0,
    positive_clicks INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'active',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS review_flows (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    flow_token VARCHAR(80) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    business_id INT NOT NULL,
    branch_id VARCHAR(60) NULL,
    qr_code_id VARCHAR(80) NULL,
    rating INT NULL,
    customer_feedback TEXT,
    language VARCHAR(30) DEFAULT 'English',
    ai_suggestions_json TEXT,
    selected_index INT NULL,
    final_review_text TEXT,
    consent_save_review INT DEFAULT 0,
    ai_generated INT DEFAULT 0,
    copied_count INT DEFAULT 0,
    google_clicked INT DEFAULT 0,
    status VARCHAR(30) DEFAULT 'started',
    user_agent VARCHAR(255),
    created_at VARCHAR(30),
    updated_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS qr_scans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    module VARCHAR(40) NOT NULL DEFAULT 'review',
    rating INT NULL,
    action VARCHAR(40) DEFAULT 'view',
    user_agent VARCHAR(255),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS private_feedback (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    customer_name VARCHAR(120),
    customer_phone VARCHAR(40),
    customer_email VARCHAR(160),
    rating INT NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'new',
    internal_note TEXT,
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS review_replies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id INT NULL,
    user_id INT NOT NULL,
    reviewer_name VARCHAR(120),
    rating INT NOT NULL DEFAULT 5,
    review_text TEXT NOT NULL,
    ai_reply TEXT NOT NULL,
    tone VARCHAR(60) DEFAULT 'Warm & Professional',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS qr_inventory (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    qr_code VARCHAR(20) NOT NULL UNIQUE,
    label VARCHAR(120) NULL,
    image_path VARCHAR(255) NULL,
    original_filename VARCHAR(255) NULL,
    mime_type VARCHAR(60) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available',
    assigned_user_id INT NULL,
    assigned_business_id INT NULL,
    destination_slug VARCHAR(160) NULL,
    scan_count INT NOT NULL DEFAULT 0,
    assigned_at VARCHAR(30) NULL,
    created_at VARCHAR(30),
    updated_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS qr_assignment_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    qr_id INT NOT NULL,
    qr_code VARCHAR(20) NOT NULL,
    action VARCHAR(30) NOT NULL,
    from_business_id INT NULL,
    from_business_name VARCHAR(160) NULL,
    to_business_id INT NULL,
    to_business_name VARCHAR(160) NULL,
    to_user_id INT NULL,
    performed_by_user_id INT NULL,
    performed_by_name VARCHAR(120) NULL,
    notes TEXT,
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS websites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    theme VARCHAR(40) DEFAULT 'dark-tech',
    primary_color VARCHAR(20) DEFAULT '#0ea5e9',
    hero_image VARCHAR(500),
    hero_title VARCHAR(255),
    hero_subtitle TEXT,
    about_text TEXT,
    services_json TEXT,
    cta_text VARCHAR(80) DEFAULT 'Contact Us',
    cta_url VARCHAR(255),
    phone VARCHAR(40),
    email VARCHAR(160),
    address VARCHAR(255),
    whatsapp VARCHAR(40),
    views INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'published',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menus (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    restaurant_name VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    tagline VARCHAR(255),
    accent_color VARCHAR(20) DEFAULT '#f97316',
    currency VARCHAR(10) DEFAULT 'â‚¹',
    phone VARCHAR(40),
    views INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'active',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    is_veg INT DEFAULT 1,
    is_available INT DEFAULT 1,
    is_featured INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu_orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    table_number VARCHAR(40) NOT NULL,
    customer_name VARCHAR(120),
    customer_phone VARCHAR(40),
    items_json TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    notes TEXT,
    status VARCHAR(30) DEFAULT 'pending',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS vcards (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    job_title VARCHAR(150),
    company VARCHAR(150),
    bio TEXT,
    phone VARCHAR(40),
    whatsapp VARCHAR(40),
    email VARCHAR(160),
    website VARCHAR(255),
    address VARCHAR(255),
    theme_color VARCHAR(20) DEFAULT '#0ea5e9',
    avatar_url VARCHAR(255),
    socials_json TEXT,
    views INT DEFAULT 0,
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS loyalty_programs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    business_name VARCHAR(150) NOT NULL,
    stamps_required INT DEFAULT 8,
    reward_title VARCHAR(180) NOT NULL,
    accent_color VARCHAR(20) DEFAULT '#6366f1',
    terms TEXT,
    status VARCHAR(20) DEFAULT 'active',
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS loyalty_customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    program_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    stamps INT DEFAULT 0,
    total_redeemed INT DEFAULT 0,
    last_visit_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS website_templates (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_key VARCHAR(80) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Retail & Lifestyle',
    niche VARCHAR(100) NOT NULL DEFAULT 'Local Business',
    layout VARCHAR(50) NOT NULL DEFAULT 'centered-hero',
    bg_color VARCHAR(20) DEFAULT '#070709',
    card_color VARCHAR(20) DEFAULT '#12100d',
    text_color VARCHAR(20) DEFAULT '#f8f2e4',
    muted_color VARCHAR(20) DEFAULT '#a89b7c',
    accent_color VARCHAR(20) DEFAULT '#d4af37',
    secondary_color VARCHAR(20) DEFAULT '#9a7014',
    font_family VARCHAR(60) DEFAULT 'Outfit',
    radius VARCHAR(20) DEFAULT '20px',
    is_light INT DEFAULT 0,
    updated_at VARCHAR(30),
    created_at VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
