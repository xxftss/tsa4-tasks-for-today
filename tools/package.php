<?php
// php tools/package.php github | hosting
if (PHP_SAPI !== 'cli') { exit("Run in PowerShell.\n"); }
$mode = $argv[1] ?? '';
if (! in_array($mode, ['github', 'hosting'], true)) { fwrite(STDERR, "Usage: php tools/package.php github OR php tools/package.php hosting\n"); exit(1); }
$root = dirname(__DIR__);
foreach (['routes/auth.php', 'app/Http/Controllers/Auth/AuthenticatedSessionController.php', 'app/Http/Requests/Auth/LoginRequest.php', 'composer.lock'] as $required) {
 if (! is_file($root.'/'.$required)) { fwrite(STDERR, 'Missing '.$required.". Run composer install and php tools/setup.php first.\n"); exit(1); }
}
if ($mode === 'hosting' && ! is_file($root.'/vendor/autoload.php')) { fwrite(STDERR, "Install production dependencies before preparing hosting files.\n"); exit(1); }
$output = dirname($root).'/tsa4-'.$mode.'-'.date('Ymd-His');
if (file_exists($output)) { fwrite(STDERR, "Output already exists; run again after the current second.\n"); exit(1); }
$blocked = ['.git', 'node_modules', '.idea', '.vscode', '.phpunit.cache'];
if ($mode === 'github') { $blocked[] = 'vendor'; }
else { $blocked[] = 'tests'; }
$files = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
 if (! $file->isFile() || $file->isLink()) { continue; }
 $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
 if (array_intersect(explode('/', $relative), $blocked)) { continue; }
 if ((preg_match('/^\.env(?:\..*)?$/', $relative) && $relative !== '.env.example')
  || preg_match('~^database/(.*\.sqlite.*|exports/.*\.sql)$~', $relative)
  || preg_match('~^(public/(build/|storage/|hot$)|storage/.*\.key$)~', $relative)
  || in_array(basename($relative), ['.phpunit.result.cache', '.DS_Store', 'Thumbs.db'], true)) { continue; }
 if (preg_match('~^(bootstrap/cache/|storage/(logs/|framework/))~', $relative) && basename($relative) !== '.gitignore') { continue; }
 $files[$relative] = $file->getPathname();
}
ksort($files); $index = 0; $oversize = [];
foreach ($files as $relative => $source) {
 $destinations = $mode === 'github' ? ['raw-source', sprintf('browser-batches/Batch-%02d', intdiv($index, 80) + 1)] : [''];
 foreach ($destinations as $subdirectory) {
  $target = $output.'/'.($subdirectory ? $subdirectory.'/' : '').$relative;
  if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0755, true) && ! is_dir(dirname($target))) { throw new RuntimeException('Cannot create output directory.'); }
  if (! copy($source, $target)) { throw new RuntimeException('Cannot copy '.$relative); }
  if ($mode === 'hosting' && strtolower(pathinfo($target, PATHINFO_EXTENSION)) === 'php' && filesize($target) > 1000000) { $oversize[] = $relative; }
 }
 $index++;
}
if ($mode === 'hosting') {
 foreach (['bootstrap/cache', 'storage/app/private', 'storage/app/public', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/framework/testing', 'storage/logs'] as $directory) {
  if (! is_dir($output.'/'.$directory)) { mkdir($output.'/'.$directory, 0755, true); }
 }
 copy($root.'/deployment/root.htaccess', $output.'/.htaccess');
 copy($root.'/deployment/env.infinityfree.example', $output.'/.env');
}
echo 'Created: '.$output.PHP_EOL.'Files: '.count($files).PHP_EOL;
if ($mode === 'github') { echo "Upload the CONTENTS of each browser-batches/Batch-XX folder into the repository ROOT. Do not upload the enclosing Batch folder.\n"; }
else { echo "Edit the new HOSTING .env, then upload root .htaccess FIRST and all contents into the correct domain's htdocs.\n"; }
if ($oversize) { echo "STOP: oversized PHP files may be rejected by InfinityFree:\n".implode(PHP_EOL, $oversize).PHP_EOL; exit(1); }
