<?php

namespace App\Http\Requests;

<<<<<<< HEAD
use Illuminate\Contracts\Validation\ValidationRule;
=======
>>>>>>> origin/feat/login_register
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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

    protected function prepareForValidation(): void
    {
        $rawLogin = $this->input('username', $this->input('login', $this->input('email')));

        $this->merge([
            'username' => is_string($rawLogin) ? trim($rawLogin) : $rawLogin,
        ]);
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];
    }
}
>>>>>>> origin/feat/login_register
