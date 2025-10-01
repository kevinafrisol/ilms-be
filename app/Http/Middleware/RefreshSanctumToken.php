<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;

class RefreshSanctumToken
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
        $token = $request->user()->currentAccessToken();
        $token->last_used_at = Carbon::now()->format('Y-m-d H:i:s');
        $token->created_at = Carbon::now()->format('Y-m-d H:i:s');
        $token->save();
        return $next($request);
    }
}
