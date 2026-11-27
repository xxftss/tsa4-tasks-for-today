<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;
class AuthenticationTest extends TestCase
{
 use RefreshDatabase;
 public function test_user_can_register_and_password_is_hashed(): void {
  $this->post('/register', ['name' => 'Demo Student', 'email' => 'student@example.test', 'password' => 'Classroom123!', 'password_confirmation' => 'Classroom123!'])
   ->assertRedirect(route('dashboard', absolute: false));
  $this->assertAuthenticated();
  $user = User::where('email', 'student@example.test')->firstOrFail();
  $this->assertNotSame('Classroom123!', $user->password); $this->assertTrue(Hash::check('Classroom123!', $user->password));
 }
 public function test_registration_rejects_invalid_email_short_password_and_missing_name(): void {
  $this->post('/register', ['name' => '', 'email' => 'invalid', 'password' => 'short', 'password_confirmation' => 'different'])
   ->assertSessionHasErrors(['name', 'email', 'password']);
  $this->assertDatabaseCount('users', 0); $this->assertGuest();
 }
 public function test_registration_rejects_duplicate_email(): void {
  User::factory()->create(['email' => 'existing@example.test']);
  $this->post('/register', ['name' => 'Another User', 'email' => 'existing@example.test', 'password' => 'Classroom123!', 'password_confirmation' => 'Classroom123!'])->assertSessionHasErrors('email');
  $this->assertDatabaseCount('users', 1);
 }
 public function test_login_rejects_bad_password(): void {
  $user = User::factory()->create();
  $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
  $this->assertGuest();
 }
 public function test_user_can_login_and_logout(): void {
  $user = User::factory()->create();
  $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard', absolute: false));
  $this->assertAuthenticatedAs($user);
  $this->post('/logout')->assertRedirect('/'); $this->assertGuest();
 }
 public function test_password_reset_notification_can_be_generated(): void {
  Notification::fake(); $user = User::factory()->create();
  $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
  Notification::assertSentTo($user, ResetPassword::class);
 }
}
