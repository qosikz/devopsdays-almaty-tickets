<?php

namespace App\Http\Middleware;

use App\Models\Role;
use App\Models\User;
use App\Models\UsersRole;
use Closure;
use Illuminate\Http\Request;

class DirectorOrganizationVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $role = UsersRole::query()->where('user_id', '=', auth()->id());

        if($role->exists())
        {
            $role = $role->first();

            $roleId = $role->role_id;

            $role = Role::query()->find($roleId);

            if($role->description == User::ROLE_ORGANIZATION_DIRECTOR)
            {
                return $next($request);
            }
        }

        return response()->json([
            'message' => "You don't have access for create organization",
        ], 403);
    }
}
