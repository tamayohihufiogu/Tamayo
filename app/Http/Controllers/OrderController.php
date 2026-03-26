<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'security:auth']);
    }

    public function index()
    {
        $orders = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(\App\Models\Order $order)
    {
        if ($order->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'No autorizado para ver esta orden.');
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}
