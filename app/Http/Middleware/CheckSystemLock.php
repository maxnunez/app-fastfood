<?php

namespace App\Http\Middleware;

use App\Models\Negocio;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSystemLock
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $negocio = Negocio::first();
            if ($negocio && $negocio->sistema_bloqueado) {
                $user = Auth::user();
                if (!$user || !$user->is_master) {
                    Auth::logout();
                    return redirect()->route('bloqueado');
                }
            }
        } catch (\Exception $e) {
            // DB not ready, proceed normally
        }

        return $next($request);
    }
}
