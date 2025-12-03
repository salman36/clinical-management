<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Auth;

class ApiAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
       $user =  User::where(['username' =>$request->getUser(), 'password' => $request->getPassword()])->get();
     
        if (!empty( $user) && count($user) >0 ) {
        // if (Auth::attempt(['username' =>$request->getUser(), 'password' => $request->getPassword()])) {
            return $next($request);
        }else{
            // return $next($request);
            return response(["success"=>false, "StatusCode" => 8001, "message" => "Error! Authorization failed"  ]);
        }
    }
}
