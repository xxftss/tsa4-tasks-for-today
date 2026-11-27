# Tasks for Today

IT0049 TSA4: a Laravel application with a public task board, full task CRUD, Breeze authentication, archival deletion, and automatic completion emails.

## Requirements

PHP 8.2–8.5, Composer 2, and the standard Laravel extensions including PDO SQLite for local work and PDO MySQL for hosting. Laravel 12 is used for compatibility with the PHP 8.2 XAMPP installation used earlier. Node/npm is unnecessary for the supplied plain CSS and JavaScript views.

## Install and run

Open PowerShell in the extracted project directory containing `artisan` and `composer.json`:

```powershell
php tools/check-requirements.php
composer install
php tools/setup.php
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000`.

`setup.php` creates `.env` if missing, installs the official Breeze authentication backend from the Composer package's Blade stubs, creates the local SQLite file, generates a key if missing, and migrates/seeds the database. It keeps the custom application views and routes. It preserves existing auth files, database records and the application key on repeat runs. Use this setup only locally before making a separate hosting copy.

The first Composer installation resolves dependencies and generates `composer.lock`; commit that file along with the installed Breeze controllers, LoginRequest, routes/auth.php, license and scaffold metadata. The GitHub packaging helper checks that these generated source files exist. On a clone of the finished repository, Composer uses the committed lock file.

No account has a published/default password. Click **Create an account** to register your own account, or let the assessor register one. The initial seed contains three fictional tasks: Buy groceries, Submit report, and Fix login bug.

The authoring environment had no PHP executable or unrestricted dependency download access. Static structural checks were performed; the included 22 Laravel feature tests still need to be run on your PC. A test pass is not claimed until that command succeeds. See `START_HERE.html` for beginner setup, screenshot instructions, GitHub upload and hosting.

## Pages and permissions

| Page/action | Access |
| --- | --- |
| Welcome `/`, Task List `/tasks`, task details `/tasks/{task}`, Profile `/profile`, About `/about` | Public |
| Registration, login and password-reset forms | Guest authentication pages |
| Create, store, edit, update, archive | Logged-in users only |
| Completion history `/notifications` and email previews | Logged-in users only |
| Logout | Authenticated POST with CSRF token |

The board is shared: the assignment restricts management to authenticated users rather than specifying task ownership or roles. Profile is a public student/project page; it does not expose account email addresses. Set `STUDENT_NAME` and `STUDENT_SECTION` in `.env` to personalize it.

## Task data and validation

Each task has an ID, title, optional description, status (`pending` or `done`), `is_archived`, and timestamps. The title must be a single line between 3 and 255 characters. Descriptions can contain up to 2,000 characters. Both create and update use a Form Request. Forms keep submitted text after validation failure and display field-level errors.

Archive uses `DELETE /tasks/{task}` to set `is_archived=true`; it never calls a physical delete. Archived tasks disappear from public queries and cannot be viewed or edited through the task routes. The app does not use Laravel's `deleted_at` convention instead of the required flag.

Only TSA4's handout was supplied for this build. The earlier task foundation is reconstructed with the three example task titles shown in the conversation; adjust the seed/UI if your separate TSA2/TSA3 handout specifies additional records or fields.

## Breeze authentication

`laravel/breeze` is a development dependency. `tools/setup.php` copies its official files from `vendor/laravel/breeze/stubs/default` into:

- `app/Http/Controllers/Auth/`
- `app/Http/Requests/Auth/LoginRequest.php`
- `routes/auth.php`

These are the same backend stubs supplied by Breeze's Blade stack. The app supplies its own Blade auth views and stylesheet, rather than generating Tailwind/Vite views. No `breeze:install` command is necessary afterward; it would overwrite the custom routes/views.

The generated backend provides hashing, session regeneration, login throttling, registration, logout, password reset and confirmation. Its source and license are included in the finished GitHub copy. `docs/breeze-scaffold.json` records the installed package version and file hashes. Existing files are preserved on repeat setup runs, with any difference from the installed stubs recorded in that manifest. Registration does not require email verification to manage tasks.

## Completion email behavior

Set these values in `.env`:

```dotenv
MAIL_MAILER=log
LOG_CHANNEL=single
LOG_LEVEL=debug
MAIL_FROM_ADDRESS=tasks@example.test
MAIL_FROM_NAME="Tasks for Today"
TASK_COMPLETED_RECIPIENT=teacher@example.test
```

Then run `php artisan optimize:clear` after changing configuration.

`UpdateTask` re-reads the task under a database row lock inside a transaction. If the saved status changes from pending to done, it calls:

```php
Mail::to($recipient)->send(new TaskCompleted(...));
```

