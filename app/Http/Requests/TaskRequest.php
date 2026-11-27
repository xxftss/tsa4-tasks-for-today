<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class TaskRequest extends FormRequest
{
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array {
  return ['title' => ['required', 'string', 'min:3', 'max:255', 'regex:/^[^\r\n]+$/u'],
   'description' => ['nullable', 'string', 'max:2000'], 'status' => ['required', Rule::in(['pending', 'done'])]];
 }
 public function messages(): array { return ['title.regex' => 'The task title must be a single line.']; }
}
