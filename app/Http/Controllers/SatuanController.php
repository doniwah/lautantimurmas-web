<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        return response()->json(Satuan::orderBy('nama_satuan')->get());
    }

    public function store(Request $request)
    {
        $request->validate(['nama_satuan' => 'required|string|max:255']);
        Satuan::create($request->only('nama_satuan'));
        return response()->json(['success' => true]);
    }
}
