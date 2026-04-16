# GAP Analysis AUN-QA Programme Level v4 (Laravel 11 MVP)

ระบบเว็บแอป Full-stack สำหรับประเมิน GAP Analysis รายปี (assessment cycle) ของหลักสูตร ภายใต้หลายวิทยาลัย พร้อม workflow ขอข้อมูลเพิ่ม, approval chain 5 ขั้น, audit log และโครงสร้าง evidence สำหรับ Google Drive

## Tech Stack
- Laravel 11 + PHP 8.2+
- Bootstrap 5 (Blade)
- MySQL/MariaDB
- Laravel Breeze (session authentication)

## ฟีเจอร์ MVP ที่มี
- Multi-tenancy: colleges, departments, programs
- RBAC (role field บน users):
  - `system_admin`, `college_admin`, `instructor`, `committee_college`, `executive_college`, `executive_institute`, `council`, `program_chair`, `graduate_voc_director`
- Assessment รายปี + statuses
- เก็บ Criteria 8 และ Requirements 53 (seed)
- Gap Details ราย requirement + evidence upload flow
- Review request/response + confirm
- Approval chain 5 ขั้น + แนบไฟล์ signed PDF
- Final step lock ข้อมูล (`locked_at`) และเก็บ `snapshot_version`
- Dashboard สรุปสถานะและค่าเฉลี่ย criteria
- Export รายงานแบบ CSV
- Audit log พื้นฐาน

## รายชื่อวิทยาลัยเริ่มต้นจาก Seeder
- วิทยาลัยเทคนิคระนอง
- วิทยาลัยเทคนิคพังงา
- วิทยาลัยเทคนิคภูเก็ต
- วิทยาลัยอาชีวศึกษาภูเก็ต
- วิทยาลัยเทคนิคกระบี่
- วิทยาลัยเทคนิคตรัง
- วิทยาลัยการอาชีพตรัง

## Quick Start (Local/VPS)
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Login เริ่มต้นหลัง seed:
- email: `admin@example.com`
- password: `password123`

## ENV สำคัญ
```env
APP_NAME="GAP Analysis"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gap_ana
DB_USERNAME=gap_user
DB_PASSWORD=strong_password

GOOGLE_DRIVE_SHARED_DRIVE_ID=
GOOGLE_DRIVE_BASE_FOLDER=AUNQA-GAP
GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON=/path/to/service-account.json
```

## Google Drive (MVP)
มี `App\Services\GoogleDriveService` สำหรับ flow upload และเก็บ metadata ที่ `evidence_files`:
- `drive_file_id`, `drive_folder_id`, `web_view_link`, `mime_type`, `size`, `sha256`, `uploaded_by`

> หมายเหตุ: ใน MVP service นี้เป็น placeholder เพื่อให้ flow ครบ สามารถแทนที่ด้วย Google Drive API จริงได้โดยไม่เปลี่ยน schema หลัก

## โครงสร้างโฟลเดอร์บน Drive (target)
`/AUNQA-GAP/{year}/College-{code}/Program-{id}/Evidence`

## เส้นทางหลัก
- `/login`
- `/dashboard`
- `/admin`
- `/assessments`
- `/assessments/{id}/gap`
- `/assessments/{id}/submit`
- `/assessments/{id}/review`
- `/assessments/{id}/requests`
- `/assessments/{id}/approvals`

## Deploy บน VPS (Nginx + PHP-FPM)
1. ติดตั้ง PHP 8.2+, Composer, MySQL, Nginx
2. ชี้ Nginx root ไปที่ `public/`
3. ตั้งค่า `.env` สำหรับ production + DB + Google credentials
4. รัน:
   - `composer install --no-dev --optimize-autoloader`
   - `php artisan migrate --seed --force`
   - `npm ci && npm run build`
   - `php artisan config:cache && php artisan route:cache && php artisan view:cache`
5. ตั้ง permission ให้ `storage/` และ `bootstrap/cache/`
6. ตั้ง HTTPS (Let's Encrypt)

ตัวอย่าง Nginx (ย่อ):
```nginx
server {
    listen 80;
    server_name your-domain;
    root /var/www/gap-ana/public;

    index index.php;
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }
}
```
