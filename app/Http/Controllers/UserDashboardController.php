<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;

class UserDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.user', [
            'totalItems' => Item::count(),
            'totalIn'    => StockMovement::where('type', 'IN')->sum('quantity'),
            'totalOut'   => StockMovement::where('type', 'OUT')->sum('quantity'),
        ]);
    }
}
