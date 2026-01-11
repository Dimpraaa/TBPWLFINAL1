<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_price');
        $totalUsers = User::where('role', 'customer')->count();

        $recentOrders = Order::with(['user', 'items'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue', 'totalUsers', 'recentOrders'));
    }

    public function orders()
    {
        // Ambil semua pesanan, urutkan dari yang terbaru
        $orders = Order::with(['user', 'items.product'])->latest()->get();
        
        // Kirim variabel $orders ke view
        return view('admin.orders.index', compact('orders'));
    }
    
    public function updateOrder(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}