<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArsipBerkasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'berkas.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'berkas.required' => 'Silakan pilih file yang akan diupload.',
            'berkas.*.file' => 'Input harus berupa file.',
            'berkas.*.mimes' => 'Tipe file harus: pdf, doc, docx, jpg, jpeg, atau png.',
            'berkas.*.max' => 'Ukuran file maksimal 5MB.',
        ];
    }
}
