-- VCM AI QR - PostgreSQL Schema (including 4-step review_flows & analytics)
-- Set DB_CONNECTION=pgsql in .env with your PostgreSQL host, port (5432), database, user & password.

CREATE TABLE IF NOT EXISTS settings (
    id SERIAL PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS plans (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    price_monthly DECIMAL(10,2) DEFAULT 0,
    price_yearly DECIMAL(10,2) DEFAULT 0,
    features_json TEXT,
    max_businesses INT DEFAULT 1,
    is_popular INT DEFAULT 0,
    created_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'business_user',
    phone VARCHAR(40),
    plan_id INT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    last_login_at VARCHAR(30),
    created_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS businesses (
    id SERIAL PRIMARY KEY,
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
);

CREATE TABLE IF NOT EXISTS review_flows (
    id SERIAL PRIMARY KEY,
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
);

CREATE INDEX IF NOT EXISTS idx_review_flows_business_id ON review_flows(business_id);
CREATE INDEX IF NOT EXISTS idx_review_flows_user_id ON review_flows(user_id);
CREATE INDEX IF NOT EXISTS idx_review_flows_status ON review_flows(status);

CREATE TABLE IF NOT EXISTS qr_scans (
    id SERIAL PRIMARY KEY,
    business_id INT NOT NULL,
    module VARCHAR(40) NOT NULL DEFAULT 'review',
    rating INT NULL,
    action VARCHAR(40) DEFAULT 'view',
    user_agent VARCHAR(255),
    created_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS private_feedback (
    id SERIAL PRIMARY KEY,
    business_id INT NOT NULL,
    customer_name VARCHAR(120),
    customer_phone VARCHAR(40),
    customer_email VARCHAR(160),
    rating INT NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'new',
    internal_note TEXT,
    created_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS review_replies (
    id SERIAL PRIMARY KEY,
    business_id INT NULL,
    user_id INT NOT NULL,
    reviewer_name VARCHAR(120),
    rating INT NOT NULL DEFAULT 5,
    review_text TEXT NOT NULL,
    ai_reply TEXT NOT NULL,
    tone VARCHAR(60) DEFAULT 'Warm & Professional',
    created_at VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS qr_inventory (
    id SERIAL PRIMARY KEY,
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
);

CREATE INDEX IF NOT EXISTS idx_qr_inventory_status ON qr_inventory(status);
CREATE INDEX IF NOT EXISTS idx_qr_inventory_business ON qr_inventory(assigned_business_id);

CREATE TABLE IF NOT EXISTS qr_assignment_history (
    id SERIAL PRIMARY KEY,
    qr_id INT NOT NULL REFERENCES qr_inventory(id) ON DELETE CASCADE,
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
);

CREATE INDEX IF NOT EXISTS idx_qr_history_qr_id ON qr_assignment_history(qr_id);

CREATE TABLE IF NOT EXISTS website_templates (
    id SERIAL PRIMARY KEY,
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
);
