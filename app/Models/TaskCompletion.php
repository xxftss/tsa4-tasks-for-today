<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TaskCompletion extends Model
{
    protected $fillable = ['task_id', 'task_title', 'task_description', 'recipient', 'mailer', 'completed_at'];
    protected function casts(): array { return ['completed_at' => 'datetime']; }
}
