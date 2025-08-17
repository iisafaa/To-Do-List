<?php

namespace App\Http\Requests;

use App\TaskStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:1|max:255',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The task title is required.',
            'title.string' => 'The task title must be a string.',
            'title.min' => 'The task title must be at least 1 character.',
            'title.max' => 'The task title must not exceed 255 characters.',

            'description.string' => 'The description must be a string.',
            'description.max' => 'The description must not exceed 1000 characters.',
        ];
    }
}
