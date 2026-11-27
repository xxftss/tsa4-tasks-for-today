# InfinityFree hosting walkthrough

Finish local setup, tests and manual demonstrations first. Use a fresh site/subdomain so earlier coursework remains available. The host provides no terminal for Artisan; prepare files and export locally.

## Database

Open InfinityFree → your hosting account → Control Panel → MySQL Databases. Create a NEW empty database with suffix tsa4. Privately copy its full database name, MySQL username, hostname and hosting-account password. The hostname is not localhost; the hosting-account password may differ from the dashboard login password.

Register a local account before export if you want to use it on hosting, or register a new account after deployment. In the project terminal:

```powershell
php artisan app:export-mysql
```

The private output is database/exports/tsa4-private.sql. It contains account password hashes and current task/archive/completion records. Password-reset tokens are omitted. Do not publish this file or place it under public/.

Open hosting phpMyAdmin → select the new database → Import → choose tsa4-private.sql → Import/Go. Confirm users, password_reset_tokens, tasks and task_completions exist. Import only once into an empty database. The export deliberately does not drop tables and is not an update strategy for an existing site.

## Production copy

In the local project folder:

```powershell
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
php artisan key:generate --show
```

Use the portable Composer prefix from START_HERE if composer is not on PATH. Do not add -o: optimize-autoloader is deliberately false to keep the classmap below the host's PHP file limit. Fix any oversized-file warning before upload.

Open the printed tsa4-hosting-... output folder NEXT TO your project. Its host-only .env starts with placeholders. Fill these privately:

| Setting | Value |
| --- | --- |
| APP_KEY | Complete new base64 key printed above |
| APP_URL and ASSET_URL | Your exact active domain and scheme |
| DB_HOST | Host's MySQL hostname |
| DB_DATABASE | Full prefixed database name |
| DB_USERNAME | MySQL username |
| DB_PASSWORD | Hosting-account password, inside the supplied quotes |
| TASK_COMPLETED_RECIPIENT | Valid test address, e.g. teacher@example.test for log mode |
| STUDENT_NAME and STUDENT_SECTION | Your student details |

Keep APP_ENV=production, APP_DEBUG=false, SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync, MAIL_MAILER=log and LOG_LEVEL=debug. The log mail driver writes at debug level, while APP_DEBUG remains false to hide application error details from visitors.

The template sets SESSION_SECURE_COOKIE=true for HTTPS. Enable the free SSL certificate first. For temporary HTTP testing only, set secure cookies false and use HTTP URLs; restore HTTPS and secure cookies before sharing. Save the new .env and keep it out of GitHub/screenshots. key:generate --show does not replace your local key.

## FTP upload

Use an approved FTP client such as FileZilla Client, using the account's FTP Details (hostname, username, hosting-account password and port 21). Open the htdocs assigned to this specific domain; additional domains can have their own domain/htdocs directory.

1. Upload the supplied hosting root .htaccess FIRST into htdocs.
2. Upload all CONTENTS of the hosting output folder into htdocs, including vendor and .env. Do not upload the enclosing tsa4-hosting folder.
3. Preserve public/index.php and public/.htaccess. Keep storage/framework directories and bootstrap/cache so Laravel can write runtime files.
4. Check FTP failed transfers and retry them. You should directly see app, bootstrap, config, database, public, resources, routes, storage, vendor and .env under htdocs.
5. Remove only an unused default placeholder index page on this fresh site if it intercepts the root URL.

The root rewrite sends requests through public, and public/.htaccess routes them to Laravel. No npm server, storage symlink, queue worker or remote Artisan command is needed.

## Online verification

Test Welcome, Task List, Profile and About logged out. Confirm /tasks/create requires login. Register/log in, create a task, reject invalid input, edit pending to done and open Notifications. View email must show its content. Save the same task as done again; the count must stay unchanged. Privately inspect storage/logs/laravel.log through FTP to confirm the actual generated message. Archive a task and confirm it disappears.

Check /.env and /storage/logs/laravel.log return an error such as 404/403 and never display their contents. If secrets are readable, remove the site from public access and fix routing before sharing. Keep the hosted URL and screenshots without credentials.

Restore local development tools with `composer install` after preparing production dependencies.

## Common issues

- 500 error: inspect the private log; check PHP requirements, host-only .env, missing vendor files and writable storage/bootstrap/cache. Keep online APP_DEBUG=false.
- Login loops: check session-directory writes, active HTTPS, secure-cookie setting and saved .env.
- Database error: check the exact hostname, full prefixed database/user and hosting-account password.
- CSS missing: check public/css/app.css, root rewrite and domain/HTTPS values.
- Missing class: inspect FTP failures and oversized PHP files; regenerate a non-optimized autoloader locally.
- No generated log email: check MAIL_MAILER=log and LOG_LEVEL=debug, and exclude local config caches from upload.
- Local and hosted records differ: local SQLite and hosted MySQL are independent; they do not automatically synchronize.

Official reference: https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578
