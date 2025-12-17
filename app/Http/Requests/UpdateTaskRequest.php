<?php
// app/Http/Requests/UpdateTaskRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        // Deteksi apakah ini request update status cepat (Hanya ada status, tidak ada title)
        if (!$this->has('title') && $this->has('status')) {
            // JIKA HANYA UPDATE STATUS, JANGAN PAKSA VALIDASI TITLE DAN DESCRIPTION
            return [
                'status' => ['required', Rule::in(['belum_mulai', 'in_progress', 'completed'])],
            ];
        }

        // JIKA INI UPDATE LENGKAP DARI FORM EDIT
        return [
            'title' => 'required|string|max:255', 
            'description' => 'nullable|string', 
            'status' => ['required', Rule::in(['belum_mulai', 'in_progress', 'completed'])],
            'is_completed' => 'nullable|boolean',
        ];
    }
}