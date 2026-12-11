<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class ProtectChartello
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->authorize($request)) {
            abort(404);
        }

        return $next($request);
    }

    /**
     * Define the authorization logic for accessing Chartello.
     *
     * @param $request
     * @return bool
     */
    protected function authorize($request)
    {
        if (App::environment('local')) {
            return true;
        }

        return $request->user() && in_array($request->user()->email, [
            //
        ]);
    }
}
