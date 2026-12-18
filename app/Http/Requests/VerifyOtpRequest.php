<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'otp'   => ['required', 'array', 'size:4'],
            'otp.*' => ['required', 'digits:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.required'   => 'Kode OTP 4-digit wajib diisi.',
            'otp.size'       => 'Kode OTP harus terdiri dari 4 digit.',
            'otp.*.required' => 'Semua kotak OTP wajib diisi.',
            'otp.*.digits'   => 'Setiap kotak OTP harus berupa 1 angka.',
        ];
    }
}