<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends BaseUserRequest
{
    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.name' => 'sometimes|required|string|max:255',
            'data.attributes.email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->route('user')),
            ],
            'data.attributes.password' => [
                'sometimes',
                'required',
                'string',
                Password::min(8),
            ],
            'data.attributes.isManager' => 'sometimes|boolean',
        ];
    }
}
