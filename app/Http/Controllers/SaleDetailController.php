<?php

namespace App\Http\Controllers;

use App\Models\Sale;

class SaleDetailController extends Controller
{
    public function index($id)
    {
        $sale = Sale::with([
            'customer',
            'details.product'
        ])->findOrFail($id);

        return view('sale_details.index', compact('sale'));
    }
}