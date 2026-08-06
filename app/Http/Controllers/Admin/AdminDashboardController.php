<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data = [
            'canViewOrders' => $user->can('orders.view'),
            'canViewProducts' => $user->can('products.view'),
            'canViewUsers' => $user->can('users.view'),
            'canViewReviews' => $user->can('reviews.view'),
            'canViewCoupons' => $user->can('coupons.view'),

            // ✅ defaults prevent "undefined variable" in blade
            'ordersToday' => 0,
            'pendingOrders' => 0,
            'revenue7d' => 0,
            'recentOrders' => collect(),
            'totalProducts' => 0,
            'lowStock' => collect(),
            'pendingReviews' => 0,
            'totalUsers' => 0,
        ];

        if ($data['canViewOrders']) {
            $data['ordersToday'] = \App\Models\Order::whereDate('created_at', today())->count();
            $data['pendingOrders'] = \App\Models\Order::where('status', 'pending')->count();
            $data['recentOrders'] = \App\Models\Order::latest()->take(6)->get();
            $data['revenue7d'] = (float)\App\Models\Order::where('status','!=','cancelled')
                ->whereDate('created_at','>=', now()->subDays(7))
                ->sum('total');
        }

        if ($data['canViewProducts']) {
            $data['totalProducts'] = \App\Models\Product::count();
            $data['lowStock'] = \App\Models\Product::where('stock','<=',5)->orderBy('stock')->take(6)->get();
        }

        if ($data['canViewReviews']) {
            $data['pendingReviews'] = \App\Models\Review::where('is_approved', 0)->count();
        }

        if ($data['canViewUsers']) {
            $data['totalUsers'] = \App\Models\User::count();
        }

        return view('admin.dashboard', $data);
    }
}