<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $inventoryValue = Product::sum(DB::raw('price * stock'));
        $lowStockCount = Product::whereColumn('stock', '<=', 'minimum_stock')->count();
        $totalIn = StockMovement::where('type', 'IN')->sum('quantity');
        $totalOut = StockMovement::where('type', 'OUT')->sum('quantity');

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::with('product')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'inventoryValue',
            'lowStockCount',
            'totalIn',
            'totalOut',
            'lowStockProducts',
            'recentMovements'
        ));
    }
}
