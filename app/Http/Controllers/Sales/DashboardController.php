<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Auth;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Sale::whereDate('sale_date', today())->sum('total_amount');

        $monthSales = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');

        $lowStockProducts = Product::where('quantity', '<', 10)->get();

        $bestSelling = DB::table('sales_items')
            ->select('product_id', DB::raw('SUM(quantity) as sales_count'))
            ->groupBy('product_id')
            ->orderByDesc('sales_count')
            ->take(10)
            ->get();

        $bestSellingProducts = Product::whereIn('id', $bestSelling->pluck('product_id'))
            ->get()
            ->map(function ($product) use ($bestSelling) {
                $product->sales_count = $bestSelling->firstWhere('product_id', $product->id)->sales_count ?? 0;
                return $product;
            });

        return view('sales.dashboard.index', compact(
            'todaySales',
            'monthSales',
            'lowStockProducts',
            'bestSellingProducts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
