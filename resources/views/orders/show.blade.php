@extends('layouts.app')

@section('title', 'Detail Purchase Order')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
        <span>/</span>
        <span>Detail</span>
    </div>
    <h2><i class="fas fa-file-alt me-2" style="color: var(--accent-blue);"></i>Detail Purchase Order</h2>
</div>

<div class="card-custom mb-4">
    <div class="card-header-custom">
        <h5><i class="fas fa-info-circle me-2"></i>{{ $order->doc_no }}</h5>
        <span class="badge-custom" style="background: rgba(251, 191, 36, 0.15); color: var(--accent-green);">
            Rp {{ number_format($order->doc_total, 0, ',', '.') }}
        </span>
    </div>
    <div class="card-body-custom">
        <div class="row">
            <div class="col-md-6">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary); width: 130px;">Doc ID</td>
                        <td style="padding: 8px 0;"><strong>{{ $order->doc_id }}</strong></td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary);">Doc Type</td>
                        <td style="padding: 8px 0;">{{ $order->doc_type }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary);">Doc No</td>
                        <td style="padding: 8px 0;"><strong>{{ $order->doc_no }}</strong></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary); width: 130px;">Doc Date</td>
                        <td style="padding: 8px 0;">{{ $order->doc_date->format('Y-m-d') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary);">Customer</td>
                        <td style="padding: 8px 0;">{{ $order->customer->cust_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: var(--text-secondary);">Doc Total</td>
                        <td style="padding: 8px 0; color: var(--accent-green); font-weight: 700; font-size: 1.1rem;">Rp {{ number_format($order->doc_total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Detail Items -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5><i class="fas fa-list me-2"></i>Detail Items</h5>
        <a href="{{ route('orders.details.create', $order->doc_id) }}" class="btn-primary-custom" style="font-size: 0.8rem; padding: 6px 14px;">
            <i class="fas fa-plus"></i> Tambah Item
        </a>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Trans ID</th>
                        <th>Trans IDx</th>
                        <th>Trans Price</th>
                        <th>Trans Qty</th>
                        <th>Trans Remark</th>
                        <th>Trans Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->details as $detail)
                    <tr>
                        <td>{{ $detail->trans_id }}</td>
                        <td>{{ $detail->trans_idx }}</td>
                        <td>Rp {{ number_format($detail->trans_price, 0, ',', '.') }}</td>
                        <td>{{ $detail->trans_qty }}</td>
                        <td>{{ $detail->trans_remark }}</td>
                        <td style="color: var(--accent-green); font-weight: 600;">Rp {{ number_format($detail->trans_total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: var(--text-secondary);">Belum ada detail items</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('orders.index') }}" class="btn-primary-custom">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <a href="{{ route('orders.details.index', $order->doc_id) }}" class="btn-success-custom" style="text-decoration: none;">
        <i class="fas fa-cog"></i> Kelola Detail Items
    </a>
</div>
@endsection
