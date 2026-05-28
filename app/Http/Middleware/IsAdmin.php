<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{

    public function handle(Request $request, Closure $next): Response
    {
	//verifier que l'utilisateur est connecte
	if(!auth()->check() || !auth()->user()->isAdimn()){
	
	//sinon
	return redirect()->route('dashboard')->with('error!!');
	
	}
	//si oui
        return $next($request);
    }
}
