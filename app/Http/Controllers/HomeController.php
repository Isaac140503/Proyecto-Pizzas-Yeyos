<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class HomeController extends Controller
{
    /** Destino despues de iniciar sesion: el panel para administradores, "Mis pedidos" para clientes. */
    public function index(): RedirectResponse
    {
        return auth()->user()->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('orders.mine');
    }
}
