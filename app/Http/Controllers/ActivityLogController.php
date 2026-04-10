<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('start')) {
            $query->where('created_at', '>=', $request->start);
        }
        if ($request->filled('end')) {
            $query->where('created_at', '<=', $request->end);
        }

        $activities = $query->paginate(20);

        return view('history.index', compact('activities'));
    }
}
