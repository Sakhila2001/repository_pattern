<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|unique:categories|max:200',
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
            'title.unique' => 'This category already exists.',
            'title.max' => 'Category title cannot exceed 200 characters.',
        ];
    }
}
