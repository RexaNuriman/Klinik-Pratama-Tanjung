<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('code');

        if (is_array($code)) {
            $code = implode('', $code);
        } elseif (is_string($code) && $code !== '') {
            $code = preg_replace('/\D/', '', $code);
        } elseif ($this->has('otp')) {
            $otp = $this->input('otp');
            $code = is_array($otp)
                ? implode('', $otp)
                : preg_replace('/\D/', '', (string) $otp);
        }

        $this->merge([
            'code' => $code,
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['nullable', 'email'],
            'code'  => ['required', 'digits:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode OTP 4-digit wajib diisi.',
            'code.digits'   => 'Kode OTP harus 4 digit angka.',
        ];
    }
}