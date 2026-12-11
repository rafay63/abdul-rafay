# Abdul Rafay — Dynamic Laravel Portfolio

**Repository:** `https://github.com`  
**Local Path:** `D:\abdul-rafay` (Windows / PowerShell)  
**Target Hosting:** Render.com ($0 Free Tier via Docker)

---

## 1. Brutal Honest Status Audit (Where We Stand)

### What Is Actually Done
- **Laravel Installed & Initialized:** Base project is running locally.
- **Initial GitHub Push:** Base portfolio layout and contact form structure pushed to `main` branch (`Initial commit: Laravel portfolio and contact form`).
- **Messages Module:** `Message` model and `create_messages_table` migration exist.
- **Projects Schema Written:** `Project` model and `create_projects_table` migration (`title`, `description`, `tech_stack`, `live_url`) are created locally.

### What Is Missing or Broken Right Now (Do Not Ignore)
1. **Untracked Files (`U`):** `app/Models/Project.php` and `database/migrations/2026_12_08_172528_create_projects_table.php` are **NOT pushed to GitHub** yet.
2. **Database & Frontend Disconnect (Unverified):**
   - It is unconfirmed if `php artisan migrate` has been run locally for the `projects` table.
   - It is unconfirmed if `routes/web.php` (or a Controller) actually fetches `Project::all()` and passes it to the Blade view.
   - **No Data Source:** There is no Database Seeder or Admin Panel yet. Even if deployed right now, the portfolio's projects section will be completely blank.
3. **Deployment Files Missing:** `Dockerfile` and `start.sh` do **not** exist in the root directory yet. Render cannot run this app without them.
4. **Windows `CRLF` Trap:** Because development is on Windows, creating `start.sh` defaults to `CRLF` line endings, which will crash Render's Linux server unless manually switched to `LF` in VS Code.
5. **Ephemeral Storage Reality:** Render's free tier wipes `database.sqlite` every time the server restarts or redeploys. Contact form submissions and manual database entries will **not** survive restarts unless seeded automatically or connected to an external cloud database (e.g., Neon or Supabase).

---

## 2. Step-by-Step Roadmap to Go Live (Resume Here)

### Phase 1: Finish Local Portfolio Logic
- [ ] **Run Migrations Locally:** Execute `php artisan migrate` in VS Code terminal (`PS D:\abdul-rafay>`).
- [ ] **Connect Projects to Frontend:** Ensure the home route/controller passes `$projects = Project::latest()->get();` to the main Blade view and loops through them.
- [ ] **Populate Initial Projects (Crucial for Free Hosting):** Create a `ProjectSeeder` (`php artisan make:seeder ProjectSeeder`) with real portfolio projects and call it inside `DatabaseSeeder.php`. This ensures projects always reappear even if Render wipes SQLite.

### Phase 2: Create Render Deployment Files
Create these two files in the root folder (`D:\abdul-rafay`):

#### 1. `Dockerfile` (No file extension)
```dockerfile
FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libsqlite3-dev \
    libpq-dev \
    zip \
    unzip \
    nodejs \
    npm

RUN docker-php-ext-install pdo_mysql pdo_sqlite pdo_pgsql mbstring exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN chmod -R 775 storage bootstrap/cache
RUN chmod +x start.sh

EXPOSE 8000
CMD ["./start.sh"]
```

#### 2. `start.sh` (Must be saved with `LF` line endings in VS Code)
```bash
#!/usr/bin/env bash
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan serve --host=0.0.0.0 --port=8000
```

### Phase 3: Push Everything to GitHub
Run these commands in `PS D:\abdul-rafay>`:
```bash
git add .
git commit -m "Complete projects module, seeder, and Docker config"
git push
```

### Phase 4: Deploy on Render.com ($0)
1. Log in to [Render.com](https://render.com) with GitHub (`rafay63`).
2. Click **New +** -> **Web Service** -> Connect `rafay63/abdul-rafay`.
3. Select **Runtime:** `Docker` and **Instance Type:** `Free ($0/month)`.
4. Add **Environment Variables** (copy `APP_KEY` from local `.env`):
   - `APP_ENV` = `production`
   - `APP_DEBUG` = `false`
   - `APP_KEY` = `base64:YOUR_LOCAL_APP_KEY_HERE`
5. Click **Deploy Web Service** and wait 4–6 minutes for the live URL.
