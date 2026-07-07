<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
     public function index()
    {
        $today = Carbon::today();

        return view('admin.dashboard', [
            // 'totalOrders'   => Order::count(),
            // 'todayOrders'   => Order::whereDate('created_at', $today)->count(),
            // 'totalRevenue'  => Order::where('payment_status', 'paid')->sum('total'),
            // 'todayRevenue'  => Order::where('payment_status', 'paid')
            //                         ->whereDate('created_at', $today)
            //                         ->sum('total'),
            // 'pendingOrders' => Order::where('status', 'pending')->count(),
            // 'latestOrders'  => Order::latest()->take(5)->get(),
        ]);
    }
}
