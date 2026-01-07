<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportApiController extends Controller
{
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
        $data = [];

        foreach ($transactions as $t) {
            if (!$t->item) continue;

            $total = $t->quantity * $t->item->price;

            if ($t->type === 'OUT') {
                $income += $total;
            } else {
                $expense += $total;
            }

            $data[] = [
                'date'     => $t->created_at->format('Y-m-d'),
                'item'     => $t->item->name,
                'type'     => $t->type,
                'quantity' => $t->quantity,
                'total'    => $total
            ];
        }

        return response()->json([
            'period' => [
                'start' => $start->toDateString(),
                'end'   => $end->toDateString()
            ],
            'summary' => [
                'income'  => $income,
                'expense' => $expense,
                'profit'  => $income - $expense
            ],
            'transactions' => $data
        ]);
    }
}
