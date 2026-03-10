<?php

namespace App\Http\Middleware;

use Closure,
    Session,
    Route,
    redirect;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\Auth;

class Authenticate {

    /**
     * The Guard implementation.
     *
     * @var Guard
     */
    protected $auth;

    /**
     * Create a new filter instance.
     *
     * @param  Guard  $auth
     * @return void
     */
    public function __construct() {
        $this->auth = Auth::guard('web');
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        /*         * *
          To check current session value match with current page added $para and else part
         */
        ini_set('open_basedir', '/www/wwwroot/primedigitizing.com/:/tmp/:/usr/bin/');
        $para = Route::current()->parameters();
        if (Auth::guard('web')->guest()) {
            if ($request->ajax()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect('/login');
            }
        } else {
            return $next($request);
        }
        return $next($request);
    }

}
