<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('task_completions', function (Blueprint $table) {
   $table->id(); $table->foreignId('task_id')->constrained()->cascadeOnDelete();
   $table->string('task_title'); $table->text('task_description')->nullable(); $table->string('recipient');
   $table->string('mailer', 30); $table->timestamp('completed_at'); $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('task_completions'); }
};
