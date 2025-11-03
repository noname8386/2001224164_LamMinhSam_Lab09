<?php

namespace App\Http\Middleware;

use Closure;
// use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        // Nếu người dùng chưa đăng nhập và đang truy cập route bảo vệ → chuyển đến /login
        if (!$request->expectsJson()) {
            return route('login');
        }
        return null;
    }
}
