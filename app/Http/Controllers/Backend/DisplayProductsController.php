<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class DisplayProductsController extends Controller
{
    /**
     * Fallback controller placeholder to keep route registration stable.
     */
    public function __call($method, $parameters)
    {
        abort(404);
    }
}
