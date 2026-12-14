<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\DeliveryMethod;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Support\Currency;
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
            'lowStockCount' => 0,
            'pendingReviews' => 0,
            'totalUsers' => 0,
            'paymentBreakdown' => collect(),
            'deliveryBreakdown' => collect(),
            'revenueTrend' => collect(),
            'statusBreakdown' => collect(),
            'canViewAudit' => $user->can('audit.view'),
            'recentActivity' => collect(),
            'exchangeRate' => Currency::rate(),
        ];

        if ($data['canViewOrders']) {
            $data['ordersToday'] = Order::whereDate('created_at', today())->count();
            $data['pendingOrders'] = Order::where('status', 'pending')->count();
            $data['recentOrders'] = Order::with('paymentMethod', 'deliveryMethod')->latest()->take(6)->get();
            $data['revenue7d'] = (float) Order::where('status', '!=', 'cancelled')
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->sum('total');

            $since = now()->subDays(7);
            $data['paymentBreakdown'] = PaymentMethod::withCount(['orders' => function ($q) use ($since) {
                    $q->where('created_at', '>=', $since);
                }])
                ->having('orders_count', '>', 0)
                ->orderByDesc('orders_count')
                ->get();

            $data['deliveryBreakdown'] = DeliveryMethod::withCount(['orders' => function ($q) use ($since) {
                    $q->where('created_at', '>=', $since);
                }])
                ->having('orders_count', '>', 0)
                ->orderByDesc('orders_count')
                ->get();

            // 14-day revenue/orders trend for the dashboard chart
            $trendSince = now()->subDays(13)->startOfDay();
            $rows = Order::where('status', '!=', 'cancelled')
                ->where('created_at', '>=', $trendSince)
                ->selectRaw('DATE(created_at) as d, SUM(total) as total, COUNT(*) as orders_count')
                ->groupBy('d')
                ->orderBy('d')
                ->get()
                ->keyBy('d');

            $data['revenueTrend'] = collect(range(0, 13))->map(function ($i) use ($rows) {
                $date = now()->subDays(13 - $i)->format('Y-m-d');
                $row = $rows->get($date);

                return [
                    'date' => now()->subDays(13 - $i)->format('M j'),
                    'total' => (float) ($row->total ?? 0),
                    'orders_count' => (int) ($row->orders_count ?? 0),
                ];
            });

            // Order status distribution (all-time) for the donut chart
            $data['statusBreakdown'] = Order::select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->orderByDesc('count')
                ->get();
        }

        if ($data['canViewProducts']) {
            $data['totalProducts'] = Product::count();
            $data['lowStockCount'] = Product::where('stock', '<=', 5)->count();
            $data['lowStock'] = Product::where('stock', '<=', 5)->orderBy('stock')->take(6)->get();
        }

        if ($data['canViewReviews']) {
            $data['pendingReviews'] = Review::where('is_approved', 0)->count();
        }

        if ($data['canViewUsers']) {
            $data['totalUsers'] = User::count();
        }

        if ($data['canViewAudit']) {
            $data['recentActivity'] = AuditLog::with('user')->latest()->take(8)->get();
        }

        return view('admin.dashboard', $data);
    }
}
