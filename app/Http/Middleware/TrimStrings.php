<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\LimitsInputKeyBytes;
use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
    use LimitsInputKeyBytes;

    /**
     * The names of the attributes that should not be trimmed.
     *
     * @var array<int, string>
     */
    protected $except = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    protected function transform($key, $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return parent::transform($key, $value);
    }
}
