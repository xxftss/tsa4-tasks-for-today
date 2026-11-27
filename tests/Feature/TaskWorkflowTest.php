<?php
namespace Tests\Feature;
use App\Mail\TaskCompleted;
use App\Models\Task;
use App\Models\User;
use App\Services\UpdateTask;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
class TaskWorkflowTest extends TestCase
{
 use RefreshDatabase;
 protected function setUp(): void { parent::setUp(); $this->seed(); Mail::fake(); }
 private function loginUser(): void { $this->actingAs(User::factory()->create()); }
 public function test_required_public_pages_and_task_details_are_available_to_guests(): void {
  foreach (['/', '/tasks', '/profile', '/about', '/tasks/1', '/login', '/register'] as $path) { $this->get($path)->assertOk(); }
  $this->get('/tasks')->assertSee('Buy groceries')->assertSee('Submit report')->assertSee('Fix login bug')->assertDontSee('data-confirm', false);
 }
 public function test_all_management_and_notification_routes_require_login(): void {
  $this->get('/tasks/create')->assertRedirect(route('login'));
  $this->get('/tasks/1/edit')->assertRedirect(route('login'));
  $this->post('/tasks', ['title' => 'Guest task', 'status' => 'pending'])->assertRedirect(route('login'));
  $this->put('/tasks/1', ['title' => 'Guest change', 'status' => 'done'])->assertRedirect(route('login'));
  $this->patch('/tasks/1', ['title' => 'Guest change', 'status' => 'done'])->assertRedirect(route('login'));
  $this->delete('/tasks/1')->assertRedirect(route('login'));
  $this->get('/notifications')->assertRedirect(route('login'));
  $this->assertDatabaseCount('tasks', 3);
  $this->assertDatabaseHas('tasks', ['id' => 1, 'is_archived' => false, 'status' => 'pending']);
  Mail::assertNothingSent();
 }
 public function test_create_validates_title_status_and_description_and_keeps_old_input(): void {
  $this->loginUser();
  $this->from('/tasks/create')->post('/tasks', ['title' => '', 'status' => 'invalid', 'description' => 'Keep this text'])
   ->assertRedirect('/tasks/create')->assertSessionHasErrors(['title', 'status'])->assertSessionHasInput('description', 'Keep this text');
  $this->post('/tasks', ['title' => 'ab', 'status' => 'pending', 'description' => str_repeat('x', 2001)])->assertSessionHasErrors(['title', 'description']);
  $this->post('/tasks', ['title' => str_repeat('x', 256), 'status' => 'pending'])->assertSessionHasErrors('title');
  $this->post('/tasks', ['title' => "Two\nlines", 'status' => 'pending'])->assertSessionHasErrors('title');
  $this->assertDatabaseCount('tasks', 3);
 }
 public function test_authenticated_user_can_create_a_task_but_cannot_mass_assign_archival(): void {
  $this->loginUser();
  $this->post('/tasks', ['title' => 'Prepare for class', 'description' => 'Read the guide', 'status' => 'pending', 'is_archived' => true])
   ->assertRedirect(route('tasks.index'))->assertSessionHas('success');
  $this->assertDatabaseHas('tasks', ['title' => 'Prepare for class', 'status' => 'pending', 'is_archived' => false]);
  Mail::assertNothingSent();
 }
 public function test_edit_is_prefilled_and_invalid_update_keeps_saved_record(): void {
  $this->loginUser();
  $this->get('/tasks/1/edit')->assertOk()->assertSee('value="Buy groceries"', false);
  $this->put('/tasks/1', ['title' => '', 'status' => 'wrong'])->assertSessionHasErrors(['title', 'status']);
  $this->assertDatabaseHas('tasks', ['id' => 1, 'title' => 'Buy groceries', 'status' => 'pending']);
 }
 public function test_pending_to_pending_update_saves_without_an_email(): void {
  $this->loginUser();
  $this->put('/tasks/1', ['title' => 'Buy weekly groceries', 'description' => 'Updated text', 'status' => 'pending'])->assertRedirect(route('tasks.index'));
  $this->assertDatabaseHas('tasks', ['id' => 1, 'title' => 'Buy weekly groceries']);
  Mail::assertNothingSent(); $this->assertDatabaseCount('task_completions', 0);
 }
 public function test_pending_to_done_sends_exactly_one_email_to_the_configured_recipient(): void {
  $this->loginUser();
  $this->put('/tasks/1', ['title' => 'Buy groceries', 'description' => 'Everything is ready.', 'status' => 'done'])->assertRedirect(route('tasks.index'));
  Mail::assertSent(TaskCompleted::class, fn ($mail) => $mail->hasTo('teacher@example.test') && $mail->taskTitle === 'Buy groceries');
  Mail::assertSentCount(1);
  $this->assertDatabaseHas('tasks', ['id' => 1, 'status' => 'done']);
  $this->assertDatabaseHas('task_completions', ['task_id' => 1, 'recipient' => 'teacher@example.test']);
 }
 public function test_repeated_save_of_done_task_does_not_resend(): void {
  $this->loginUser();
  $fields = ['title' => 'Buy groceries', 'status' => 'done'];
  $this->put('/tasks/1', $fields)->assertSessionHasNoErrors();
  $this->put('/tasks/1', ['title' => 'Buy groceries completed', 'status' => 'done'])->assertSessionHasNoErrors();
  Mail::assertSentCount(1); $this->assertDatabaseCount('task_completions', 1);
 }
 public function test_seeded_done_task_does_not_send_when_edited(): void {
  $this->loginUser();
  $this->put('/tasks/3', ['title' => 'Login bug resolved', 'status' => 'done'])->assertSessionHasNoErrors();
  Mail::assertNothingSent(); $this->assertDatabaseCount('task_completions', 0);
 }
 public function test_reopening_then_completing_is_a_new_transition(): void {
  $this->loginUser();
  foreach (['done', 'pending', 'done'] as $status) {
   $this->put('/tasks/1', ['title' => 'Buy groceries', 'status' => $status])->assertSessionHasNoErrors();
  }
  Mail::assertSentCount(2); $this->assertDatabaseCount('task_completions', 2);
 }
 public function test_stale_model_does_not_generate_a_duplicate_email(): void {
  $stale = Task::findOrFail(1); $fields = ['title' => 'Buy groceries', 'status' => 'done'];
  app(UpdateTask::class)->handle(Task::findOrFail(1), $fields);
  $this->assertFalse(app(UpdateTask::class)->handle($stale, $fields));
  Mail::assertSentCount(1); $this->assertDatabaseCount('task_completions', 1);
 }
 public function test_creating_a_done_task_does_not_trigger_update_notification(): void {
  $this->loginUser();
  $this->post('/tasks', ['title' => 'Already finished work', 'status' => 'done'])->assertSessionHasNoErrors();
  Mail::assertNothingSent(); $this->assertDatabaseCount('task_completions', 0);
 }
 public function test_archive_preserves_record_and_hides_it_from_list_and_edit(): void {
  $this->loginUser(); $this->delete('/tasks/1')->assertRedirect(route('tasks.index'));
  $this->assertDatabaseCount('tasks', 3); $this->assertDatabaseHas('tasks', ['id' => 1, 'is_archived' => true]);
  $this->get('/tasks')->assertDontSee('Buy groceries');
  $this->get('/tasks/1')->assertNotFound(); $this->get('/tasks/1/edit')->assertNotFound();
  $this->put('/tasks/1', ['title' => 'Archived change', 'status' => 'done'])->assertNotFound();
  Mail::assertNothingSent();
 }
 public function test_notification_preview_is_protected_and_escapes_task_input(): void {
  $this->loginUser();
  $title = '<script>alert(1)</script>';
  $this->put('/tasks/1', ['title' => $title, 'status' => 'done'])->assertSessionHasNoErrors();
  $this->get('/notifications')->assertOk()->assertSee('1 generated completion email.');
  $id = \App\Models\TaskCompletion::firstOrFail()->id;
  $this->get('/notifications/'.$id)->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
  $this->post('/logout');
  $this->get('/notifications/'.$id)->assertRedirect(route('login'));
 }
 public function test_mail_failure_rolls_back_status_and_does_not_record_a_success(): void {
  $this->loginUser();
  Mail::shouldReceive('to')->once()->with('teacher@example.test')->andThrow(new \RuntimeException('Simulated transport failure'));
  $this->from('/tasks/1/edit')->put('/tasks/1', ['title' => 'Buy groceries', 'status' => 'done'])
   ->assertRedirect('/tasks/1/edit')->assertSessionHasErrors('status');
  $this->assertDatabaseHas('tasks', ['id' => 1, 'status' => 'pending']);
  $this->assertDatabaseCount('task_completions', 0);
 }
}
