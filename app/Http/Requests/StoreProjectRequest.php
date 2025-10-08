<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; } // Anyone can create a project for themselves
    public function rules(): array {
        return ['title' => 'required|string|max:255'];
}
}
