<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*',
        'api/home',
        'api/get-menus',
        'api/get-menu-contents',
        'api/get-logo',
        'api/get-contact',
        'api/get-careers',
        'api/get-experts',
        'api/get-projects',
        'api/get-indv-project',
    ];
}
