@extends('layouts.app')

@section('title', 'Edit Purchase Order')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
        <span>/</span>
        <span>UPDATE Order</span>
    </div>
    <h2><i class="fas fa-edit me-2" style="color: var(--accent-yellow);"></i>UPDATE Order</h2>
    <p>Edit purchase order: {{ $order->doc_no }}</p>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i>Form Update Purchase Order</h5>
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

        <form action="{{ route('orders.update', $order->doc_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label-custom">Doc ID</label>
                <input type="text" class="form-control form-control-custom" value="{{ $order->doc_id }}" disabled style="opacity: 0.6;">
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Doc Type <span style="color: var(--accent-red);">*</span></label>
                <input type="number" name="doc_type" class="form-control form-control-custom" value="{{ old('doc_type', $order->doc_type) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Doc No <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="doc_no" class="form-control form-control-custom" value="{{ old('doc_no', $order->doc_no) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Doc Date <span style="color: var(--accent-red);">*</span></label>
                    <input type="date" name="doc_date" class="form-control form-control-custom" value="{{ old('doc_date', $order->doc_date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Customer <span style="color: var(--accent-red);">*</span></label>
                    <select name="cust_id" class="form-control form-control-custom form-select-custom" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->cust_id }}" {{ old('cust_id', $order->cust_id) == $customer->cust_id ? 'selected' : '' }}>
                                {{ $customer->cust_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Doc Total</label>
                <input type="text" class="form-control form-control-custom" value="Rp {{ number_format($order->doc_total, 0, ',', '.') }}" disabled style="opacity: 0.6; color: var(--accent-green);">
                <small style="color: var(--text-secondary); font-size: 0.75rem;">Total dihitung otomatis dari detail items</small>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-primary-custom">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('orders.index') }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
