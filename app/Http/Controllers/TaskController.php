<?php
namespace App\Http\Controllers;
use App\Exceptions\CompletionNotificationFailed;
use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Services\UpdateTask;
class TaskController extends Controller
{
 public function index() {
  return view('tasks.index', ['tasks' => Task::active()->orderByDesc('id')->paginate(10),
   'total' => Task::active()->count(), 'pending' => Task::active()->where('status', 'pending')->count(),
   'done' => Task::active()->where('status', 'done')->count()]);
 }
 public function show(Task $task) { abort_if($task->is_archived, 404); return view('tasks.show', compact('task')); }
 public function create() { return view('tasks.form', ['task' => new Task(['status' => 'pending'])]); }
 public function store(TaskRequest $request) {
  Task::create($request->validated());
  return to_route('tasks.index')->with('success', 'Task created successfully.');
 }
 public function edit(Task $task) { abort_if($task->is_archived, 404); return view('tasks.form', compact('task')); }
 public function update(TaskRequest $request, Task $task, UpdateTask $updater) {
  abort_if($task->is_archived, 404);
  try { $sent = $updater->handle($task, $request->validated()); }
  catch (CompletionNotificationFailed $exception) {
   report($exception);
   return back()->withErrors(['status' => 'The notification could not be generated, so the change was not saved. Check the mail configuration and try again.'])->withInput();
  }
  return to_route('tasks.index')->with('success', $sent ? 'Task completed. A completion email was generated.' : 'Task updated successfully.');
 }
 public function destroy(Task $task) {
  // Archiving updates a flag; the record is never physically deleted.
  Task::active()->whereKey($task->id)->update(['is_archived' => true, 'updated_at' => now()]);
  return to_route('tasks.index')->with('success', 'Task archived. Its database record has been preserved.');
 }
}
