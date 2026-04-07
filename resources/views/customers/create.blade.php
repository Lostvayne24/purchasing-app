@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('customers.index') }}"><i class="fas fa-users"></i> Customer</a>
        <span>/</span>
        <span>Tambah Baru</span>
    </div>
    <h2><i class="fas fa-user-plus me-2" style="color: var(--accent-green);"></i>Tambah Customer Baru</h2>
    <p>Masukkan data customer baru</p>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i>Form Customer</h5>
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

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label-custom">cust_name <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_name" class="form-control form-control-custom" value="{{ old('cust_name') }}" placeholder="Contoh: PT. Mekar Jaya" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_address <span style="color: var(--accent-red);">*</span></label>
                <textarea name="cust_address" class="form-control form-control-custom" rows="3" placeholder="Contoh: Jl. Sudirman No. 10" required>{{ old('cust_address') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_city <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_city" class="form-control form-control-custom" value="{{ old('cust_city') }}" placeholder="Contoh: Jakarta Selatan" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_npwp</label>
                <input type="text" name="cust_npwp" class="form-control form-control-custom" value="{{ old('cust_npwp') }}" placeholder="Contoh: 12.345.678.0-345.000">
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_phone <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_phone" class="form-control form-control-custom" value="{{ old('cust_phone') }}" placeholder="Contoh: 02154367890" required>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-primary-custom">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('customers.index') }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