The Mailable renders `resources/views/emails/task-completed.blade.php`. A successful generation creates a snapshot in `task_completions` for the authenticated Notifications page. Log mode writes the generated message to `storage/logs/laravel.log`; it does not deliver to a real inbox. Keep `LOG_LEVEL=debug` when demonstrating the log mail driver, and keep that log private.

| Change | Completion email |
| --- | --- |
| Pending → done during update | One |
| Done → done, including title/description edits | None |
| Pending → pending | None |
| Done → pending | None |
| Reopen to pending, then complete again | One for the new completion transition |
| Create a task already done | None; the required trigger is the update action |
| Archive any task | None |

If mail generation fails, the task update rolls back and the form shows an error. Tests cover a stale route-bound model so a repeated successful update does not mistake an already-done task for pending. This synchronous design follows the coursework; no queue worker is needed.

For an optional safe SMTP sandbox, set `MAIL_MAILER=smtp` and fill the provider's SMTP host, port, credentials and scheme (`smtp` or `smtps` as instructed by that service). Use the provider's test mailbox and run `php artisan optimize:clear`. Keep credentials out of GitHub. The log driver already satisfies the handout and avoids depending on an external inbox.

Password reset/verification notifications also use the configured mailer. In log mode their links appear only in the private application log; don't put those links into screenshots or expose the log through the web root.

## Verification

Run `php artisan test`. The 22 feature tests cover:

- Public access and guest restrictions on GET/POST/PUT/PATCH/DELETE management routes.
- Required fields, bounds, status validation, prefilled forms and old input.
- Creation, update and preserved archival records.
- Pending-to-done mail, recipient, unchanged-done edits, reopening, creation without update mail, stale models, and rollback on mail failure.
- Protected email history and escaped email content.
- Registration, hashed passwords, duplicate accounts, login/logout and password reset.
- MySQL export text quoting and omission of password-reset tokens.

The tests force an in-memory SQLite database and fake mail; they do not email an actual inbox. Also complete the manual email/log and hosted checks in the guide.

## GitHub submission

After local setup and tests:

```powershell
php tools/package.php github
```

A sibling `tsa4-github-<timestamp>` folder contains `raw-source` and `browser-batches/Batch-01`, etc. Upload the **contents** of each batch to the repository root, preserving relative paths. Each batch has at most 80 files. Do not upload the enclosing Batch folder or just the ZIP.

Alternatively use Git in this project root. `.gitignore` excludes dependencies, real environment files, SQLite, private SQL, caches and logs. Include migrations, seeders, the generated auth source and composer.lock. Review staged paths before committing. See `docs/GITHUB.md`.

## Hosting and submission

The handout requests both a GitHub repository URL and a live hosted URL. GitHub Pages cannot execute this PHP application. See `docs/HOSTING_INFINITYFREE.md` for the host-specific steps and templates.

```powershell
php artisan app:export-mysql
composer install --no-dev
composer dump-autoload --no-dev
php artisan optimize:clear
php tools/package.php hosting
```

The SQL export is private, includes account password hashes, and is for one initial import into a new empty MySQL database. Don't publish it or place it in `public`. Migration and seeder source files satisfy the GitHub database submission requirement.

The hosting package includes production `vendor` and a placeholder host-only `.env`, but excludes private local databases, exports and logs. Configure that host-only environment, then upload the root rewrite file first and the package contents into the domain's htdocs. Preserve public/.htaccess. Keep APP_DEBUG=false. With log mail, the authenticated Notifications page makes the completion flow demonstrable; privately check the generated email in the server log as well.

Restore development tools locally with `composer install` after preparing production dependencies. Back up your local `.env`, SQLite data and screenshots privately before changing computers.

## Main implementation files

| File | Purpose |
| --- | --- |
| `routes/web.php` | Public pages and authenticated management routes |
| `app/Http/Requests/TaskRequest.php` | Shared create/update validation |
| `app/Http/Controllers/TaskController.php` | Task CRUD and archival actions |
| `app/Services/UpdateTask.php` | Status transition and mail call |
| `app/Mail/TaskCompleted.php` | Completion Mailable |
| `resources/views/emails/task-completed.blade.php` | Escaped email view |
| `app/Models/Task.php` | Eloquent model and active scope |
| `database/migrations` and `database/seeders` | Portable schema and starter data |

## References

- [Laravel 12 release requirements](https://laravel.com/docs/12.x/releases)
- [Official Laravel Breeze package and stubs](https://github.com/laravel/breeze)
- [Laravel mail and log transport](https://laravel.com/docs/12.x/mail)
- [Laravel validation](https://laravel.com/docs/12.x/validation)
- [InfinityFree Laravel setup](https://forum.infinityfree.com/t/how-to-install-a-laravel-site-on-infinityfree/118578)
