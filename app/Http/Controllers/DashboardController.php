<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Super Admin only access is enforced by middleware
        // All dashboard data is accessible to Super Admin

        // Total items
        $totalItems = Item::count();

        // Items by status
        $itemsByStatus = Item::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Low stock items (< 10 units)
        $lowStockCount = Item::where('stock_quantity', '<', 10)->count();

        // Expiring items (within 30 days)
        $expiringItems = Item::where('expiration_date', '<=', now()->addDays(30))
            ->where('expiration_date', '>', now())
            ->orderBy('expiration_date')
            ->limit(10)
            ->get();

        // Stock trends (last 12 months)
        $stockTrends = $this->getStockTrends();

        // Category distribution
        $categoryDistribution = Category::withCount('items')
            ->orderBy('items_count', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'totalItems',
            'itemsByStatus',
            'lowStockCount',
            'expiringItems',
            'stockTrends',
            'categoryDistribution'
        ));
    }

    /**
     * Get stock trends for the last 12 months.
     */
    private function getStockTrends(): array
    {
        $trends = [];
        $months = 12;

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startOfMonth = $date->copy()->startOfMonth();
            $endOfMonth = $date->copy()->endOfMonth();

            $trends[] = [
                'month' => $date->format('M Y'),
                'total_stock' => Item::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->sum('stock_quantity'),
                'items_count' => Item::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->count(),
            ];
        }

        return $trends;
    }
}
