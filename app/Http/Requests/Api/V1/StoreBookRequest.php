<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Facades\Auth;

class StoreBookRequest extends BaseBookRequest
{
    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string|max:255',
            'data.attributes.author' => 'required|string|max:255',
            'data.attributes.genre' => 'required|string|max:255',
            'data.attributes.quantity' => 'required|integer|min:0',
            'data.relationships.user.data.id' => 'required|integer|exists:users,id',
        ];

        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        // Regular users can only create books assigned to themselves.
        if (in_array('create-own', $abilities, true)) {
            $rules['data.relationships.user.data.id'] .= '|in:' . Auth::guard('api')->id();
        }

        return $rules;
    }
}
