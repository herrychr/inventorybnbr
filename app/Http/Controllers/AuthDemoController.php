<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AuthDemoController extends Controller
{
    /**
     * Fase 1 only: login is a UI simulation. Real auth is implemented in Fase 2.
     */
    public function login(): View
    {
        return view('auth.login');
    }
}
