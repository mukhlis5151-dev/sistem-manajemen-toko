<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();

        return view('customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.show', compact('customer'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable|email|unique:customers,email',
            'address' => 'nullable',
        ]);

        Customer::create($validated);

        return redirect('/customers');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'email' => 'nullable|email|unique:customers,email,' . $id,
            'address' => 'nullable',
        ]);

        $customer->update($validated);

        return redirect('/customers');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->sales()->exists()) {
            return redirect('/customers')
                ->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat penjualan.');
        }

        $customer->delete();

        return redirect('/customers')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
