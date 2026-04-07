@extends('layouts.app')

@section('title', 'Detail Customer')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('customers.index') }}"><i class="fas fa-users"></i> Customer</a>
        <span>/</span>
        <span>Detail</span>
    </div>
    <h2><i class="fas fa-user me-2" style="color: var(--accent-blue);"></i>Detail Customer</h2>
</div>

<div class="card-custom" style="max-width: 700px;">
    <div class="card-header-custom">
        <h5><i class="fas fa-info-circle me-2"></i>{{ $customer->cust_name }}</h5>
    </div>
    <div class="card-body-custom">
        <table class="table-custom" style="width: 100%;">
            <tr>
                <td style="width: 150px; padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_id</td>
                <td style="padding: 12px 16px;">{{ $customer->cust_id }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_name</td>
                <td style="padding: 12px 16px;"><strong>{{ $customer->cust_name }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_address</td>
                <td style="padding: 12px 16px;">{{ $customer->cust_address }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_city</td>
                <td style="padding: 12px 16px;">{{ $customer->cust_city }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_npwp</td>
                <td style="padding: 12px 16px;">{{ $customer->cust_npwp ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 12px 16px; color: var(--text-secondary); font-weight: 500;">cust_phone</td>
                <td style="padding: 12px 16px;"><i class="fas fa-phone me-1" style="color: var(--accent-green);"></i>{{ $customer->cust_phone }}</td>
            </tr>
        </table>
        <div class="mt-4">
            <a href="{{ route('customers.index') }}" class="btn-primary-custom">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('customers.edit', $customer->cust_id) }}" class="btn-warning-custom" style="text-decoration: none;">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection
