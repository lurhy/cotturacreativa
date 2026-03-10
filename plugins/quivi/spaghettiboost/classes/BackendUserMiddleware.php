<?php namespace Quivi\Spaghettiboost\Classes;

use Closure;
use Input;
use Response;

use BackendAuth;
use Redirect;

class BackendUserMiddleware {
    
    public function handle($request, Closure $next)
    {

        $user = BackendAuth::getUser();

        if (!$user || !$user->is_superuser) {
            $status='KO';
            $content="Not Allowed";
        
            $res=['status' => $status, 'content' => $content];
            return Redirect::to('/qpanel')->with('message', 'Contenuto Riservato');
        }
    
        return $next($request);
    }
}