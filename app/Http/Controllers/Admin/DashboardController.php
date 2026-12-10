<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $startOfDay = now()->startOfDay();

        $stats = [
            'nuevos' => Order::where('status', 'nuevo')->count(),
            'en_curso' => Order::whereIn('status', ['nuevo', 'preparando', 'en_camino', 'listo'])->count(),
            'pedidos_hoy' => Order::where('created_at', '>=', $startOfDay)->count(),
            // Ventas: pedidos no cancelados que no son pago en linea pendiente
            // (efectivo y tarjeta con terminal cuentan; la tarjeta en linea cuenta cuando ya esta pagada)
            'ventas_hoy' => (float) Order::where('created_at', '>=', $startOfDay)
                ->where('status', '!=', 'cancelado')
                ->where(function ($query) {
                    $query->where('payment_method', '!=', 'tarjeta')->orWhere('payment_status', 'pagado');
                })
                ->sum('total'),
            'por_cobrar' => Order::where('payment_method', 'tarjeta')
                ->where('payment_status', '!=', 'pagado')
                ->where('status', '!=', 'cancelado')
                ->count(),
            'productos' => Product::count(),
        ];

        $latest = Order::latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}
