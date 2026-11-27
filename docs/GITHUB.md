# GitHub upload

First run Composer install, php tools/setup.php, and php artisan test. This installs the official Breeze authentication source and generates composer.lock, both needed in the finished repository.

For browser upload, run `php tools/package.php github`. Open the printed output folder → browser-batches → Batch-01. Upload its CONTENTS into your repository root and commit. Repeat for each batch. Hidden items should be visible so .gitignore and .env.example are included. Do not upload Batch-01 itself or only a ZIP. Check app/Http/Controllers/Auth and routes/auth.php are in GitHub.

For CLI upload, create an EMPTY GitHub repository and run these in the project root, replacing the name, email and username placeholders:

```powershell
git init
git config --local user.name "YOUR NAME"
git config --local user.email "YOUR EMAIL"
git add .
git --no-pager diff --cached --name-only
git commit -m "Complete TSA4 tasks authentication and mail"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/tsa4-tasks-for-today.git
git push -u origin main
```

Review the staged list before committing: include .env.example, composer.lock, migrations, seeders and Breeze source; exclude .env, vendor, SQLite, private SQL and logs. If you see (END), press q. Complete browser authentication if Git opens it. A private repository must be shared with the assessor. Keep the GitHub URL and a separate hosted application URL.
