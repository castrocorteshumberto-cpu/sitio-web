<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SecurityController extends Controller
{
    /**
     * Muestra el estado del segundo factor y las acciones disponibles.
     */
    public function index(Request $request): View
    {
        // Si Fortify pide confirmar la contraseña, al volver debe regresar aquí.
        $request->session()->put('url.intended', route('seguridad.index'));

        $confirmedAt = (int) $request->session()->get('auth.password_confirmed_at', 0);
        $timeout = (int) config('auth.password_timeout', 10800);

        return view('seguridad', [
            'user' => $request->user(),
            'passwordConfirmed' => $confirmedAt > 0 && $confirmedAt >= now()->subSeconds($timeout)->timestamp,
        ]);
    }
}
