<?php
if (PHP_SAPI !== 'cli') { exit("Run in PowerShell.\n"); }
echo 'PHP '.PHP_VERSION.PHP_EOL.'Loaded ini: '.(php_ini_loaded_file() ?: '(none)').PHP_EOL;
$ok = version_compare(PHP_VERSION, '8.2', '>=');
foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'PDO', 'pdo_sqlite', 'pdo_mysql', 'session', 'tokenizer', 'xml', 'zip'] as $extension) {
 $loaded = extension_loaded($extension);
 echo ($loaded ? 'OK      ' : 'MISSING ').$extension.PHP_EOL;
 if (! $loaded) { $ok = false; }
}
exit($ok ? 0 : 1);
