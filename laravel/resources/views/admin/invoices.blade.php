@extends('layouts.admin')

@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')
<style>
    .page-header {
        margin-bottom: 32px;
    }
    
    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .stat-info p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .table-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
    }
    
    .search-box {
        position: relative;
        width: 300px;
    }
    
    .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    
    .search-box input {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 10px 16px 10px 40px;
        color: #ffffff;
        width: 100%;
        font-size: 14px;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead {
        background: #0a0a0a;
    }
    
    .data-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .data-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .data-table tbody tr:hover {
        background: #222222;
    }
    
    .data-table td {
        padding: 16px;
        color: #ffffff;
        font-size: 14px;
    }
    
    .invoice-id {
        font-weight: 600;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        border: 1px solid;
    }
    
    .status-paid {
        background: transparent;
        color: #10b981;
        border-color: #10b981;
    }
    
    .status-unpaid {
        background: transparent;
        color: #9ca3af;
        border-color: #9ca3af;
    }
    
    .status-pending {
        background: transparent;
        color: #fbbf24;
        border-color: #fbbf24;
    }
    
    .actions-btn {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 18px;
        padding: 8px;
        transition: color 0.2s;
    }
    
    .actions-btn:hover {
        color: #ffffff;
    }
    
    @media (max-width: 768px) {
        .search-box {
            width: 100%;
        }
        
        .table-section {
            overflow-x: auto;
        }
        
        .data-table {
            min-width: 900px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>Invoices</h2>
    <p>Manage all registered and transferred domains.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-file-invoice"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $invoiceStats['total'] }}</h3>
            <p>Total Invoice</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($invoiceStats['paid'], 2) }}$</h3>
            <p>Paid</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
            <i class="fa-solid fa-exclamation-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $invoiceStats['unpaid'] }}</h3>
            <p>Unpaid</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $invoiceStats['overdue'] }}</h3>
            <p>overdue</p>
        </div>
    </div>
</div>

<!-- Invoices Table -->
<div class="table-section">
    <div class="section-header">
        <h3 class="section-title">All</h3>
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search by customer ..." id="searchInput">
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Issue</th>
                <th>Due</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="invoicesTableBody">
            @foreach($invoices as $invoice)
            <tr class="invoice-row" data-invoice-id="{{ $invoice['id'] }}" style="cursor: pointer;">
                <td class="invoice-id">{{ $invoice['invoice_number'] }}</td>
                <td>{{ $invoice['customer'] }}</td>
                <td>${{ number_format($invoice['amount'], 2) }}</td>
                <td style="color: #9ca3af;">{{ $invoice['issue_date'] }}</td>
                <td style="color: #9ca3af;">{{ $invoice['due_date'] }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower($invoice['status']) }}">
                        {{ $invoice['status'] }}
                    </span>
                </td>
                <td onclick="event.stopPropagation();">
                    <button class="actions-btn" onclick="downloadInvoice({{ $invoice['id'] }})" title="Download PDF" style="color: #10b981;">
                        <i class="fa-solid fa-download"></i>
                    </button>
                    <button class="actions-btn" onclick="resendInvoice({{ $invoice['id'] }})" title="Resend Invoice" style="color: #3b82f6;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Invoice Details Modal -->
<div id="invoiceModal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3><i class="fa-solid fa-file-invoice"></i> Invoice Details</h3>
            <button class="modal-close" onclick="closeInvoiceModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div id="invoiceDetails" style="padding: 20px 0;"></div>
    </div>
</div>

