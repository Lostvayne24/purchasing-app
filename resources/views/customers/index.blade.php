@extends('layouts.app')

@section('title', 'Master Customer')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <div class="breadcrumb-custom">
            <i class="fas fa-home"></i>
            <span>/</span>
            <span>Master Customer</span>
        </div>
        <h2><i class="fas fa-users me-2" style="color: var(--primary);"></i>Master Customer</h2>
        <p>Kelola data customer perusahaan</p>
    </div>
    <a href="{{ route('customers.create') }}" class="btn-primary-custom">
        <i class="fas fa-plus"></i> Tambah Customer
    </a>
</div>

<div class="card-custom">
    <div class="card-header-custom">
        <h5><i class="fas fa-table me-2"></i>Daftar Customer</h5>
        <span class="badge-custom" style="background: rgba(245, 158, 11, 0.2); color: var(--primary);">
            {{ $customers->count() }} data
        </span>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>NPWP</th>
                        <th>Phone</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td><span class="badge-custom" style="background: rgba(245, 158, 11, 0.15); color: var(--primary);">{{ $customer->cust_id }}</span></td>
                        <td><strong>{{ $customer->cust_name }}</strong></td>
                        <td>{{ $customer->cust_address }}</td>
                        <td>{{ $customer->cust_city }}</td>
                        <td>{{ $customer->cust_npwp ?? '-' }}</td>
                        <td><i class="fas fa-phone me-1" style="color: var(--primary); font-size: 0.75rem;"></i>{{ $customer->cust_phone }}</td>
                        <td>
                            <div class="action-btns" style="justify-content: center;">
                                <a href="{{ route('customers.show', $customer->cust_id) }}" class="btn-info-custom">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer->cust_id) }}" class="btn-warning-custom">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('customers.destroy', $customer->cust_id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus customer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-custom">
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
                            Belum ada data customer
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
