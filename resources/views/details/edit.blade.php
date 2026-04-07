@extends('layouts.app')

@section('title', 'Edit Detail Item')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
        <span>/</span>
        <a href="{{ route('orders.details.index', $order->doc_id) }}">{{ $order->doc_no }}</a>
        <span>/</span>
        <span>Edit Item #{{ $detail->trans_id }}</span>
    </div>
    <h2><i class="fas fa-edit me-2" style="color: var(--accent-yellow);"></i>Edit Detail Item</h2>
    <p>Edit item untuk PO: <strong>{{ $order->doc_no }}</strong></p>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i>Form Edit Detail Item</h5>
    </div>
    <div class="card-body-custom">
        @if($errors->any())
            <div class="alert alert-custom" style="background: rgba(239, 68, 68, 0.15); color: var(--accent-red); border-left: 4px solid var(--accent-red); margin-bottom: 20px;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.details.update', [$order->doc_id, $detail->trans_id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Trans ID</label>
                    <input type="text" class="form-control form-control-custom" value="{{ $detail->trans_id }}" disabled style="opacity: 0.6;">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Doc ID</label>
                    <input type="text" class="form-control form-control-custom" value="{{ $order->doc_id }}" disabled style="opacity: 0.6;">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Trans IDx <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_idx" class="form-control form-control-custom" value="{{ old('trans_idx', $detail->trans_idx) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Harga Satuan <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_price" class="form-control form-control-custom" value="{{ old('trans_price', $detail->trans_price) }}" step="0.01" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Quantity <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_qty" class="form-control form-control-custom" value="{{ old('trans_qty', $detail->trans_qty) }}" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Keterangan</label>
                    <input type="text" name="trans_remark" class="form-control form-control-custom" value="{{ old('trans_remark', $detail->trans_remark) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Total Saat Ini</label>
                <input type="text" class="form-control form-control-custom" value="Rp {{ number_format($detail->trans_total, 0, ',', '.') }}" disabled style="opacity: 0.6; color: var(--accent-green);">
                <small style="color: var(--text-secondary); font-size: 0.75rem;">Total akan dihitung otomatis: Harga × Qty</small>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-primary-custom">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('orders.details.index', $order->doc_id) }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
