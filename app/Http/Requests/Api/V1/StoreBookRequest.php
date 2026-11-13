<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Support\Facades\Auth;

class StoreBookRequest extends BaseBookRequest
{
    public function rules(): array
    {
        $user = Auth::guard('api')->user();

        $userIdAttr = 'data.relationships.user.data.id';

        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string|max:255',
            'data.attributes.author' => 'required|string|max:255',
            'data.attributes.genre' => 'required|string|max:255',
            'data.attributes.quantity' => 'required|integer|min:0',

            // Default: users can only assign themselves as owner.
            $userIdAttr => $userRule . '|in:' . $user->id,
        ];

        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        // Only managers with the broad create ability can assign another user.
        if (in_array('create', $abilities, true)) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }
}
