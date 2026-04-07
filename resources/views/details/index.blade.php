@extends('layouts.app')

@section('title', 'CRUD Detail Order')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <div class="breadcrumb-custom">
            <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
            <span>/</span>
            <a href="{{ route('orders.show', $order->doc_id) }}">{{ $order->doc_no }}</a>
            <span>/</span>
            <span>Detail Items</span>
        </div>
        <h2><i class="fas fa-list me-2" style="color: var(--accent-green);"></i>CRUD Detail Order</h2>
        <p>Kelola detail items untuk PO: <strong>{{ $order->doc_no }}</strong></p>
    </div>
    <a href="{{ route('orders.details.create', $order->doc_id) }}" class="btn-primary-custom">
        <i class="fas fa-plus"></i> Tambah Item
    </a>
</div>

<div class="card-custom mb-4" style="border-left: 4px solid var(--primary);">
    <div class="card-body-custom" style="padding: 16px 24px;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span style="color: var(--text-secondary); font-size: 0.8rem;">PO Number</span>
                <div style="font-weight: 700; font-size: 1rem;">{{ $order->doc_no }}</div>
            </div>
            <div>
                <span style="color: var(--text-secondary); font-size: 0.8rem;">Customer</span>
                <div style="font-weight: 600;">{{ $order->customer->cust_name ?? '-' }}</div>
            </div>
            <div>
                <span style="color: var(--text-secondary); font-size: 0.8rem;">Tanggal</span>
                <div>{{ $order->doc_date->format('Y-m-d') }}</div>
            </div>
            <div>
                <span style="color: var(--text-secondary); font-size: 0.8rem;">Total</span>
                <div style="color: var(--primary); font-weight: 700; font-size: 1.1rem;">Rp {{ number_format($order->doc_total, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card-custom">
    <div class="card-header-custom">
        <h5><i class="fas fa-table me-2"></i>Detail Items</h5>
        <span class="badge-custom" style="background: rgba(245, 158, 11, 0.2); color: var(--primary);">
            {{ $details->count() }} items
        </span>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Trans ID</th>
                        <th>Doc ID</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Remark</th>
                        <th>Total</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($details as $detail)
                    <tr>
                        <td><span class="badge-custom" style="background: rgba(245, 158, 11, 0.15); color: var(--primary);">{{ $detail->trans_id }}</span></td>
                        <td>{{ $detail->doc_id }}</td>
                        <td>{{ $detail->trans_idx }}</td>
                        <td>Rp {{ number_format($detail->trans_price, 0, ',', '.') }}</td>
                        <td><strong>{{ $detail->trans_qty }}</strong></td>
                        <td>{{ $detail->trans_remark }}</td>
                        <td style="color: var(--primary); font-weight: 600;">Rp {{ number_format($detail->trans_total, 0, ',', '.') }}</td>
                        <td>
                            <div class="action-btns" style="justify-content: center;">
                                <a href="{{ route('orders.details.edit', [$order->doc_id, $detail->trans_id]) }}" class="btn-warning-custom" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('orders.details.destroy', [$order->doc_id, $detail->trans_id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-custom" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                            Belum ada detail items
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('orders.index') }}" class="btn-primary-custom">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar PO
    </a>
</div>
@endsection
