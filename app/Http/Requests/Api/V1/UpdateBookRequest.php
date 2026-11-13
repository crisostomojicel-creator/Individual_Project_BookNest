<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Facades\Auth;

class UpdateBookRequest extends BaseBookRequest
{
    public function rules(): array
    {
        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        $rules = [
            'data.attributes.title' => 'sometimes|string|max:255',
            'data.attributes.author' => 'sometimes|string|max:255',
            'data.attributes.genre' => 'sometimes|string|max:255',
            'data.attributes.quantity' => 'sometimes|integer|min:0',

            // Default: changing book ownership is prohibited.
            'data.relationships.user.data.id' => 'prohibited',
        ];

        // Only managers with the broad update ability can reassign ownership.
        if (in_array('update', $abilities, true)) {
            $rules['data.relationships.user.data.id'] =
                'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}
