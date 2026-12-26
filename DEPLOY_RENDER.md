# Deploy VCM AI QR on Render (Docker + PostgreSQL)

Your project is ready for **1-click Render Blueprint deployment** using [Dockerfile](Dockerfile) and [render.yaml](render.yaml).

## Step 1: Push Project to GitHub
Run these commands in PowerShell inside `c:\Users\HP\Desktop\VCM AI QR`:
```powershell
git init
git add .
git commit -m "Initial Render deployment ready"
git branch -M main
git remote add origin https://github.com/<YOUR-USERNAME>/<YOUR-REPO>.git
git push -u origin main
```
*(Your local `.env` and `database/app.sqlite` are automatically excluded by `.gitignore` so secrets are never pushed.)*

## Step 2: Deploy on Render
1. Go to [https://dashboard.render.com](https://dashboard.render.com) → **New +** → **Blueprint**.
2. Connect your GitHub repository.
3. Render detects [render.yaml](render.yaml) automatically and provisions:
   - **`vcm-ai-qr`** — PHP 8.3 + Apache Docker Web Service (region: Singapore)
   - **`vcm-ai-qr-db`** — Managed **PostgreSQL** database (auto-linked via `DATABASE_URL`)
4. When prompted, paste your real **`GEMINI_API_KEY`** (and optionally `OPENAI_API_KEY`).
5. Click **Apply** and wait ~2–3 minutes for the build & boot.

## Step 3: Verify First Launch
- Open `https://<your-app>.onrender.com/panel`
- All tables, 50 QR inventory slots (`QR001`–`QR050`), and 10 multi-page templates are **auto-created and seeded automatically in PostgreSQL** on the very first request!
- Demo logins:
  - Agency Admin: `admin@vibecreatemedia.in` / `admin123`
  - Client Demo: `demo@spicegarden.in` / `demo123`

## Important Security & Persistence Notes
- **Change demo passwords immediately** after your first production login.
- **Uploaded QR Images / Logos on Render Free Plan:** Render's free container filesystem is **ephemeral** (files inside `storage/qr-inventory/` or `public/uploads/` reset on redeploy). For permanent image storage on Render, either upgrade to a **Render Disk** mounted at `/var/www/html/storage` & `/var/www/html/public/uploads`, or connect an object store (Cloudflare R2 / S3 / Supabase Storage).
- **HTTPS `APP_URL`:** After deploy, optionally set `APP_URL=https://<your-app>.onrender.com` in Render → Environment.
