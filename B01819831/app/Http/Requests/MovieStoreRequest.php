<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieStoreRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255', 'unique:movies,title'], 
            'summary' => ['nullable', 'string'],
            'release_year' => ['nullable', 'integer', 'min:1888', 'max:' . (date('Y') + 1)], 
            'director_id' => ['nullable', 'exists:directors,id'], 
            
            'poster' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5000'], 
            
            'actors' => ['nullable', 'array'],
            'actors.*' => ['nullable', 'exists:actors,id'],
        ];
    }
}
