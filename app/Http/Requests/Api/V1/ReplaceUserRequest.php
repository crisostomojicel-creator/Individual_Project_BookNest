<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ReplaceUserRequest extends BaseUserRequest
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
                Rule::unique('users', 'email')->ignore($this->route('user')),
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
