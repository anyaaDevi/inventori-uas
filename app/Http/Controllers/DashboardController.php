<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== STATISTIK RINGKAS =====
        $totalItems = Item::count();

        $totalIn = StockMovement::where('type', 'IN')->sum('quantity');
        $totalOut = StockMovement::where('type', 'OUT')->sum('quantity');

        // ===== DATA CHART (PER BULAN) =====
        $transactionsPerMonth = StockMovement::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(quantity) as total')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->where('type', 'OUT')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard.index', compact(
            'totalItems',
            'totalIn',
            'totalOut',
            'transactionsPerMonth'
        ));
    }
}
