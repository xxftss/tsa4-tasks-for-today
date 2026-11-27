<?php
namespace Tests\Feature;
use App\Models\Task;
use App\Models\User;
use App\Services\MySqlExport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ExportTest extends TestCase
{
 use RefreshDatabase;
 public function test_export_preserves_records_and_quotes_text_as_hex_without_exporting_reset_tokens(): void {
  $user = User::factory()->create();
  Task::factory()->create(['title' => "O'Neil \\ Task"]);
  \Illuminate\Support\Facades\DB::table('password_reset_tokens')->insert(['email' => $user->email, 'token' => 'NEVER_EXPORT_THIS_TOKEN', 'created_at' => now()]);
  $path = app(MySqlExport::class)->export(storage_path('framework/testing/export-test.sql'));
  try {
   $sql = file_get_contents($path);
   $this->assertStringContainsString('CREATE TABLE `task_completions`', $sql);
   $this->assertStringContainsString('CONVERT(0x'.bin2hex("O'Neil \\ Task").' USING utf8mb4)', $sql);
   $this->assertStringContainsString('CONVERT(0x'.bin2hex($user->password).' USING utf8mb4)', $sql);
   $this->assertStringNotContainsString('NEVER_EXPORT_THIS_TOKEN', $sql);
   $this->assertStringNotContainsString('DROP TABLE', $sql);
  } finally { if (is_file($path)) { unlink($path); } }
 }
}
