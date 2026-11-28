<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request, $user)
    {
       $routes = ['admin' => 'dashboard', 'funcionario' => 'funcionario.dashboard'];

       if ((int) $user->estado !== 1 || !isset($routes[$user->role])) {
           auth()->logout();
           return redirect()->route('login')->withErrors(['email' => 'Usuario inactivo o sin perfil válido.']);
       }
       // Respetar el destino del QR tras autenticar al funcionario.
       // Limitarlo a la propia ruta de asistencia para evitar redirecciones externas.
       if ($user->role === 'funcionario') {
           $destino = $request->session()->get('url.intended');
           $prefijo = url('/funcionario/asistencia/');
           if (is_string($destino) && preg_match('~^'.preg_quote($prefijo, '~').'[0-9]+/[0-9a-fA-F-]{36}/?$~', $destino)) {
               $request->session()->forget('url.intended');
               return redirect()->to($destino);
           }
       }
       return to_route($routes[$user->role]);
    }
}
