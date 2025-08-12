<?php

namespace App\Http\Middleware;

use App\Helpers\IpaService;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Auth\AuthManager;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EngineerVerify
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $login = $request->get('username');
        $user  = User::where('login', $login)->first();

        if(!isset($user)) {
            throw ValidationException::withMessages([
                                                        $this->username() => ['Пользователя не существует в системе'],
                                                    ]);
        }

        if ((new IpaService())->bindUser(['login' => $login, 'password' => $request->get('password')])) {
            Auth::login($user);
            return redirect($this->redirectTo);
        }

        return redirect('engineer/login')->withErrors(['msg' => 'Ошибка в авторизаций']);
    }
}
