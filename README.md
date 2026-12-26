# VCM AI QR — Full 5-Product White-Label SaaS Agency Panel

A complete, Laravel-inspired **PHP 8.2+ MVC** SaaS platform styled after `vibecreatemedia.in/panel` — built with zero Composer/build dependencies so it runs locally with **SQLite** AND deploys straight to **cPanel / MySQL** shared hosting.

## Included Modules
1. **White-Label Agency Panel (`/panel`)**
   - Glassmorphic animated auth screen & dark dashboard
   - Client/workspace management, suspend/activate accounts
   - Subscription plans & pricing synced to the public homepage (`/`)
   - Custom branding (name, logo upload, tagline, colors, custom domain)
   - **Live Gemini / OpenAI API settings** with a 1-click **Test AI Connection** button
2. **AI Reviews & Smart QR Reputation (`/panel/reviews` & `/r/{slug}`)**
   - Smart rating gate: **4–5★** → AI-assisted Google Review writer + copy/redirect; **1–3★** → Private feedback inbox
   - Printable QR Standee Poster Maker (1-click print & PNG download)
   - 7-day scan analytics & star rating breakdown
   - AI Google Review Auto-Reply Studio (`/panel/reviews/replies`)
3. **Single-Page Website Builder (`/panel/websites` & `/s/{slug}`)**
   - 4 polished themes (`dark-tech`, `warm-hospitality`, `clean-pro`, `gradient-modern`)
   - Built-in **AI Page Copy Rewriter** (headline, subtitle, about, 3 services, CTA)
4. **Restaurant QR Menu & Live Orders (`/panel/menus` & `/m/{slug}`)**
   - Categories, veg/non-veg dishes, AI dish description writer, printable QR
   - Mobile cart & live table ordering sent to `/panel/menus/orders`
5. **Digital V-Card & NFC (`/panel/vcards` & `/c/{slug}`)**
   - Mobile profile with Call/WhatsApp/Email/Social links, QR code, and downloadable `.vcf`
6. **Loyalty Program & Digital Stamp Cards (`/panel/loyalty` & `/l/{slug}`)**
   - Stamp card designer, counter QR, customer phone lookup, +1 stamp & reward redemption desk

## Demo Credentials
- **Agency Admin:** `admin@vibecreatemedia.in` / `admin123`
- **Business Client:** `demo@spicegarden.in` / `demo123`

## Local Run (Windows / Zero Setup)
1. Double-click `start-local.bat`, OR run:
   ```powershell
   php -S localhost:8000 -t public public/router.php
   ```
2. Open `http://localhost:8000` (landing page) or `http://localhost:8000/panel` (login).
3. On first load, `database/app.sqlite` is auto-created and seeded with demo data.

## Live Gemini / OpenAI API Setup
Edit `.env` **or** paste your key directly in **Panel → Branding & AI Keys**:
```env
AI_PROVIDER=gemini
GEMINI_API_KEY=your_gemini_key_here
GEMINI_MODEL=gemini-2.5-flash

# Or switch to OpenAI:
# AI_PROVIDER=openai
# OPENAI_API_KEY=your_openai_key_here
# OPENAI_MODEL=gpt-4o-mini
```

## cPanel / MySQL Deployment
1. Upload the project files to your `public_html` (keep `.htaccess` in place; ensure PHP 8.2+ with `pdo_mysql`, `curl`, `mbstring`, `fileinfo`).
2. Create a MySQL database and user in cPanel, then import `database/schema.sql` via phpMyAdmin.
3. Update `.env`:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.in
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_cpanel_db
   DB_USERNAME=your_cpanel_user
   DB_PASSWORD=your_strong_password
   ```
4. Visit `https://yourdomain.in/panel` — demo seed accounts are created automatically if `users` is empty. **Change the demo passwords immediately after deployment.**
