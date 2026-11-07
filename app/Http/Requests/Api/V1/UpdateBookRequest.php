<?php

namespace App\Http\Requests\Api\V1;

class UpdateBookRequest extends BaseBookRequest
{
    public function rules(): array
    {
        return [
            'data.attributes.title' => 'sometimes|string|max:255',
            'data.attributes.author' => 'sometimes|string|max:255',
            'data.attributes.genre' => 'sometimes|string|max:255',
            'data.attributes.quantity' => 'sometimes|integer|min:0',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];
    }
}