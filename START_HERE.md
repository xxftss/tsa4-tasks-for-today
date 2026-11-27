# TSA4 from download to submission

This is the new Tasks for Today project for your own Windows PC. The ZIP contains the Laravel application source and setup tools. Composer installs its dependencies, and setup imports the official Breeze authentication backend into your project. Open this guide in a browser using START_HERE.html.

Use a fresh folder for this assessment. Your earlier POS project can stay where it is.

## 1. Extract and open PowerShell

Download IT0049_TSA4_Tasks_For_Today.zip to Downloads. Right-click it → Extract All. Open the extracted folder; it must directly contain artisan, composer.json, app, tools and this guide.

Open PowerShell and run:

```powershell
$tsa4Project = "$env:USERPROFILE\Downloads\IT0049_TSA4_Tasks_For_Today"
Test-Path "$tsa4Project\artisan"
```

The result must be True. If you extracted elsewhere, replace the quoted path with the actual folder location from File Explorer's address bar. Keep the quotes. Then:

```powershell
Set-Location $tsa4Project
php -v
composer --version
git --version
```

PHP must be 8.2 or later. Git is optional for the browser-upload method. Since this is your own PC, check what is already installed before installing anything again.

## 2. Fix missing tools only if necessary

If php is not recognized but XAMPP is installed at the familiar location:

```powershell
Test-Path "C:\xampp\php\php.exe"
$env:Path = "C:\xampp\php;" + $env:Path
php -v
```

If PHP is missing completely, install an approved PHP/XAMPP build before continuing. The application targets PHP 8.2–8.5.

Check extensions:

```powershell
php tools/check-requirements.php
```

