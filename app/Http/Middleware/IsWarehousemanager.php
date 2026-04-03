<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsWarehousemanager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->session()->get('userType'), array('superadmin','manager','executive','warehouse_manager'))) {

            echo '<div style="font-size: 18px; color: #a72323; background: #ffc1c1; padding: 15px; text-align: center;">Access denied</div>';
            return exit();
        }

        return $next($request);
    }
}
