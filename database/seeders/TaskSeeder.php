<?php
namespace Database\Seeders;
use App\Models\Task;
use Illuminate\Database\Seeder;
class TaskSeeder extends Seeder
{
 public function run(): void {
  foreach ([
   ['id' => 1, 'title' => 'Buy groceries', 'description' => 'Pick up the items on the weekly list.', 'status' => 'pending'],
   ['id' => 2, 'title' => 'Submit report', 'description' => 'Review the report before submission.', 'status' => 'pending'],
   ['id' => 3, 'title' => 'Fix login bug', 'description' => 'Confirm the login form works correctly.', 'status' => 'done'],
  ] as $data) {
   Task::unguarded(fn () => Task::firstOrCreate(['id' => $data['id']], collect($data)->except('id')->all()));
  }
 }
}
