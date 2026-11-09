<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Facades\Auth;

class ReplaceBookRequest extends BaseBookRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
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

        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        // Regular users cannot reassign book ownership.
        if (in_array('update-own', $abilities, true)) {
            $rules['data.relationships.user.data.id'] = 'prohibited';
        }

        return $rules;
    }
}
