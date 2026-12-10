<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = array_key_exists((string) $status, config('yeyos.order_statuses')) ? $status : null;
        $q = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->withCount('items')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.mb_strtolower($q).'%';

                $query->where(function ($where) use ($like, $q) {
                    $where->whereRaw('LOWER(customer_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(code) LIKE ?', [$like])
                        ->orWhere('phone', 'like', '%'.$q.'%');
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'q'));
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('yeyos.order_statuses')))],
            'payment_status' => ['required', Rule::in(array_keys(config('yeyos.payment_statuses')))],
        ]);

        if ($data['payment_status'] === 'pagado') {
            $data['paid_at'] = $order->paid_at ?? now();
        } else {
            $data['paid_at'] = null;
        }

        $order->update($data);

        return back()->with('status', 'Pedido actualizado.');
    }

    /** Exporta los pedidos a Excel (Laravel Excel). */
    public function export(Request $request)
    {
        $status = $request->query('status');
        $status = array_key_exists((string) $status, config('yeyos.order_statuses')) ? $status : null;

        return Excel::download(new OrdersExport($status), 'pedidos-'.now()->format('Ymd-Hi').'.xlsx');
    }
}
