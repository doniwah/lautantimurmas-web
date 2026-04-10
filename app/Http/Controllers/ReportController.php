<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\BundleItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function stockIn(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateTimeString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateTimeString());

        $data = StockIn::with('product', 'supplier')
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json($data);
    }

    public function stockOut(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateTimeString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateTimeString());

        $data = StockOut::with('product', 'bundle')
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json($data);
    }

    public function stock(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateTimeString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateTimeString());

        $products = Product::orderBy('nama_produk')->get();
        $stockIns = StockIn::whereBetween('tanggal', [$start, $end])->get()->groupBy('product_id');
        $stockOuts = StockOut::whereBetween('tanggal', [$start, $end])->get()->groupBy('product_id');

        $data = $products->map(function ($p) use ($stockIns, $stockOuts) {
            $in = $stockIns->get($p->id, collect())->sum('qty');
            $out = $stockOuts->get($p->id, collect())->sum('qty');
            return [
                'id' => $p->id,
                'nama_produk' => $p->nama_produk,
                'stok' => $p->stok,
                'stok_minimum' => $p->stok_minimum,
                'harga_beli' => $p->harga_beli,
                'harga_jual' => $p->harga_jual,
                'period_in' => $in,
                'period_out' => $out,
                'period_movement' => $in - $out,
            ];
        });

        return response()->json($data);
    }

    public function asset(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateTimeString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateTimeString());
        $prevStart = $request->input('prevStart');
        $prevEnd = $request->input('prevEnd');

        $assetInCurrent = StockIn::whereBetween('tanggal', [$start, $end])->sum('total_harga');

        $soCurrent = StockOut::with('product')
            ->whereBetween('tanggal', [$start, $end])
            ->get();

        $assetOutCurrent = $this->calcCost($soCurrent);

        $assetInPrev = 0;
        $assetOutPrev = 0;
        if ($prevStart && $prevEnd) {
            $assetInPrev = StockIn::whereBetween('tanggal', [$prevStart, $prevEnd])->sum('total_harga');
            $soPrev = StockOut::with('product')->whereBetween('tanggal', [$prevStart, $prevEnd])->get();
            $assetOutPrev = $this->calcCost($soPrev);
        }

        $change = ($assetInCurrent - $assetOutCurrent) - ($assetInPrev - $assetOutPrev);
        $prevNet = $assetInPrev - $assetOutPrev;
        $changePercent = $prevNet != 0 ? ($change / abs($prevNet)) * 100 : 0;

        return response()->json([
            'current' => $assetInCurrent,
            'previous' => $assetInPrev,
            'change' => $change,
            'changePercent' => $changePercent,
        ]);
    }

    public function margin(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateTimeString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateTimeString());

        $rows = StockOut::with('product', 'bundle')
            ->whereBetween('tanggal', [$start, $end])
            ->orderBy('tanggal', 'desc')
            ->get();

        $marginMap = [];

        foreach ($rows as $item) {
            if ($item->product_id && $item->product) {
                if ($item->total_harga == 0) continue;

                $key = "p_{$item->product_id}";
                $hargaBeli = $item->product->harga_beli;
                $hargaJual = $item->harga_jual_per_unit ?? $item->product->harga_jual;

                if (isset($marginMap[$key])) {
                    $marginMap[$key]['qty_sold'] += $item->qty;
                    $marginMap[$key]['revenue'] += $item->total_harga;
                } else {
                    $marginMap[$key] = [
                        'name' => $item->product->nama_produk,
                        'harga_beli' => $hargaBeli,
                        'harga_jual' => $hargaJual,
                        'qty_sold' => $item->qty,
                        'revenue' => $item->total_harga,
                        'type' => 'product',
                    ];
                }
            } elseif ($item->bundle_id && $item->bundle) {
                $key = "b_{$item->bundle_id}";
                $bundleCost = BundleItem::where('bundle_id', $item->bundle_id)
                    ->join('products', 'bundle_items.product_id', '=', 'products.id')
                    ->selectRaw('SUM(bundle_items.qty * products.harga_beli) as cost')
                    ->value('cost') ?? 0;

                if (isset($marginMap[$key])) {
                    $marginMap[$key]['qty_sold'] += $item->qty;
                    $marginMap[$key]['revenue'] += $item->total_harga;
                } else {
                    $marginMap[$key] = [
                        'name' => '[BUNDLE] ' . $item->bundle->name,
                        'harga_beli' => $bundleCost,
                        'harga_jual' => $item->bundle->harga_jual,
                        'qty_sold' => $item->qty,
                        'revenue' => $item->total_harga,
                        'type' => 'bundle',
                    ];
                }
            }
        }

        $margins = collect($marginMap)->values()->map(function ($data, $index) {
            $margin = $data['harga_jual'] - $data['harga_beli'];
            $marginPercent = $data['harga_jual'] > 0 ? ($margin / $data['harga_jual']) * 100 : 0;
            $potentialProfit = $data['revenue'] - ($data['qty_sold'] * $data['harga_beli']);

            return [
                'id' => $index,
                'nama_produk' => $data['name'],
                'harga_beli' => $data['harga_beli'],
                'harga_jual' => $data['harga_jual'],
                'stok' => $data['qty_sold'],
                'margin' => $margin,
                'margin_percent' => round($marginPercent, 2),
                'potential_profit' => $potentialProfit,
            ];
        });

        return response()->json($margins);
    }

    private function calcCost($items): float
    {
        return $items->reduce(function ($sum, $r) {
            if ($r->product_id && $r->product) {
                $unit = $r->unit ?? 'pcs';
                $price = $r->product->harga_beli;
                if ($unit === 'dus' && $r->product->harga_beli_dus) $price = $r->product->harga_beli_dus;
                elseif ($unit === 'pack' && $r->product->harga_beli_pack) $price = $r->product->harga_beli_pack;
                return $sum + $r->qty * $price;
            }
            return $sum;
        }, 0);
    }
}
