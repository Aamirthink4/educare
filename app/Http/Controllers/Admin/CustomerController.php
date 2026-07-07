<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Order::select(
            'customer_name',
            'customer_phone'
        )
            ->whereNotNull('customer_phone')
            ->groupBy('customer_phone', 'customer_name')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(total) as total_spent')
            ->latest()
            ->paginate(10);

        return view('admin.customers.index', compact('customers'));
    }

    public function show($phone)
    {
        $orders = Order::where('customer_phone', $phone)
            ->latest()
            ->paginate(10);

        $customer = $orders->first();

        return view('admin.customers.show', compact('orders', 'customer'));
    }
}
