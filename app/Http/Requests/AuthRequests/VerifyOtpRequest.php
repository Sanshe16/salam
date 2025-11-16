<?php

namespace App\Http\Requests\AuthRequests;

use App\Models\User;
use App\Rules\CheckBadWords;
use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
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
            'otp' => ['required', 'digits:6', 'numeric'],
            'email' => 'required|email:filter|exists:users,email',
        ];
    }
}

