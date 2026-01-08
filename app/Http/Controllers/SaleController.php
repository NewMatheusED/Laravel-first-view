<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Sale::with(['client', 'items.product', 'installments'])->latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string|in:credit_card,pix',
            'installments' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $sale = Sale::create([
                'client_id' => $dados['client_id'],
                'total_price' => 0,
                'status' => 'pending',
                'payment_method' => $dados['payment_method'],
            ]);

            $totalPrice = 0;

            foreach ($dados['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Produto {$product->name} não tem estoque suficiente");
                }

                $product->decrement('stock', $item['quantity']);

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);

                $totalPrice += $product->price * $item['quantity'];

            }

            $sale->update([
                'total_price' => $totalPrice,
            ]);

            if ($dados['payment_method'] === 'credit_card') {
                $numInstallments = $dados['installments'];
                $baseAmount = floor(($totalPrice / $numInstallments) * 100) / 100;
                $sum = 0;

                $saleDate = Carbon::now();
                for ($i = 1; $i <= $numInstallments; $i++) {
                    if ($i === $numInstallments) {
                        $amount = round($totalPrice - $sum, 2);
                    } else {
                        $amount = $baseAmount;
                        $sum += $amount;
                    }
                    $installmentDate = $saleDate->copy()->addMonths($i)->format('Y-m-d');

                    $sale->installments()->create([
                        'number' => $i,
                        'amount' => $amount,
                        'due_date' => $installmentDate,
                    ]);
                }
            }

            if ($dados['payment_method'] === 'pix') {
                $sale->installments()->create([
                    'number' => 1,
                    'amount' => $totalPrice,
                    'due_date' => Carbon::now()->addDays(1)->format('Y-m-d'),
                ]);
            }

            $sale->update([
                'status' => 'completed',
            ]);

            DB::commit();

            return response()->json($sale->load('items', 'installments'), 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 400);
        }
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
