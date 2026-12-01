<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->latest()->get();

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $categories = Category::all();

        return view('purchases.create', compact(
            'suppliers',
            'products',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',

            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:existing,new',

            'items.*.product_id' =>
                'nullable|required_if:items.*.type,existing|exists:products,id',

            'items.*.category_id' =>
                'nullable|required_if:items.*.type,new|exists:categories,id',

            'items.*.name' =>
                'nullable|required_if:items.*.type,new|string|max:255',

            'items.*.price' =>
                'nullable|required_if:items.*.type,new|numeric|min:0',

            'items.*.description' => 'nullable|string',

            'items.*.quantity' => 'required|integer|min:1',
            'items.*.purchase_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {

            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => 0,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {

                if ($item['type'] === 'new') {
                    $product = Product::create([
                        'category_id' => $item['category_id'],
                        'name' => $item['name'],
                        'price' => $item['price'],
                        'stock' => 0,
                        'description' => $item['description'] ?? null,
                    ]);
                } else {
                    $product = Product::findOrFail($item['product_id']);
                }

                $subtotal = $item['quantity'] * $item['purchase_price'];

                $purchase->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $item['purchase_price'],
                    'subtotal' => $subtotal,
                ]);

                $product->increment('stock', $item['quantity']);

                $total += $subtotal;
            }

            $purchase->update([
                'total_amount' => $total,
            ]);
        });

        return redirect('/purchases');
    }
}