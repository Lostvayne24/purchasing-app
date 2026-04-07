@extends('layouts.app')

@section('title', 'Purchase Orders')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <div class="breadcrumb-custom">
            <i class="fas fa-home"></i>
            <span>/</span>
            <span>Purchase Orders</span>
        </div>
        <h2><i class="fas fa-file-invoice me-2" style="color: var(--primary);"></i>Purchase Orders</h2>
        <p>Kelola semua purchase order</p>
    </div>
    <a href="{{ route('orders.create') }}" class="btn-primary-custom">
        <i class="fas fa-plus"></i> Buat PO Baru
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: var(--primary);">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $orders->count() }}</div>
                    <div class="stat-label">Total PO</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: var(--accent-green);">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <div class="stat-value">Rp {{ number_format($orders->sum('doc_total'), 0, ',', '.') }}</div>
                    <div class="stat-label">Total Nilai</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-custom">
    <div class="card-header-custom">
        <h5><i class="fas fa-table me-2"></i>Daftar Purchase Order</h5>
        <span class="badge-custom" style="background: rgba(245, 158, 11, 0.2); color: var(--primary);">
            {{ $orders->count() }} data
        </span>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Doc ID</th>
                        <th>Type</th>
                        <th>Doc No</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Customer</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><span class="badge-custom" style="background: rgba(245, 158, 11, 0.15); color: var(--primary);">{{ $order->doc_id }}</span></td>
                        <td>{{ $order->doc_type }}</td>
                        <td><strong>{{ $order->doc_no }}</strong></td>
                        <td>{{ $order->doc_date->format('Y-m-d') }}</td>
                        <td style="color: var(--primary); font-weight: 600;">Rp {{ number_format($order->doc_total, 0, ',', '.') }}</td>
                        <td>{{ $order->customer->cust_name ?? '-' }}</td>
                        <td>
                            <div class="action-btns" style="justify-content: center;">
                                <a href="{{ route('orders.show', $order->doc_id) }}" class="btn-info-custom" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('orders.details.index', $order->doc_id) }}" class="btn-success-custom" title="Detail Items">
                                    <i class="fas fa-list"></i>
                                </a>
                                <a href="{{ route('orders.edit', $order->doc_id) }}" class="btn-warning-custom" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('orders.destroy', $order->doc_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus PO ini?')">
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
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                            Belum ada purchase order
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
