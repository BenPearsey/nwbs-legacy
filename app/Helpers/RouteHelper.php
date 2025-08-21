<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;

class RouteHelper
{
public static function embeddedRoute(string $name, $params = [], bool $absolute = true): string
{
    // If scalar (e.g. int or string), convert to proper route param array
    if (!is_array($params)) {
        $params = [$params];
    }

    // Append `embedded=1` if in embedded mode
    if (Request::query('embedded') === '1') {
        $params['embedded'] = 1;
    }

    return route($name, $params, $absolute);
}

}
