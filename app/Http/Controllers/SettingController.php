<?php

namespace App\Http\Controllers;

use App\Models\UserSetting;
use App\Models\Product;
use App\Models\Bundle;
use App\Models\Supplier;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $settings = UserSetting::firstOrCreate(
            ['user_id' => $user->id],
            ['low_stock_alerts' => true, 'auto_backup' => true]
        );

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        UserSetting::updateOrCreate(
            ['user_id' => $user->id],
            [
                'low_stock_alerts' => $request->boolean('low_stock_alerts'),
                'auto_backup' => $request->boolean('auto_backup'),
            ]
        );

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function backup()
    {
        $backup = [
            'version' => '2.0',
            'timestamp' => now()->toISOString(),
            'data' => [
                'products' => Product::all(),
                'bundles' => Bundle::with('items')->get(),
                'suppliers' => Supplier::all(),
                'stock_in' => StockIn::all(),
                'stock_out' => StockOut::all(),
                'activity_logs' => ActivityLog::all(),
            ],
        ];

        $filename = 'stokpro_backup_' . now()->format('Y-m-d') . '.json';

        return response()->json($backup)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
