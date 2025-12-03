<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Redirect;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $permission
     * @return mixed
     */
    public function handle($request, Closure $next, $permission)
    {
        if(!Auth::guest())
        {
            if(Auth::user()->can($permission))
            {
                return $next($request);
            }
            else
            {
                flash("Access Denied", "danger", "error");
                return back();
            }
        }
        else
        {
            return redirect('/');
        }
    }
}
