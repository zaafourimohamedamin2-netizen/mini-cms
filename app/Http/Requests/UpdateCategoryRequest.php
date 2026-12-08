<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateCategoryRequest extends FormRequest
{
 public function authorize(): bool { return $this->user()?->can('manage-categories') ?? false; }
 public function rules(): array { return ['name'=>['required','string','max:255',Rule::unique('categories','name')->ignore($this->route('category'))],'slug'=>['required','string','max:255',Rule::unique('categories','slug')->ignore($this->route('category'))]]; }
}