If XAMPP's needed extensions are disabled, make a personal PHP configuration:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\LaravelTools" -Force
php tools/configure-windows-php.php "$env:USERPROFILE\LaravelTools"
$env:PHPRC = "$env:USERPROFILE\LaravelTools"
php --ini
php tools/check-requirements.php
```

If a DLL is missing, use extensions matching your PHP build; do not download arbitrary DLL versions. Repeat PHPRC in each new terminal if you use this personal configuration.

If composer is not recognized, download the official portable file:

```powershell
New-Item -ItemType Directory -Path "$env:USERPROFILE\LaravelTools" -Force
Invoke-WebRequest -Uri "https://getcomposer.org/download/latest-stable/composer.phar" -OutFile "$env:USERPROFILE\LaravelTools\composer.phar"
php "$env:USERPROFILE\LaravelTools\composer.phar" --version
```

For EVERY composer command later in this guide, replace the word composer with this prefix when using the portable file:

```powershell
php "$env:USERPROFILE\LaravelTools\composer.phar"
```

For example, portable installation is `php "$env:USERPROFILE\LaravelTools\composer.phar" install`.

## 3. Install and initialize

Run each line separately and stop if a command fails:

```powershell
composer install
php tools/setup.php
php artisan test
```

Wait for Composer to finish. Setup imports Breeze's official auth controllers, LoginRequest and routes from the installed package while keeping this project's views. It creates your environment, application key, SQLite database and three starter tasks. The test suite should pass before you upload.

This is already the app skeleton. You do not need a separate composer create-project command or files from the old POS project. No npm build is needed for these pages.

The preparation environment had no PHP runtime or unrestricted dependency downloads; only structural checks were possible there. Do not treat the tests as passed until you run them on your PC. Keep the full error if setup or a test fails.

## 4. Personalize your profile and mail recipient

```powershell
notepad .env
```

Set STUDENT_NAME and STUDENT_SECTION to your details. The name defaults to Dhave Henley Munar; fill your actual section. Keep these safe mail settings for the required demonstration:

```dotenv
MAIL_MAILER=log
LOG_CHANNEL=single
LOG_LEVEL=debug
TASK_COMPLETED_RECIPIENT=teacher@example.test
```

The recipient is configured but receives no real inbox email in log mode. The app writes the generated message to storage/logs/laravel.log. APP_DEBUG=true is for your local development environment; the separate host template uses false.

Save and close Notepad, then:

```powershell
php artisan optimize:clear
php artisan serve --host=127.0.0.1 --port=8000
```

Leave this terminal running. Open http://127.0.0.1:8000.

## 5. Check public pages and guest restrictions

While logged out, open Welcome, Task List, Profile and About. The Task List starts with Buy groceries, Submit report and Fix login bug. Two are pending and one is done.

Visit http://127.0.0.1:8000/tasks/create while logged out. You should be sent to Log in. Management routes also enforce login on the server; hiding buttons is not their only protection.

Register your own account using Create an account. Use a password of at least eight characters and matching confirmation. No default public password is provided. Once logged in, Create task, Edit, Archive and Notifications are available.

## 6. Demonstrate create, validation and update

1. Click Create task. Leave the title empty, write a description and submit. You should see a title error while your description remains.
2. Enter title Prepare TSA4 demonstration, description Test the complete workflow, and status Pending. Create it. Confirm the new row appears.
3. Click Edit on that row. The saved title, description and status must already be filled in.
4. Change its description and save while keeping Pending. There should be no completion email yet.
5. Edit it again and change status to Done. Save. You should get a completion-email success message.

## 7. Demonstrate the email and no-repeat rule

1. Open Notifications. There should be one new completion entry. Click View email to see its rendered content.
2. Go back and edit the SAME done task. Change its description, leave status Done and save again.
3. Reopen Notifications. The count must stay the same.
4. Open the actual generated message in the private local log. Open a SECOND PowerShell in the project folder (repeat PATH/PHPRC if you used them), then:

```powershell
notepad storage\logs\laravel.log
```

Search for the subject `Task completed: Prepare TSA4 demonstration`. Capture only the completion-message area for evidence; exclude passwords, reset links and unrelated logs. Log mode generates email without contacting an inbox. The authenticated history supplements this actual Mail-facade/log demonstration.

A done task reopened to pending and later completed again is a new transition and generates one new message. Creating a task already done does not trigger the update notification. See README for the transition table.

## 8. Demonstrate archival deletion

Archive a task and accept the confirmation. It should disappear from the active list. Its database row remains with is_archived=1; automated tests check both facts. Refresh to confirm it stays hidden. Archived task detail/edit URLs should return 404.

Sign out and confirm the public pages remain accessible while management actions require login again.

## 9. Save evidence

Use Windows+Shift+S, paste into Paint with Ctrl+V, and save PNG files in your private evidence folder. Keep the browser URL visible. Suggested screenshots:

- PHP/Composer versions and successful setup/migrations.
- Passing feature-test summary.
- Public task list and guest redirected to login.
- Validation errors, newly created task and prefilled edit form.
- Pending-to-done success, Notifications entry and View email.
- Unchanged notification count after saving done again.
- The task-completed portion of the private log.
- Archived task removed from the list.
- GitHub raw source and the working hosted URL.

These are suggested evidence, not an invented teacher-required screenshot count. The handout requests two submission links. See docs/SCREENSHOTS.md for a named checklist.

## 10. Upload the finished source to GitHub

Use the second terminal inside this project (or stop the server with Ctrl+C). Run:

```powershell
php tools/package.php github
```

The output folder is NEXT TO your project and starts with tsa4-github-. The helper requires composer.lock and the installed Breeze source, and excludes .env, dependencies, private SQLite/SQL and logs.

1. Open GitHub → New repository. Name it tsa4-tasks-for-today and create it.
2. Select uploading an existing file.
3. Open the helper's printed output folder → browser-batches → Batch-01.
4. Enable Hidden items in File Explorer. Select everything INSIDE Batch-01 and drag those contents onto GitHub. Commit changes.
5. Repeat for Batch-02 and any remaining batch, always into the repository root. Do not upload Batch-01 itself.
6. Check app, bootstrap, config, database, public, resources, routes, storage, tests, tools, artisan, composer.json and composer.lock are present. Confirm routes/auth.php and app/Http/Controllers/Auth exist. Include .gitignore and .env.example.
7. Save the repository URL. If private, share access with the assessor.

See docs/GITHUB.md for the Git command-line alternative. Submit the raw source files, rather than only this ZIP.

## 11. Host the app

Open docs/HOSTING_INFINITYFREE.md for the full walkthrough. In order:

1. Create a new empty MySQL database on InfinityFree and keep its exact credentials private.
2. Run `php artisan app:export-mysql`. Import database/exports/tsa4-private.sql into that new database through phpMyAdmin. The export contains account password hashes; do not upload it to GitHub or public/.
3. Run the production preparation below locally:

```powershell
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
php artisan key:generate --show
```

4. Open the new tsa4-hosting-... output folder. Its .env is a separate placeholder hosting configuration. Fill APP_KEY with the complete generated base64 key, APP_URL/ASSET_URL with the active domain, and DB_HOST/DB_DATABASE/DB_USERNAME/DB_PASSWORD with the host's MySQL values. Keep APP_DEBUG=false, MAIL_MAILER=log, LOG_LEVEL=debug and file-based session/cache. Set up HTTPS before using the template's secure cookies.
5. Upload the output folder's root .htaccess FIRST into the domain's htdocs using FTP. Then upload all CONTENTS of the hosting folder, including vendor and .env, preserving public/.htaccess. Check failed transfers. The hosting folder itself must not become an extra subfolder of htdocs.
6. Test public pages, login, CRUD, a done transition and unchanged-done update on the hosted domain. Notifications should record one new entry. Privately inspect the server log for the generated message.
7. Verify requests for /.env and /storage/logs/laravel.log never display their contents. Fix routing before sharing if they are readable.
8. Save the hosted URL and screenshots. Restore local test dependencies with `composer install` after production preparation.

GitHub is the source link; InfinityFree is the running application link. The local 127.0.0.1 address is only accessible on your PC.

## 12. Keep your backup and submit

Save the project folder, the original ZIP, evidence pictures, repository URL and hosted URL to your own storage. Keep .env, SQLite and private SQL backups private. GitHub source excludes these files.

Submit your raw-source GitHub link and live hosted application link. Check the hosted code matches the repository. Your prof can register their own account and test the shared board; do not publish a personal password.
