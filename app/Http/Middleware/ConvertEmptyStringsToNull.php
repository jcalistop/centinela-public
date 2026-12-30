<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\LimitsInputKeyBytes;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull as Middleware;

class ConvertEmptyStringsToNull extends Middleware
{
    use LimitsInputKeyBytes;
}
