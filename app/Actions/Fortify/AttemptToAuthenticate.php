<?php

namespace App\Actions\Fortify;

use App\Models\Utilisateur;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class AttemptToAuthenticate
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  callable  $next
     * @return mixed
     */
    public function __invoke($request, $next)
    {
        $email = $request->email;
        $password = $request->password;

        if (! $this->authenticate($email, $password)) {
            throw ValidationException::withMessages([
                Fortify::username() => [trans('auth.failed')],
            ]);
        }

        return $next($request);
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @param  string  $email
     * @param  string  $password
     * @return bool
     */
    protected function authenticate($email, $password)
    {
        return Auth::attempt([
            'email' => $email,
            'password' => $password,
        ], request()->boolean('remember'));
    }
}

