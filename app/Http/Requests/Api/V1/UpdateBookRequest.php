<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Facades\Auth;

class UpdateBookRequest extends BaseBookRequest
{
    public function rules(): array
    {
        $rules = [
            'data.attributes.title' => 'sometimes|string|max:255',
            'data.attributes.author' => 'sometimes|string|max:255',
            'data.attributes.genre' => 'sometimes|string|max:255',
            'data.attributes.quantity' => 'sometimes|integer|min:0',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];

        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        // Regular users cannot reassign book ownership.
        if (in_array('update-own', $abilities, true)) {
            $rules['data.relationships.user.data.id'] = 'prohibited';
        }

        return $rules;
    }
}
