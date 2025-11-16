<?php

namespace App\Http\Requests\AuthRequests;

use App\Models\User;
use App\Rules\CheckBadWords;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'username' => ['required','min:3','max:30', 'unique:users,username', new CheckBadWords, 'regex:/^[A-Za-z0-9](?:[A-Za-z0-9]|[._-](?=[A-Za-z0-9]))*[A-Za-z0-9]$/'],
            'name' => ['required', 'min:2', 'string', 'max:30', 'regex:/^[a-zA-Z\s]+$/', new CheckBadWords],
            'email' => 'required|email:filter|unique:users,email',
            'password' => 'nullable|same:password_confirmation|min:6',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            // 'phone' => 'nullable|string|phone:INTERNATIONAL',
        ];
    }
}
