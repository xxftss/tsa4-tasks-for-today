<?php
// One-time local setup. Run after Composer install WITH development dependencies.
if (PHP_SAPI !== 'cli') { exit("Use PowerShell: php tools/setup.php\n"); }
$root = dirname(__DIR__);
chdir($root);
function stop(string $message): never { fwrite(STDERR, $message.PHP_EOL); exit(1); }
if (version_compare(PHP_VERSION, '8.2.0', '<')) { stop('PHP 8.2 or newer is required.'); }
foreach (['mbstring', 'openssl', 'pdo_sqlite', 'fileinfo', 'dom', 'xml'] as $extension) {
 if (! extension_loaded($extension)) { stop('Enable the PHP extension '.$extension.' in the loaded php.ini first.'); }
}
if (! file_exists($root.'/vendor/autoload.php')) { stop('Run composer install first.'); }
require $root.'/vendor/autoload.php';
$breeze = $root.'/vendor/laravel/breeze/stubs/default';
if (! is_dir($breeze.'/app/Http/Controllers/Auth') || ! is_file($breeze.'/app/Http/Requests/Auth/LoginRequest.php') || ! is_file($breeze.'/routes/auth.php')) {
 stop('The official Breeze Blade stubs were not found. Run composer install including require-dev (not --no-dev).');
}
if (! file_exists($root.'/.env')) {
 if (! copy($root.'/.env.example', $root.'/.env')) { stop('Cannot create .env.'); }
}
$environment = file_get_contents($root.'/.env');
if (preg_match('/^APP_ENV=production\s*$/m', $environment)) { stop('Run this setup locally, before configuring the separate hosting copy.'); }
// Import the OFFICIAL Breeze authentication backend. Keep the application-specific plain CSS views.
$manifest = ['package' => 'laravel/breeze', 'version' => Composer\InstalledVersions::getPrettyVersion('laravel/breeze'), 'files' => []];
$sources = [];
foreach (glob($breeze.'/app/Http/Controllers/Auth/*.php') as $source) {
 $sources['app/Http/Controllers/Auth/'.basename($source)] = $source;
}
$sources['app/Http/Requests/Auth/LoginRequest.php'] = $breeze.'/app/Http/Requests/Auth/LoginRequest.php';
$sources['routes/auth.php'] = $breeze.'/routes/auth.php';
foreach (['LICENSE.md', 'LICENSE'] as $license) {
 if (is_file($root.'/vendor/laravel/breeze/'.$license)) {
  copy($root.'/vendor/laravel/breeze/'.$license, $root.'/docs/BREEZE_LICENSE.md');
  break;
 }
}
foreach ($sources as $relative => $source) {
 $target = $root.'/'.$relative;
 if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0755, true) && ! is_dir(dirname($target))) { stop('Cannot create '.dirname($target)); }
 if (! file_exists($target) && ! copy($source, $target)) { stop('Cannot install '.$relative); }
 $manifest['files'][$relative] = ['sha256' => hash_file('sha256', $target), 'matches_vendor_stub' => hash_file('sha256', $source) === hash_file('sha256', $target)];
}
if (file_put_contents($root.'/docs/breeze-scaffold.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL) === false) {
 stop('Cannot write Breeze scaffold metadata.');
}
// Default local SQLite path is absolute in config/database.php, so moving folders works.
if (! preg_match('/^DB_CONNECTION=(?!sqlite\s*$)\S+/m', $environment) && ! preg_match('/^DB_DATABASE=/m', $environment)) {
 if (! file_exists($root.'/database/database.sqlite') && ! touch($root.'/database/database.sqlite')) { stop('Cannot create the local SQLite database.'); }
}
function artisan(string $arguments): void {
 passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg('artisan').' '.$arguments, $status);
 if ($status !== 0) { stop('Artisan failed. Fix the error above before continuing.'); }
}
// Keep an existing key and data when setup is run again.
if (! preg_match('/^APP_KEY=.?base64:/m', $environment)) { artisan('key:generate --force'); }
artisan('optimize:clear');
artisan('migrate --seed');
echo PHP_EOL."Setup complete: official Breeze auth backend, custom views, database and starter tasks.\n";
echo "Next: php artisan test, then php artisan serve\n";
