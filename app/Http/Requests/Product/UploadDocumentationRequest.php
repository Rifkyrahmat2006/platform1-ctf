<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UploadDocumentationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'document_type' => 'required|in:user_manual,api_documentation,technical_guide,release_notes,other',
            'file' => 'required|file|max:51200|mimes:pdf,doc,docx,txt,md',
            'version_label' => 'nullable|string|max:50',
            'is_published' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Document title is required',
            'document_type.required' => 'Document type is required',
            'file.required' => 'File is required',
            'file.max' => 'File size must not exceed 50MB',
        ];
    }
}
