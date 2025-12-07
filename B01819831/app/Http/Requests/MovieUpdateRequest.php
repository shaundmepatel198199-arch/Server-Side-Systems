<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MovieUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $movieId = $this->route('movie')->id; 

        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('movies')->ignore($movieId)],
            
            'summary' => ['nullable', 'string'],
            'release_year' => ['nullable', 'integer', 'min:1888', 'max:' . (date('Y') + 1)],
            'director_id' => ['nullable', 'exists:directors,id'],
            
            'poster' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5000'],
            
            'actors' => ['nullable', 'array'],
            'actors.*' => ['nullable', 'exists:actors,id'],
        ];
    }
}
