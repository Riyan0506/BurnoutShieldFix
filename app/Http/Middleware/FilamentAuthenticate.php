<?php

namespace App\Http\Middleware;

use Filament\Http\Middleware\Authenticate as FilamentAuthenticateMiddleware;

class FilamentAuthenticate extends FilamentAuthenticateMiddleware
{
    /**
     * Redirect unauthenticated users to the main login page (/login)
     * instead of the Filament admin login page (/admin/login).
     */
    protected function redirectTo($request): ?string
    {
        return route('login');
    }
}