<style>
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        width: 90%;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #2a2a2a;
    }

    .modal-header h3 {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff;
    }

    .modal-close {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 24px;
        padding: 0;
    }

    .modal-close:hover {
        color: #ffffff;
    }

    .invoice-detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #2a2a2a;
    }

    .invoice-detail-label {
        color: #9ca3af;
        font-weight: 600;
    }

    .invoice-detail-value {
        color: #ffffff;
    }

    .invoice-items {
        margin-top: 24px;
    }

    .invoice-items h4 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #ffffff;
    }

    .invoice-item {
        background: #0a0a0a;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .invoice-item-name {
        font-weight: 600;
        color: #ffffff;
    }

    .invoice-item-price {
        color: #10b981;
        font-weight: 700;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#invoicesTableBody tr');
        
        rows.forEach(row => {
            const customer = row.cells[1].textContent.toLowerCase();
            if (customer.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Invoice row click to show details
    document.querySelectorAll('.invoice-row').forEach(row => {
        row.addEventListener('click', function() {
            const invoiceId = this.dataset.invoiceId;
            showInvoiceDetails(invoiceId);
        });
    });

    // Show invoice details modal
    function showInvoiceDetails(invoiceId) {
        const invoices = @json($invoices);
        const invoice = invoices.find(inv => inv.id == invoiceId);
        
        if (!invoice) return;

        let itemsHtml = '';
        if (invoice.items && invoice.items.length > 0) {
            itemsHtml = '<div class="invoice-items"><h4>Items</h4>';
            invoice.items.forEach(item => {
                itemsHtml += `
                    <div class="invoice-item">
                        <div class="invoice-item-name">${item.name}</div>
                    </div>
                `;
            });
            itemsHtml += '</div>';
        }

        const detailsHtml = `
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Invoice Number:</span>
                <span class="invoice-detail-value">${invoice.invoice_number}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Customer:</span>
                <span class="invoice-detail-value">${invoice.customer}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Issue Date:</span>
                <span class="invoice-detail-value">${invoice.issue_date}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Due Date:</span>
                <span class="invoice-detail-value">${invoice.due_date}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Status:</span>
                <span class="invoice-detail-value">
                    <span class="status-badge status-${invoice.status.toLowerCase()}">${invoice.status}</span>
                </span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Domain Cost:</span>
                <span class="invoice-detail-value">$${parseFloat(invoice.domain_cost).toFixed(2)}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">ICANN Fees:</span>
                <span class="invoice-detail-value">$${parseFloat(invoice.icann_fees).toFixed(2)}</span>
            </div>
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Domain Total:</span>
                <span class="invoice-detail-value">$${parseFloat(invoice.domain_total).toFixed(2)}</span>
            </div>
            ${invoice.hosting_cost > 0 ? `
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Hosting Cost:</span>
                <span class="invoice-detail-value">$${parseFloat(invoice.hosting_cost).toFixed(2)}</span>
            </div>
            ` : ''}
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Subtotal:</span>
                <span class="invoice-detail-value">$${parseFloat(invoice.subtotal).toFixed(2)}</span>
            </div>
            ${invoice.discount > 0 ? `
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Discount:</span>
                <span class="invoice-detail-value" style="color: #ef4444;">-$${parseFloat(invoice.discount).toFixed(2)}</span>
            </div>
            ` : ''}
            <div class="invoice-detail-row">
                <span class="invoice-detail-label">Total Amount:</span>
                <span class="invoice-detail-value" style="font-size: 18px; font-weight: 700; color: #10b981;">$${parseFloat(invoice.amount).toFixed(2)}</span>
            </div>
            ${itemsHtml}
        `;

        document.getElementById('invoiceDetails').innerHTML = detailsHtml;
        document.getElementById('invoiceModal').classList.add('active');
    }

    // Close invoice modal
    function closeInvoiceModal() {
        document.getElementById('invoiceModal').classList.remove('active');
    }

    // Close modal on outside click
    document.getElementById('invoiceModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeInvoiceModal();
        }
    });

    // Download invoice
    function downloadInvoice(invoiceId) {
        // Trigger download by navigating to the download URL
        window.location.href = `{{ url('/admin/invoices') }}/${invoiceId}/download`;
    }

    // Resend invoice
    function resendInvoice(invoiceId) {
        fetch(`{{ url('/admin/invoices') }}/${invoiceId}/resend`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                iziToast.success({
                    title: 'Success',
                    message: data.message,
                    position: 'topRight'
                });
            } else {
                iziToast.error({
                    title: 'Error',
                    message: data.message,
                    position: 'topRight'
                });
            }
        })
        .catch(error => {
            iziToast.error({
                title: 'Error',
                message: 'Failed to resend invoice',
                position: 'topRight'
            });
        });
    }
</script>
@endsection
