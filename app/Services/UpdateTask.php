<?php
namespace App\Services;
use App\Exceptions\CompletionNotificationFailed;
use App\Mail\TaskCompleted;
use App\Models\Task;
use App\Models\TaskCompletion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;
class UpdateTask
{
 public function handle(Task $task, array $validated): bool {
  // Re-read under a row lock rather than using the possibly stale route-bound status.
  return DB::transaction(function () use ($task, $validated) {
   $current = Task::active()->lockForUpdate()->findOrFail($task->id);
   $becameDone = $current->status !== 'done' && $validated['status'] === 'done';
   $current->update($validated);
   if ($becameDone) {
    $recipient = config('tasks.completion_recipient');
    $completed = now();
    try {
     if (! is_string($recipient) || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
      throw new \InvalidArgumentException('TASK_COMPLETED_RECIPIENT must contain a valid email address.');
     }
     Mail::to($recipient)->send(new TaskCompleted($current->title, $current->description, $completed->format('Y-m-d H:i:s T')));
    } catch (Throwable $exception) {
     throw new CompletionNotificationFailed('The completion notification could not be generated.', 0, $exception);
    }
    TaskCompletion::create(['task_id' => $current->id, 'task_title' => $current->title,
     'task_description' => $current->description, 'recipient' => $recipient,
     'mailer' => config('mail.default'), 'completed_at' => $completed]);
   }
   return $becameDone;
  });
 }
}
