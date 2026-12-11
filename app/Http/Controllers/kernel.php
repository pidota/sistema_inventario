<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $routeMiddleware = [
        // otros middlewares existentes...
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ];
    
}
