<?php

namespace App\Http\Requests\Api\V1;

class ReplaceBookRequest extends BaseBookRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string|max:255',
            'data.attributes.author' => 'required|string|max:255',
            'data.attributes.genre' => 'required|string|max:255',
            'data.attributes.quantity' => 'required|integer|min:0',
            'data.relationships' => 'required|array',
            'data.relationships.user' => 'required|array',
            'data.relationships.user.data' => 'required|array',
            'data.relationships.user.data.id' => 'required|integer|exists:users,id',
        ];
    }
}