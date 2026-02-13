<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('table_number')->get();
        
        return response()->json([
            'tables' => $tables,
            'stats' => [
                'available' => $tables->where('status', 'available')->count(),
                'occupied' => $tables->where('status', 'occupied')->count(),
                'reserved' => $tables->where('status', 'reserved')->count(),
                'inactive' => $tables->where('status', 'inactive')->count(),
            ]
        ]);
    }

    public function show(Table $table)
    {
        return response()->json($table);
    }

    public function updateStatus(Request $request, Table $table)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,reserved,inactive'
        ]);

        $table->update(['status' => $request->status]);

        return response()->json($table);
    }
}
