<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Basic statistics
        $totalOrders = Order::where('status', '!=', 'cancelled')->count();
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 1)->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('grand_total');

        // Monthly revenue calculation (fixed the logic)
        $startOfMonth = Carbon::now()->startOfMonth();
        $currentDate = Carbon::now();
        
        $RevenueThisMonth = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', '>=', $startOfMonth)
            ->whereDate('created_at', '<=', $currentDate)
            ->sum('grand_total');

        // Order status breakdown
        $pendingOrders = Order::where('status', 'pending')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        // Recent orders (last 10) - simplified without complex relationships
        $recentOrders = Order::latest('created_at')
            ->take(10)
            ->get();

        // Weekly revenue for the last 4 weeks
        $weeklyRevenue = [];
        for ($i = 3; $i >= 0; $i--) {
            $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
            $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
            
            $weekRevenue = Order::where('status', '!=', 'cancelled')
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->sum('grand_total');
                
            $weeklyRevenue[] = [
                'week' => $weekStart->format('M d'),
                'revenue' => $weekRevenue
            ];
        }

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalProducts', 
            'totalCustomers',
            'totalRevenue',
            'RevenueThisMonth',
            'pendingOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'recentOrders',
            'weeklyRevenue'
        ));
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('error', 'Buraya girme yetkisine sahip değilsiniz!');
    }
}
