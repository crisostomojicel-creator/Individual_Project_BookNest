<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class StoreUserRequest extends BaseUserRequest
{
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'required|string|max:255',
            'data.attributes.email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'data.attributes.password' => [
                'required',
                'string',
                Password::min(8),
            ],
            'data.attributes.isManager' => 'sometimes|boolean',
        ];
    }
}
