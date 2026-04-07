<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderHeader;
use Illuminate\Http\Request;

class PurchaseOrderDetailController extends Controller
{
    public function index(PurchaseOrderHeader $order)
    {
        $details = $order->details()->get();
        return view('details.index', compact('order', 'details'));
    }

    public function create(PurchaseOrderHeader $order)
    {
        return view('details.create', compact('order'));
    }

    public function store(Request $request, PurchaseOrderHeader $order)
    {
        $request->validate([
            'trans_idx' => 'required|integer',
            'trans_price' => 'required|numeric|min:0',
            'trans_qty' => 'required|integer|min:1',
            'trans_remark' => 'nullable|string|max:255',
        ]);

        $order->details()->create([
            'trans_idx' => $request->trans_idx,
            'trans_price' => $request->trans_price,
            'trans_qty' => $request->trans_qty,
            'trans_remark' => $request->trans_remark,
            'trans_total' => $request->trans_price * $request->trans_qty,
        ]);

        return redirect()->route('orders.details.index', $order->doc_id)
            ->with('success', 'Detail item berhasil ditambahkan.');
    }

    public function edit(PurchaseOrderHeader $order, PurchaseOrderDetail $detail)
    {
        return view('details.edit', compact('order', 'detail'));
    }

    public function update(Request $request, PurchaseOrderHeader $order, PurchaseOrderDetail $detail)
    {
        $request->validate([
            'trans_idx' => 'required|integer',
            'trans_price' => 'required|numeric|min:0',
            'trans_qty' => 'required|integer|min:1',
            'trans_remark' => 'nullable|string|max:255',
        ]);

        $detail->update([
            'trans_idx' => $request->trans_idx,
            'trans_price' => $request->trans_price,
            'trans_qty' => $request->trans_qty,
            'trans_remark' => $request->trans_remark,
            'trans_total' => $request->trans_price * $request->trans_qty,
        ]);

        return redirect()->route('orders.details.index', $order->doc_id)
            ->with('success', 'Detail item berhasil diupdate.');
    }

    public function destroy(PurchaseOrderHeader $order, PurchaseOrderDetail $detail)
    {
        $detail->delete();

        return redirect()->route('orders.details.index', $order->doc_id)
            ->with('success', 'Detail item berhasil dihapus.');
    }
}
