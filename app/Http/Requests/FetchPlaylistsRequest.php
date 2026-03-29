<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FetchPlaylistsRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'categories' => ['required', 'string'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'categories.required' => 'من ضروري إدخال فئة واحدة على الأقل.',
            'categories.string'   => 'يجب تقديم التصنيفات كنص.',
        ];
    }

    /**
     * Process the categories input and return an array of category names.
     *
     * @return array<string, string>
     */
    public function getCategories(): array
    {   
        return collect(preg_split('/\r\n|\r|\n/', $this->input('categories', ''))) // split by new lines
                ->map(fn (string $category) => trim($category)) // trim whitespace
                ->map(fn ($category) => preg_replace('/\s+/', ' ', $category)) // replace multiple spaces with single space
                ->filter()
                ->unique(fn ($category) => mb_strtolower($category)) // ensure uniqueness ignoring case
                ->values()
                ->all();

        $categoriesInput = $this->input('categories', '');
        $categories = array_filter(array_map('trim', explode("\n", $categoriesInput)));
        return $categories;
    }
}
