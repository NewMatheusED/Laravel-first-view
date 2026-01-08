<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Client;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalVendas = Sale::where('status', 'completed')->count();
        $totalReceita = Sale::where('status', 'completed')->sum('total_price');
        $totalClientes = Client::count();
        $totalProdutos = Product::count();

        $vendasPorMetodo = Sale::where('status', 'completed')->select('payment_method', DB::raw('count(*) as total'), DB::raw('sum(total_price) as valor'))->groupBy('payment_method')->get();

        $estoqueBaixo = Product::where('stock', '<', 5)->orderBy('stock', 'asc')->take(5)->get();

        return response()->json([
            'kpis' => [
                'sales_count' => $totalVendas,
                'revenue' => $totalReceita,
                'clients' => $totalClientes,
                'products' => $totalProdutos,
            ],
            'charts' => [
                'by_method' => $vendasPorMetodo,
            ],
            'alerts' => [
                'low_stock' => $estoqueBaixo,
            ]
        ]);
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
