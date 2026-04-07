@extends('layouts.app')

@section('title', 'Tambah Detail Item')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
        <span>/</span>
        <a href="{{ route('orders.details.index', $order->doc_id) }}">{{ $order->doc_no }}</a>
        <span>/</span>
        <span>Tambah Item</span>
    </div>
    <h2><i class="fas fa-plus-circle me-2" style="color: var(--accent-green);"></i>Tambah Detail Item</h2>
    <p>Tambah item baru untuk PO: <strong>{{ $order->doc_no }}</strong></p>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i>Form Detail Item</h5>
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

        <form action="{{ route('orders.details.store', $order->doc_id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label-custom">Doc ID</label>
                <input type="text" class="form-control form-control-custom" value="{{ $order->doc_id }}" disabled style="opacity: 0.6;">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Trans IDx <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_idx" class="form-control form-control-custom" value="{{ old('trans_idx') }}" placeholder="Contoh: 1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Harga Satuan <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_price" class="form-control form-control-custom" value="{{ old('trans_price') }}" placeholder="Contoh: 6400003" step="0.01" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Quantity <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="trans_qty" class="form-control form-control-custom" value="{{ old('trans_qty', 1) }}" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label-custom">Keterangan</label>
                    <input type="text" name="trans_remark" class="form-control form-control-custom" value="{{ old('trans_remark') }}" placeholder="Contoh: Laptop Lenovo Core i3">
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-primary-custom">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('orders.details.index', $order->doc_id) }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
