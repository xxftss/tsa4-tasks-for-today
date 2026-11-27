<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
class TaskCompleted extends Mailable
{
 use Queueable, SerializesModels;
 public function __construct(public string $taskTitle, public ?string $taskDescription, public string $completedAt) {}
 public function envelope(): Envelope { return new Envelope(subject: 'Task completed: '.$this->taskTitle); }
 public function content(): Content { return new Content(view: 'emails.task-completed'); }
 public function attachments(): array { return []; }
}
