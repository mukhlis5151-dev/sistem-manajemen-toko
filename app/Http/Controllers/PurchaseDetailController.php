<?php

namespace App\Http\Controllers;

use App\Models\Purchase;

class PurchaseDetailController extends Controller
{
    public function index($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'details.product'
        ])->findOrFail($id);

        return view('purchase_details.index', compact('purchase'));
    }
}