<?php
namespace App\Http\Controllers;
use App\Mail\TaskCompleted;
use App\Models\TaskCompletion;
class CompletionController extends Controller
{
 public function index() { return view('notifications.index', ['notifications' => TaskCompletion::latest('id')->paginate(10)]); }
 public function show(TaskCompletion $notification) {
  return new TaskCompleted($notification->task_title, $notification->task_description, $notification->completed_at->format('Y-m-d H:i:s T'));
 }
}
