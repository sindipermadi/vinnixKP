<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        // user sudah lewat middleware auth, jadi aman
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],

            // Field profil tambahan
            'phone'     => ['nullable', 'string', 'max:30'],
            'headline'  => ['nullable', 'string', 'max:255'],
            'bio'       => ['nullable', 'string'],
            'city'      => ['nullable', 'string', 'max:100'],
            'province'  => ['nullable', 'string', 'max:100'],
        ];
    }
}
