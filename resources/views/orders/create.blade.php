@extends('layouts.app')

@section('title', 'Buat Purchase Order')

@section('content')
<div class="page-header">
    <div class="breadcrumb-custom">
        <a href="{{ route('orders.index') }}"><i class="fas fa-file-invoice"></i> Purchase Orders</a>
        <span>/</span>
        <span>Buat Baru</span>
    </div>
    <h2><i class="fas fa-plus-circle me-2" style="color: var(--accent-green);"></i>CREATE / INPUT ORDER</h2>
    <p>Masukkan data purchase order baru beserta detail transaksi</p>
</div>

@if($errors->any())
    <div class="alert alert-custom" style="background: rgba(239, 68, 68, 0.15); color: var(--accent-red); border-left: 4px solid var(--accent-red); margin-bottom: 20px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <div class="card-custom mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-file-invoice me-2"></i>Header Purchase Order</h5>
        </div>
        <div class="card-body-custom">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Doc ID <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="doc_id" class="form-control form-control-custom" value="{{ old('doc_id') }}" placeholder="Contoh: 1205" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Doc Type <span style="color: var(--accent-red);">*</span></label>
                    <input type="number" name="doc_type" class="form-control form-control-custom" value="{{ old('doc_type', 10) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Doc No <span class="badge-custom" style="background: rgba(251, 191, 36, 0.15); color: var(--accent-green); font-size: 0.7rem;">Auto</span></label>
                    <input type="text" class="form-control form-control-custom" value="Auto-generated dari tanggal" disabled style="opacity: 0.6; font-style: italic;">
                    <small style="color: var(--text-secondary); font-size: 0.7rem;">Format: {id}/PO/MAI/{bulan}/{tahun}</small>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Doc Date <span style="color: var(--accent-red);">*</span></label>
                    <input type="date" name="doc_date" class="form-control form-control-custom" value="{{ old('doc_date') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Customer <span style="color: var(--accent-red);">*</span></label>
                    <select name="cust_id" class="form-control form-control-custom form-select-custom" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                                {{ $customer->cust_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label-custom">Doc Total <span class="badge-custom" style="background: rgba(16, 185, 129, 0.15); color: var(--accent-green); font-size: 0.7rem;">Auto</span></label>
                    <input type="text" id="grand_total_display" class="form-control form-control-custom" value="Rp 0" disabled style="opacity: 0.8; color: var(--accent-green); font-weight: 700;">
                </div>
            </div>
        </div>
    </div>

    <div class="card-custom mb-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-list me-2"></i>Detail Transaksi</h5>
            <button type="button" class="btn-primary-custom" onclick="addRow()" style="font-size: 0.8rem; padding: 6px 14px;">
                <i class="fas fa-plus"></i> Tambah Item
            </button>
        </div>
        <div class="card-body-custom p-0">
            <div class="table-responsive">
                <table class="table-custom" id="items-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Trans IDx</th>
                            <th>Trans Remark (Keterangan)</th>
                            <th>Trans Price (Harga)</th>
                            <th style="width: 80px;">Trans Qty</th>
                            <th>Trans Total</th>
                            <th style="width: 60px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                    <tbody id="items-body">
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align: right; padding: 12px 16px; font-weight: 700; color: var(--text-primary);">
                                Grand Total:
                            </td>
                            <td style="padding: 12px 16px; color: var(--accent-green); font-weight: 700; font-size: 1rem;" id="grand_total">
                                Rp 0
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div id="no-items-msg" style="text-align: center; padding: 30px; color: var(--text-secondary);">
                <i class="fas fa-box-open" style="font-size: 1.5rem; margin-bottom: 8px; display: block;"></i>
                Belum ada item. Klik <strong>"Tambah Item"</strong> untuk menambahkan.
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn-primary-custom" style="padding: 10px 28px; font-size: 0.95rem;">
            <i class="fas fa-save"></i> Simpan Purchase Order
        </button>
        <a href="{{ route('orders.index') }}" class="btn-danger-custom" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 10px 28px; font-size: 0.95rem;">
            <i class="fas fa-times"></i> Batal
        </a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let rowIndex = 0;

    function addRow() {
        rowIndex++;
        const tbody = document.getElementById('items-body');
        const tr = document.createElement('tr');
        tr.id = 'row-' + rowIndex;
        tr.innerHTML = `
            <td style="padding: 10px 16px; text-align: center; color: var(--text-secondary);">${rowIndex}</td>
            <td style="padding: 8px;">
                <input type="number" name="items[${rowIndex}][trans_idx]" class="form-control form-control-custom" placeholder="CTN" style="padding: 6px 10px; font-size: 0.85rem;" required>
            </td>
            <td style="padding: 8px;">
                <input type="text" name="items[${rowIndex}][trans_remark]" class="form-control form-control-custom" placeholder="Contoh: Laptop Lenovo" style="padding: 6px 10px; font-size: 0.85rem;">
            </td>
            <td style="padding: 8px;">
                <input type="number" name="items[${rowIndex}][trans_price]" class="form-control form-control-custom trans-price" data-row="${rowIndex}" placeholder="Harga" step="0.01" style="padding: 6px 10px; font-size: 0.85rem;" required oninput="calcRow(${rowIndex})">
            </td>
            <td style="padding: 8px;">
                <input type="number" name="items[${rowIndex}][trans_qty]" class="form-control form-control-custom trans-qty" data-row="${rowIndex}" value="1" min="1" style="padding: 6px 10px; font-size: 0.85rem; width: 70px;" required oninput="calcRow(${rowIndex})">
            </td>
            <td style="padding: 10px 16px; color: var(--accent-green); font-weight: 600;" id="row-total-${rowIndex}">Rp 0</td>
            <td style="text-align: center; padding: 8px;">
                <button type="button" class="btn-danger-custom" onclick="removeRow(${rowIndex})" style="padding: 4px 10px;">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        document.getElementById('no-items-msg').style.display = 'none';
        renumberRows();
    }

    function removeRow(idx) {
        const row = document.getElementById('row-' + idx);
        if (row) row.remove();
        renumberRows();
        calcGrandTotal();
        const tbody = document.getElementById('items-body');
        if (tbody.children.length === 0) {
            document.getElementById('no-items-msg').style.display = 'block';
        }
    }

    function renumberRows() {
        const rows = document.getElementById('items-body').querySelectorAll('tr');
        rows.forEach((row, i) => {
            row.querySelector('td').textContent = i + 1;
        });
    }

    function calcRow(idx) {
        const priceInput = document.querySelector(`input[name="items[${idx}][trans_price]"]`);
        const qtyInput = document.querySelector(`input[name="items[${idx}][trans_qty]"]`);
        const totalCell = document.getElementById('row-total-' + idx);
        
        if (priceInput && qtyInput && totalCell) {
            const price = parseFloat(priceInput.value) || 0;
            const qty = parseInt(qtyInput.value) || 0;
            const total = price * qty;
            totalCell.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        calcGrandTotal();
    }

    function calcGrandTotal() {
        let grandTotal = 0;
        const rows = document.getElementById('items-body').querySelectorAll('tr');
        rows.forEach(row => {
            const priceInput = row.querySelector('.trans-price');
            const qtyInput = row.querySelector('.trans-qty');
            if (priceInput && qtyInput) {
                const price = parseFloat(priceInput.value) || 0;
                const qty = parseInt(qtyInput.value) || 0;
                grandTotal += price * qty;
            }
        });
        document.getElementById('grand_total').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        document.getElementById('grand_total_display').value = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    // Add one row by default
    addRow();
</script>
@endsection
