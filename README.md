# Apps & Projects Hub (Laravel)

Public site: search, filter by type, project page, download counter.
Admin (/admin/login): add, edit, delete, upload files, hide/show.

## Setup
1. Needs PHP 8.2+, Composer, MySQL (standard cPanel hosting works).
2. On your computer:
   composer create-project laravel/laravel apphub
3. Copy every folder from this zip (app, config, database, resources, routes) into apphub, overwrite when asked.
4. Edit apphub/.env:
   APP_URL=https://yourdomain.com
   DB_CONNECTION=mysql  DB_HOST=127.0.0.1  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
   ADMIN_PASSWORD=choose-a-long-password
5. Run: php artisan key:generate && php artisan migrate
6. Create folder public/uploads (writable, chmod 755).
7. Upload the whole project to your host. Point the domain's document root to the project's public folder.
8. Large files: raise upload_max_filesize and post_max_size in your host's PHP settings (cPanel: MultiPHP INI Editor).
9. Open /admin/login, sign in, add your first project.

Uploads are limited to a file-type allowlist (see AdminController::EXT).
