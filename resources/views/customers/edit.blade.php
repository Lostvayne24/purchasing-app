@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('customers.index') }}"><i class="fas fa-users"></i> Customer</a>
        <span>/</span>
        <span>Edit</span>
    </div>
    <h2><i class="fas fa-user-edit me-2" style="color: var(--accent-yellow);"></i>Edit Customer</h2>
    <p>Ubah data customer: {{ $customer->cust_name }}</p>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-edit me-2"></i>Form Edit Customer</h5>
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

        <form action="{{ route('customers.update', $customer->cust_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label-custom">cust_name <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_name" class="form-control form-control-custom" value="{{ old('cust_name', $customer->cust_name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_address <span style="color: var(--accent-red);">*</span></label>
                <textarea name="cust_address" class="form-control form-control-custom" rows="3" required>{{ old('cust_address', $customer->cust_address) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_city <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_city" class="form-control form-control-custom" value="{{ old('cust_city', $customer->cust_city) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_npwp</label>
                <input type="text" name="cust_npwp" class="form-control form-control-custom" value="{{ old('cust_npwp', $customer->cust_npwp) }}" placeholder="Contoh: 12.345.678.0-345.000">
            </div>
            <div class="mb-3">
                <label class="form-label-custom">cust_phone <span style="color: var(--accent-red);">*</span></label>
                <input type="text" name="cust_phone" class="form-control form-control-custom" value="{{ old('cust_phone', $customer->cust_phone) }}" required>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn-primary-custom">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('customers.index') }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
