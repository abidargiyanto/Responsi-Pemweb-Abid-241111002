<?php
// app/Http/Requests/StoreTaskRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Tetap TRUE, karena otorisasi dihandle oleh middleware 'auth' di TaskController.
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
            // Validasi: 'title' wajib diisi, berupa string, dan maksimal 255 karakter
            'title' => 'required|string|max:255', 
            
            // Validasi: 'description' boleh kosong (nullable) dan berupa string
            'description' => 'nullable|string', 
            
            // CATATAN: Field 'status' tidak dimasukkan karena diisi otomatis 
            // oleh migration/model dengan nilai default 'belum_mulai'.
            // Jika Anda ingin mengizinkan pengiriman is_completed dari form create:
            // 'is_completed' => 'nullable|boolean',
        ];
    }
}