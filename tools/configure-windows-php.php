<?php

// Run with the lab's existing PHP. Creates a PERSONAL ini, not a system change.
if (PHP_SAPI !== 'cli') {
    exit("Run this in PowerShell, not a web browser.\n");
}

$destination = $argv[1] ?? '';
if ($destination === '') {
    fwrite(STDERR, "Usage: php configure-lab-php.php PERSONAL_TOOLS_DIRECTORY\n");
    exit(1);
}

$phpDirectory = dirname(PHP_BINARY);
$extensionDirectory = $phpDirectory.DIRECTORY_SEPARATOR.'ext';
$source = php_ini_loaded_file();
if (! $source) {
    foreach (['php.ini-development', 'php.ini-production'] as $candidate) {
        if (is_file($phpDirectory.DIRECTORY_SEPARATOR.$candidate)) {
            $source = $phpDirectory.DIRECTORY_SEPARATOR.$candidate;
            break;
        }
    }
}
if (! $source || ! is_readable($source)) {
    fwrite(STDERR, "Cannot find a readable PHP configuration. Ask the lab technician for the PHP installation location.\n");
    exit(1);
}

$extensions = ['curl', 'fileinfo', 'gd', 'mbstring', 'openssl', 'exif', 'pdo_mysql', 'pdo_sqlite', 'sqlite3', 'zip'];
$dlls = [];
foreach ($extensions as $extension) {
    $dll = 'php_'.$extension.'.dll';
    if (is_file($extensionDirectory.DIRECTORY_SEPARATOR.$dll)) {
        $dlls[] = $dll;
    } elseif (! extension_loaded($extension)) {
        fwrite(STDERR, "Missing PHP extension file: ".$extensionDirectory.DIRECTORY_SEPARATOR.$dll."\nAsk the lab technician to provide this extension for this PHP build.\n");
        exit(1);
    }
}

$lines = preg_split('/\r\n|\r|\n/', file_get_contents($source));
$kept = [];
foreach ($lines as $line) {
    if (preg_match('/^\s*;?\s*(extension_dir|upload_max_filesize|post_max_size|memory_limit)\s*=/i', $line)) {
        continue;
    }
    if (preg_match('/^\s*;?\s*extension\s*=\s*([^;]+)/i', $line, $match)) {
        $extension = strtolower(basename(str_replace('\\', '/', trim($match[1], " \t\"'"))));
        $extension = preg_replace('/^php_|\.dll$/i', '', $extension);
        if (in_array($extension, $extensions, true)) {
            continue;
        }
    }
    $kept[] = $line;
}

$kept[] = '';
$kept[] = '; Personal TSA4 lab settings';
$kept[] = 'extension_dir="'.str_replace('\\', '/', $extensionDirectory).'"';
foreach ($dlls as $dll) {
    $kept[] = 'extension='.$dll;
}
$kept[] = 'upload_max_filesize=8M';
$kept[] = 'post_max_size=12M';
$kept[] = 'memory_limit=256M';

if (! is_dir($destination) && ! mkdir($destination, 0700, true) && ! is_dir($destination)) {
    fwrite(STDERR, "Cannot create your personal tools directory.\n");
    exit(1);
}
$output = rtrim($destination, '\\/').DIRECTORY_SEPARATOR.'php.ini';
if (file_put_contents($output, implode(PHP_EOL, $kept).PHP_EOL) === false) {
    fwrite(STDERR, "Cannot write your personal php.ini.\n");
    exit(1);
}
echo "Personal PHP configuration created: ".$output.PHP_EOL;
echo "The XAMPP installation was not modified. Set PHPRC to your personal tools directory, then run php --ini.\n";
