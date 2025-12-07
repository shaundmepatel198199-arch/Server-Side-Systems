<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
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
            'movie_id' => ['required', 'exists:movies,id'],
            
            'rating' => ['required', 'integer', 'min:1', 'max:5'], 
            
            'content' => ['nullable', 'string', 'max:1000'],
        ];
    }
    
    public function messages()
    {
        return [
            'rating.min' => 'The rating must be greater than or equal to 1 star.',
            'rating.max' => 'The rating cannot exceed 5 stars.',
        ];
    }
}
