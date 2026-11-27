<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class MySqlExport
{
 public function export(?string $destination = null): string {
  $sql = "-- PRIVATE TSA4 initial hosting export: includes account password hashes.\n-- Import into a NEW EMPTY MySQL database. No tables are dropped.\nSET NAMES utf8mb4;\n\n";
  $sql .= "CREATE TABLE `users` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `name` VARCHAR(255) NOT NULL, `email` VARCHAR(255) NOT NULL UNIQUE, `email_verified_at` TIMESTAMP NULL, `password` VARCHAR(255) NOT NULL, `remember_token` VARCHAR(100) NULL, `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `password_reset_tokens` (`email` VARCHAR(255) NOT NULL PRIMARY KEY, `token` VARCHAR(255) NOT NULL, `created_at` TIMESTAMP NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `tasks` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `title` VARCHAR(255) NOT NULL, `description` TEXT NULL, `status` VARCHAR(20) NOT NULL DEFAULT 'pending', `is_archived` TINYINT(1) NOT NULL DEFAULT 0, `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL, KEY `tasks_is_archived_index` (`is_archived`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n";
  $sql .= "CREATE TABLE `task_completions` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `task_id` BIGINT UNSIGNED NOT NULL, `task_title` VARCHAR(255) NOT NULL, `task_description` TEXT NULL, `recipient` VARCHAR(255) NOT NULL, `mailer` VARCHAR(30) NOT NULL, `completed_at` TIMESTAMP NOT NULL, `created_at` TIMESTAMP NULL, `updated_at` TIMESTAMP NULL, CONSTRAINT `task_completions_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n";
  // Reset tokens are deliberately NOT exported. Registration/login still work on hosting.
  DB::transaction(function () use (&$sql) {
   foreach (['users', 'tasks', 'task_completions'] as $table) {
    $rows = DB::table($table)->orderBy('id')->get();
    if ($rows->isEmpty()) { continue; }
    $columns = array_keys((array) $rows->first());
    $values = [];
    foreach ($rows as $row) {
     $fields = [];
     foreach ($columns as $column) {
      $value = $row->$column;
      if ($value === null) { $fields[] = 'NULL'; }
      elseif (in_array($column, ['id', 'task_id', 'is_archived'], true)) { $fields[] = (string) (int) $value; }
      elseif ((string) $value === '') { $fields[] = "''"; }
      else { $fields[] = 'CONVERT(0x'.bin2hex((string) $value).' USING utf8mb4)'; }
     }
     $values[] = '('.implode(', ', $fields).')';
    }
    $sql .= 'INSERT INTO `'.$table.'` (`'.implode('`, `', $columns).'`) VALUES'."\n".implode(",\n", $values).";\n\n";
   }
  });
  $path = $destination ?? database_path('exports/tsa4-private.sql');
  if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0700, true) && ! is_dir(dirname($path))) { throw new \RuntimeException('Cannot create export directory.'); }
  if (file_put_contents($path, $sql) === false) { throw new \RuntimeException('Cannot write MySQL export.'); }
  return $path;
 }
}
