<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\ActivityLog;
use App\Models\BundleItem;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();

        // Basic metrics
        $totalProducts = Product::count();
        $totalStock = Product::sum('stok');
        $totalAssetValue = Product::selectRaw('SUM(stok * harga_beli) as total')->value('total') ?? 0;
        $lowStockCount = Product::whereColumn('stok', '<=', 'stok_minimum')->count();

        // Monthly metrics
        $monthlyStockIn = StockIn::where('tanggal', '>=', $startOfMonth)->sum('qty');
        $stockOutData = StockOut::where('tanggal', '>=', $startOfMonth)->get();
        $monthlyStockOut = $stockOutData->sum('qty');
        $monthlyRevenue = $stockOutData->sum('total_harga');

        // Monthly cost calculation
        $monthlyCost = 0;
        foreach ($stockOutData as $item) {
            if ($item->product_id) {
                $product = Product::find($item->product_id);
                $monthlyCost += ($item->qty) * ($product->harga_beli ?? 0);
            } elseif ($item->bundle_id) {
                $bundleItems = BundleItem::where('bundle_id', $item->bundle_id)
                    ->join('products', 'bundle_items.product_id', '=', 'products.id')
                    ->get();
                $bundleCost = $bundleItems->sum(fn($bi) => $bi->qty * ($bi->harga_beli ?? 0));
                $monthlyCost += $item->qty * $bundleCost;
            }
        }
        $monthlyProfit = $monthlyRevenue - $monthlyCost;

        // Average sales
        $averageSales = $this->getAverageSales($now);

        // Stock flow (6 months)
        $stockFlow = $this->getStockFlow($now);

        // Top products
        $topProducts = $this->getTopProducts();

        // Low stock products
        $lowStockProducts = Product::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(10)
            ->get();

        // Recent activity
        $recentActivity = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalProducts', 'totalStock', 'totalAssetValue', 'lowStockCount',
            'monthlyStockIn', 'monthlyStockOut', 'monthlyRevenue', 'monthlyProfit',
            'averageSales', 'stockFlow', 'topProducts',
            'lowStockProducts', 'recentActivity'
        ));
    }

    private function getAverageSales(Carbon $now): array
    {
        $calc = function ($days) use ($now) {
            $from = $now->copy()->subDays($days);
            $rows = StockOut::where('tanggal', '>=', $from)->get();
            $product = $rows->whereNotNull('product_id')->sum('qty');
            $bundle = $rows->whereNotNull('bundle_id')->sum('qty');
            return ['product' => $product, 'bundle' => $bundle];
        };

        $daily = $calc(1);
        $weekly = $calc(7);
        $monthly = $calc(30);

        return [
            'daily' => $daily,
            'weekly' => [
                'product' => round($weekly['product'] / 7),
                'bundle' => round($weekly['bundle'] / 7),
            ],
            'monthly' => [
                'product' => round($monthly['product'] / 30),
                'bundle' => round($monthly['bundle'] / 30),
            ],
        ];
    }

    private function getStockFlow(Carbon $now): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = $now->copy()->subMonths($i)->startOfMonth();
            $end = $date->copy()->endOfMonth();

            $masuk = StockIn::whereBetween('tanggal', [$date, $end])->sum('qty');
            $keluar = StockOut::whereBetween('tanggal', [$date, $end])->sum('qty');

            $months[] = [
                'month' => $date->translatedFormat('M'),
                'masuk' => (int) $masuk,
                'keluar' => (int) $keluar,
            ];
        }
        return $months;
    }

    private function getTopProducts(): array
    {
        $rows = StockOut::selectRaw('product_id, bundle_id, SUM(qty) as total_qty')
            ->groupBy('product_id', 'bundle_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $products = [];
        $bundles = [];

        foreach ($rows as $row) {
            if ($row->product_id) {
                $p = Product::find($row->product_id);
                if ($p) $products[] = ['name' => $p->nama_produk, 'sold' => (int) $row->total_qty];
            } elseif ($row->bundle_id) {
                $b = \App\Models\Bundle::find($row->bundle_id);
                if ($b) $bundles[] = ['name' => $b->name, 'sold' => (int) $row->total_qty];
            }
        }

        usort($products, fn($a, $b) => $b['sold'] - $a['sold']);
        usort($bundles, fn($a, $b) => $b['sold'] - $a['sold']);

        return [
            'products' => array_slice($products, 0, 5),
            'bundles' => array_slice($bundles, 0, 5),
        ];
    }
}
