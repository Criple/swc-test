<?php

namespace App\Services\Enums\Response;

enum ResponseCodesEnum: int
{
    case UNAUTHORIZED = 401;
    case FORBIDDEN = 403;
    case NOT_FOUND = 404;
    case INTERNAL_SERVER_ERROR = 500;
    case SUCCESS = 200;
}
