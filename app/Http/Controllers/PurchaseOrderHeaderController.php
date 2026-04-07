<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrderHeader;
use App\Models\MasterCustomer;
use Illuminate\Http\Request;

class PurchaseOrderHeaderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrderHeader::with('customer')->orderBy('doc_id', 'asc')->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = MasterCustomer::all();
        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doc_id' => 'required|integer|unique:purchase_order_headers,doc_id',
            'doc_type' => 'required|integer',
            'doc_date' => 'required|date',
            'cust_id' => 'required|exists:master_customers,cust_id',
            'items' => 'nullable|array',
            'items.*.trans_idx' => 'required|integer',
            'items.*.trans_price' => 'required|numeric|min:0',
            'items.*.trans_qty' => 'required|integer|min:1',
            'items.*.trans_remark' => 'nullable|string|max:255',
        ]);

        \DB::transaction(function () use ($request) {
            $docNo = PurchaseOrderHeader::generateDocNo($request->doc_date);

            $order = PurchaseOrderHeader::create([
                'doc_id' => $request->doc_id,
                'doc_type' => $request->doc_type,
                'doc_no' => $docNo,
                'doc_date' => $request->doc_date,
                'doc_total' => 0,
                'cust_id' => $request->cust_id,
            ]);

            $docTotal = 0;
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    $transTotal = $item['trans_price'] * $item['trans_qty'];
                    $order->details()->create([
                        'trans_idx' => $item['trans_idx'],
                        'trans_price' => $item['trans_price'],
                        'trans_qty' => $item['trans_qty'],
                        'trans_remark' => $item['trans_remark'] ?? null,
                        'trans_total' => $transTotal,
                    ]);
                    $docTotal += $transTotal;
                }
                $order->update(['doc_total' => $docTotal]);
            }
        });

        return redirect()->route('orders.index')
            ->with('success', 'Purchase Order berhasil dibuat beserta detail items.');
    }

    public function show(PurchaseOrderHeader $order)
    {
        $order->load('customer', 'details');
        return view('orders.show', compact('order'));
    }

    public function edit(PurchaseOrderHeader $order)
    {
        $customers = MasterCustomer::all();
        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, PurchaseOrderHeader $order)
    {
        $request->validate([
            'doc_type' => 'required|integer',
            'doc_no' => 'required|string|max:50',
            'doc_date' => 'required|date',
            'cust_id' => 'required|exists:master_customers,cust_id',
        ]);

        $order->update($request->only(['doc_type', 'doc_no', 'doc_date', 'cust_id']));

        return redirect()->route('orders.index')
            ->with('success', 'Purchase Order berhasil diupdate.');
    }

    public function destroy(PurchaseOrderHeader $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Purchase Order berhasil dihapus.');
    }
}
