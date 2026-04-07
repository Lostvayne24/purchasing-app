<?php

namespace App\Http\Controllers;

use App\Models\MasterCustomer;
use Illuminate\Http\Request;

class MasterCustomerController extends Controller
{
    public function index()
    {
        $customers = MasterCustomer::orderBy('cust_id', 'asc')->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cust_name' => 'required|string|max:100',
            'cust_address' => 'required|string|max:255',
            'cust_city' => 'required|string|max:100',
            'cust_npwp' => 'nullable|string|max:30',
            'cust_phone' => 'required|string|max:20',
        ]);

        MasterCustomer::create($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    public function show(MasterCustomer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(MasterCustomer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, MasterCustomer $customer)
    {
        $request->validate([
            'cust_name' => 'required|string|max:100',
            'cust_address' => 'required|string|max:255',
            'cust_city' => 'required|string|max:100',
            'cust_npwp' => 'nullable|string|max:30',
            'cust_phone' => 'required|string|max:20',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil diupdate.');
    }

    public function destroy(MasterCustomer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
}
