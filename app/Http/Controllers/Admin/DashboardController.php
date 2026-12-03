<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Manuscript;
use App\Models\Order;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = (float) Order::where('payment_status', 'paid')->sum('total');
        $ordersCount = Order::count();
        $pendingOrders = Order::whereIn('status', ['pending', 'confirmed'])->count();
        $manuscriptQueueCount = Manuscript::whereIn('status', ['received', 'under_review'])->count();

        $lowStockFormats = BookFormat::with('book')
            ->where('format', '!=', 'ebook')
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->orderBy('stock')
            ->take(8)
            ->get();

        $topBooks = Book::orderByDesc('sales_count')->take(6)->get();
        $recentOrders = Order::latest()->take(7)->get();
        $recentManuscripts = Manuscript::latest('submitted_at')->take(6)->get();

        // 7-day sales chart data
        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $chartLabels[] = $day->format('M d');
            $chartValues[] = (float) Order::whereDate('created_at', $day)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
        }

        return view('admin.dashboard', compact(
            'totalSales',
            'ordersCount',
            'pendingOrders',
            'manuscriptQueueCount',
            'lowStockFormats',
            'topBooks',
            'recentOrders',
            'recentManuscripts',
            'chartLabels',
            'chartValues'
        ));
    }
}
