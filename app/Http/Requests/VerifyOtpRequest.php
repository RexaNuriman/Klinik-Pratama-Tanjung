<?php

namespace App\Http\Requests;

<<<<<<< HEAD
use Illuminate\Contracts\Validation\ValidationRule;
=======
>>>>>>> origin/feat/login_register
use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
<<<<<<< HEAD
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
=======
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
>>>>>>> origin/feat/login_register
