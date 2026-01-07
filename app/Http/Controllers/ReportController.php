<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /* ===================== VIEW REPORT ===================== */
    public function index(Request $request)
    {
        $start = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $end = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $transactions = StockMovement::with('item')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $income = 0;
        $expense = 0;

        foreach ($transactions as $t) {
            if (!$t->item) continue;

            $total = $t->quantity * $t->item->price;

            if ($t->type === 'OUT') {
                $income += $total;
            } else {
                $expense += $total;
            }
        }

        return view('reports.index', compact(
            'transactions',
            'income',
            'expense',
            'start',
            'end'
        ));
    }

    /* ===================== EXPORT PDF ===================== */
    public function pdf(Request $request)
    {
        $start = Carbon::parse($request->start_date)->startOfDay();
        $end   = Carbon::parse($request->end_date)->endOfDay();

        $transactions = StockMovement::with('item')
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $income = 0;
        $expense = 0;

        foreach ($transactions as $t) {
            if (!$t->item) continue;

            $total = $t->quantity * $t->item->price;

            $t->total = $total;

            if ($t->type === 'OUT') {
                $income += $total;
            } else {
                $expense += $total;
            }
        }

        activity()
            ->causedBy(auth()->user())
            ->log('Mencetak laporan keuangan');

        return Pdf::loadView('reports.pdf', compact(
            'transactions',
            'income',
            'expense',
            'start',
            'end'
        ))->setPaper('A4', 'portrait')->download('laporan-keuangan.pdf');
    }
}
