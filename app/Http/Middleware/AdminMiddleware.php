<?php
namespace App\Http\Middleware;
use Closure;
use Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     **/
    public function handle($request, Closure $next)
        {
            if(Auth::check() && Auth::user()->is_role == 1) //1 = admin
            {
                return $next($request);
            }
            else
            {
                Auth::logout();
                return redirect()->route('Auth.login');
            }
        }
    
}


?>