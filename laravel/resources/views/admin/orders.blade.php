@extends('layouts.admin')

@section('title', 'Orders')
@section('page-title', 'Orders')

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
        min-height: 400px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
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
    
    .order-id {
        font-weight: 600;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-completed {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-failed {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .status-paid {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-pending-payment {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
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
        .table-section {
            overflow-x: auto;
        }
        
        .data-table {
            min-width: 700px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>Orders</h2>
    <p>Manage all registered and transferred domains.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $orderStats['total'] }}</h3>
            <p>Total Order</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $orderStats['paid'] }}</h3>
            <p>Paid</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $orderStats['pending'] }}</h3>
            <p>Pending</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
            <i class="fa-solid fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $orderStats['cancelled'] }}</h3>
            <p>Cancelled</p>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="table-section">
    <div class="section-header">
        <h3 class="section-title">All Orders</h3>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="order-row" data-order-id="{{ $order['id'] }}" style="cursor: pointer;">
                <td class="order-id">{{ $order['order_number'] }}</td>
                <td>{{ $order['customer'] }}</td>
                <td>{{ $order['total'] }}</td>
                <td style="color: #9ca3af;">{{ $order['date'] }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $order['status'])) }}">
                        {{ $order['status'] }}
                    </span>
                </td>
                <td>
                    <button class="actions-btn">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Order Details Modal -->
<div id="orderModal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3><i class="fa-solid fa-shopping-cart"></i> Order Details</h3>
            <button class="modal-close" onclick="closeOrderModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div id="orderDetails" style="padding: 20px 0;"></div>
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
        max-height: 80vh;
        overflow-y: auto;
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

    .order-detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #2a2a2a;
    }

    .order-detail-label {
        color: #9ca3af;
        font-weight: 600;
    }

    .order-detail-value {
        color: #ffffff;
    }

    .order-items {
        margin-top: 24px;
    }

    .order-items h4 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #ffffff;
    }

    .order-item {
        background: #0a0a0a;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .order-item-name {
        font-weight: 600;
        color: #ffffff;
    }

    .order-item-price {
        color: #10b981;
        font-weight: 700;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">

<script>
    // Order row click to show details
    document.querySelectorAll('.order-row').forEach(row => {
        row.addEventListener('click', function() {
            const orderId = this.dataset.orderId;
            showOrderDetails(orderId);
        });
    });

    // Show order details modal
    function showOrderDetails(orderId) {
        fetch(`{{ url('/admin/orders') }}/${orderId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.order;
                    
                    let itemsHtml = '';
                    if (order.items && order.items.length > 0) {
                        itemsHtml = '<div class="order-items"><h4>Items Purchased</h4>';
                        order.items.forEach(item => {
                            itemsHtml += `
                                <div class="order-item">
                                    <div class="order-item-name">${item.name}</div>
                                </div>
                            `;
                        });
                        itemsHtml += '</div>';
                    }

                    const detailsHtml = `
                        <div class="order-detail-row">
                            <span class="order-detail-label">Order ID:</span>
                            <span class="order-detail-value">${order.order_number}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Customer:</span>
                            <span class="order-detail-value">${order.customer}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Email:</span>
                            <span class="order-detail-value">${order.email}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Checkout Date:</span>
                            <span class="order-detail-value">${order.checkout_date}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Payment Method:</span>
                            <span class="order-detail-value">${order.payment_method || 'N/A'}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Status:</span>
                            <span class="order-detail-value">
                                <span class="status-badge status-${order.status.toLowerCase()}">${order.status}</span>
                            </span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Domain Cost:</span>
                            <span class="order-detail-value">$${parseFloat(order.domain_cost).toFixed(2)}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">ICANN Fees:</span>
                            <span class="order-detail-value">$${parseFloat(order.icann_fees).toFixed(2)}</span>
                        </div>
                        <div class="order-detail-row">
                            <span class="order-detail-label">Domain Total:</span>
                            <span class="order-detail-value">$${parseFloat(order.domain_total).toFixed(2)}</span>
                        </div>
                        ${order.hosting_cost > 0 ? `
                        <div class="order-detail-row">
                            <span class="order-detail-label">Hosting Cost:</span>
                            <span class="order-detail-value">$${parseFloat(order.hosting_cost).toFixed(2)}</span>
                        </div>
                        ` : ''}
                        <div class="order-detail-row">
                            <span class="order-detail-label">Subtotal:</span>
                            <span class="order-detail-value">$${parseFloat(order.subtotal).toFixed(2)}</span>
                        </div>
                        ${order.discount > 0 ? `
                        <div class="order-detail-row">
                            <span class="order-detail-label">Discount:</span>
                            <span class="order-detail-value" style="color: #ef4444;">-$${parseFloat(order.discount).toFixed(2)}</span>
                        </div>
                        ` : ''}
                        <div class="order-detail-row">
                            <span class="order-detail-label">Total:</span>
                            <span class="order-detail-value" style="font-size: 18px; font-weight: 700; color: #10b981;">$${parseFloat(order.total).toFixed(2)}</span>
                        </div>
                        ${itemsHtml}
                    `;

                    document.getElementById('orderDetails').innerHTML = detailsHtml;
                    document.getElementById('orderModal').classList.add('active');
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
                    message: 'Failed to load order details',
                    position: 'topRight'
                });
            });
    }

    // Close order modal
    function closeOrderModal() {
        document.getElementById('orderModal').classList.remove('active');
    }

    // Close modal on outside click
    document.getElementById('orderModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeOrderModal();
        }
    });
</script>
@endsection
