<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtenir la langue depuis la session ou utiliser la langue par défaut
        $locale = Session::get('locale', config('app.locale'));

        // Définir la langue de l'application
        App::setLocale($locale);

        // Définir la direction (rtl pour l'arabe, ltr sinon)
        $direction = ($locale === 'ar') ? 'rtl' : 'ltr';

        // Partager la direction avec les vues
        View::share('direction', $direction);

        return $next($request);
    }
}