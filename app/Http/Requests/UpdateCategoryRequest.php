<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $categoryId = $this->route('id');

        return [
            'title' => [
                'required',
                'max:200',
                Rule::unique('categories', 'title')->ignore($categoryId),
            ],
            'code' => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'rating' => 'nullable|integer',
            'small_number' => 'nullable|integer',
            'big_number' => 'nullable|integer',
            'views' => 'nullable|integer',
            'price' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'status' => 'nullable|boolean',
            'available_from' => 'nullable|date',
            'published_at' => 'nullable|date',
            'delivery_time' => 'nullable',
            'last_viewed_at' => 'nullable|date',
            'year_created' => 'nullable|integer',
            'type' => 'nullable|in:physical,digital',
            'image_path' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Category title is required.',
            'title.unique' => 'This category title is already taken.',
            'title.max' => 'Category title cannot exceed 200 characters.',
        ];
    }
}
