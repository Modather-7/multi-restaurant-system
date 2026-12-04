<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $admin = $request->user('admin');
        abort_unless($admin->super_admin || $admin->restaurant_id, 403);

        $orders = Order::query()
            ->when(! $admin->super_admin, fn ($query) => $query->where('restaurant_id', $admin->restaurant_id))
            ->latest('id')
            ->paginate();

        return view('dashboard.orders.index', compact('orders'));
    }
}
