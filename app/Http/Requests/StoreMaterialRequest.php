<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialRequest extends FormRequest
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
        $rules = [
            'module_id' => 'required|exists:course_modules,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:video,document,link',
            'sort_order' => 'nullable|integer|min:0',
            'is_preview' => 'boolean',
            'is_active' => 'boolean',
        ];

        if ($this->type === 'video') {
            $rules['video_url'] = 'nullable|url';
            $rules['file'] = 'nullable|mimes:mp4,mov,avi,wmv|max:512000'; // 500MB max
            $rules['video_duration'] = 'nullable|string|max:10';
        } elseif ($this->type === 'document') {
            $rules['file'] = 'required|mimes:pdf,doc,docx,ppt,pptx|max:51200'; // 50MB max
        } elseif ($this->type === 'link') {
            $rules['video_url'] = 'required|url';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'module_id.required' => 'Modul wajib dipilih.',
            'module_id.exists' => 'Modul tidak valid.',
            'title.required' => 'Judul materi wajib diisi.',
            'title.max' => 'Judul materi maksimal 200 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'type.required' => 'Tipe materi wajib dipilih.',
            'type.in' => 'Tipe materi tidak valid.',
            'file.required' => 'File wajib diunggah.',
            'file.mimes' => 'Format file tidak didukung.',
            'file.max' => 'Ukuran file terlalu besar.',
            'video_url.required' => 'URL video wajib diisi.',
            'video_url.url' => 'URL video tidak valid.',
        ];
    }
}
