<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;

class VerifyCsrfToken extends BaseVerifier
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        // 'chat/*',
        // 'case_recroding/laurl_ck',
        // 'users/get_sub_reasons',
        // 'dashboard/*'
    ];
}
