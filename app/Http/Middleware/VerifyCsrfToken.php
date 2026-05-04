<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'midtrans/notification',
    ];
}