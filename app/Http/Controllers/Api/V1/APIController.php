<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class APIController extends Controller
{
    use ApiResponses, AuthorizesRequests;

    /**
     * Checks whether the user is authorized.
     */
    public function isAble(string $ability, mixed $target): bool
    {
        try {
            $this->authorize($ability, $target);

            return true;
        } catch (AuthorizationException $e) {
            return false;
        }
    }

    /**
     * Checks whether the JWT contains a specific ability.
     */
    public function tokenCan(string $ability): bool
    {
        $abilities = Auth::guard('api')->payload()->get('abilities') ?? [];

        return in_array($ability, $abilities, true);
    }

    /**
     * Checks whether a relationship was requested.
     */
    public function include(string $relationship): bool
    {
        $param = request()->get('include');

        if (!isset($param)) {
            return false;
        }

        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }
}