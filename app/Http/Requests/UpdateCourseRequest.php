<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'instructor_id' => 'required|exists:users,id',
            'title' => [
                'required',
                'string',
                'max:200',
                Rule::unique('courses', 'title')->ignore($this->route('course')),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'preview_video' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'duration_hours' => 'nullable|integer|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:255',
            'what_you_learn' => 'nullable|array',
            'what_you_learn.*' => 'string|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'instructor_id.required' => 'Instruktur wajib dipilih.',
            'instructor_id.exists' => 'Instruktur tidak valid.',
            'title.required' => 'Judul course wajib diisi.',
            'title.unique' => 'Judul course sudah digunakan.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'short_description.max' => 'Deskripsi singkat maksimal 500 karakter.',
            'thumbnail.image' => 'File harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2MB.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
            'level.required' => 'Level wajib dipilih.',
            'level.in' => 'Level tidak valid.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
