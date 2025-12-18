@extends('layouts.user')

@section('title', 'Billing')
@section('page-title', 'Billing')

@section('content')
<style>
    /* Page Header */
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
    
    /* Balance Card */
    .balance-card {
        background: linear-gradient(135deg, #ffa41f 0%, #ff9500 100%);
        border-radius: 12px;
        padding: 32px;
        margin-bottom: 32px;
        color: #003155;
    }
    
    .balance-label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        opacity: 0.8;
    }
    
    .balance-amount {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 16px;
    }
    
    .add-funds-btn {
        background: #003155;
        color: #ffffff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .add-funds-btn:hover {
        background: #002244;
        transform: translateY(-1px);
    }
    
    /* Payment Methods */
    .payment-methods {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 32px;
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
    
    .add-method-btn {
        background: transparent;
        color: #ffa41f;
        border: 1px solid #ffa41f;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.2s;
    }
    
    .add-method-btn:hover {
        background: rgba(255, 164, 31, 0.1);
    }
    
    .payment-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }
    
    .payment-card {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 20px;
        position: relative;
    }
    
    .payment-card-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 16px;
    }
    
    .card-icon {
        width: 48px;
        height: 32px;
        background: #2a2a2a;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    
    .card-menu {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 16px;
        padding: 4px;
    }
    
    .card-menu:hover {
        color: #ffffff;
    }
    
    .card-number {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        letter-spacing: 2px;
    }
    
    .card-details {
        display: flex;
        justify-content: space-between;
        color: #9ca3af;
        font-size: 13px;
    }
    
    .card-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }
    
    .card-btn {
        flex: 1;
        background: transparent;
        border: 1px solid #2a2a2a;
        color: #9ca3af;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .card-btn:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    .card-btn.danger {
        color: #ef4444;
        border-color: #ef4444;
    }
    
    .card-btn.danger:hover {
        background: rgba(239, 68, 68, 0.1);
    }
    
    .default-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }
    
    @media (max-width: 768px) {
        .payment-cards {
            grid-template-columns: 1fr;
        }
        
        .balance-amount {
            font-size: 36px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>Billing</h2>
    <p>Manage your balance and payment methods</p>
</div>

<!-- Available Balance -->
<div class="balance-card">
    <div class="balance-label">Available Balance</div>
    <div class="balance-amount">${{ number_format($wallet->current_balance ?? 0, 2) }}</div>
    <button class="add-funds-btn" onclick="showTopUpModal()">
        <i class="fa-solid fa-plus"></i> Add Funds
    </button>
</div>

<!-- Payment Methods -->
<div class="payment-methods">
    <div class="section-header">
        <h3 class="section-title">Payment Methods</h3>
        <button class="add-method-btn">
            <i class="fa-solid fa-plus"></i> Add Payment Method
        </button>
    </div>
    
    <div class="payment-cards">
        <!-- Card 1 -->
        <div class="payment-card">
            <span class="default-badge">Default</span>
            <div class="payment-card-header">
                <div class="card-icon" style="color: #3b82f6;">
                    <i class="fa-brands fa-cc-visa"></i>
                </div>
            </div>
            <div class="card-number">•••• •••• •••• 1234</div>
            <div class="card-details">
                <span>Expires 05/27</span>
            </div>
            <div class="card-actions">
                <button class="card-btn">
                    <i class="fa-solid fa-edit"></i> Edit
                </button>
                <button class="card-btn danger">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="payment-card">
            <div class="payment-card-header">
                <div class="card-icon" style="color: #ef4444;">
                    <i class="fa-brands fa-cc-mastercard"></i>
                </div>
            </div>
            <div class="card-number">•••• •••• •••• 5678</div>
            <div class="card-details">
                <span>Expires 08/26</span>
            </div>
            <div class="card-actions">
                <button class="card-btn">
                    <i class="fa-solid fa-edit"></i> Edit
                </button>
                <button class="card-btn danger">
                    <i class="fa-solid fa-trash"></i> Remove
                </button>
            </div>
        </div>
        
        <!-- Add New Card -->
        <div class="payment-card" style="border: 2px dashed #2a2a2a; display: flex; align-items: center; justify-content: center; min-height: 180px; cursor: pointer;">
            <div style="text-align: center; color: #9ca3af;">
                <i class="fa-solid fa-plus" style="font-size: 32px; margin-bottom: 12px;"></i>
                <div style="font-weight: 600;">Add Payment Method</div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction History -->
<div class="payment-methods" style="margin-bottom: 32px;">
    <div class="section-header">
        <h3 class="section-title">Transaction History</h3>
    </div>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #2a2a2a;">
                    <th style="padding: 12px; text-align: left; color: #9ca3af; font-weight: 600; font-size: 13px;">DATE</th>
                    <th style="padding: 12px; text-align: left; color: #9ca3af; font-weight: 600; font-size: 13px;">DESCRIPTION</th>
                    <th style="padding: 12px; text-align: left; color: #9ca3af; font-weight: 600; font-size: 13px;">TYPE</th>
                    <th style="padding: 12px; text-align: right; color: #9ca3af; font-weight: 600; font-size: 13px;">AMOUNT</th>
                    <th style="padding: 12px; text-align: center; color: #9ca3af; font-weight: 600; font-size: 13px;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr style="border-bottom: 1px solid #2a2a2a;">
                    <td style="padding: 16px; font-size: 14px;">{{ $transaction->created_at->format('M d, Y') }}</td>
                    <td style="padding: 16px; font-size: 14px;">{{ $transaction->description ?? ucfirst(strtolower($transaction->transaction_type)) }}</td>
                    <td style="padding: 16px;">
                        <span style="background: rgba(255, 164, 31, 0.1); color: #ffa41f; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                            {{ $transaction->transaction_type }}
                        </span>
                    </td>
                    <td style="padding: 16px; text-align: right; font-size: 14px; font-weight: 600; color: {{ $transaction->transaction_type == 'PURCHASE' ? '#ef4444' : '#10b981' }};">
                        {{ $transaction->transaction_type == 'PURCHASE' ? '-' : '+' }}${{ number_format(abs($transaction->amount), 2) }}
                    </td>
                    <td style="padding: 16px; text-align: center;">
                        <span style="padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; 
                            background: {{ $transaction->status == 'COMPLETED' ? 'rgba(16, 185, 129, 0.1)' : ($transaction->status == 'PENDING' ? 'rgba(255, 164, 31, 0.1)' : 'rgba(239, 68, 68, 0.1)') }};
                            color: {{ $transaction->status == 'COMPLETED' ? '#10b981' : ($transaction->status == 'PENDING' ? '#ffa41f' : '#ef4444') }};">
                            {{ $transaction->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: #9ca3af;">
                        <i class="fa-solid fa-receipt" style="font-size: 32px; opacity: 0.5; margin-bottom: 12px; display: block;"></i>
                        No transactions yet
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Top-Up Modal -->
<div id="topUpModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 12px; padding: 32px; max-width: 500px; width: 90%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h3 style="font-size: 20px; font-weight: 700;">Add Funds to Wallet</h3>
            <button onclick="hideTopUpModal()" style="background: none; border: none; color: #9ca3af; font-size: 24px; cursor: pointer; padding: 0; width: 32px; height: 32px;">&times;</button>
        </div>
        
        <form id="topUpForm" action="{{ route('wallet.topup') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px;">Amount (USD)</label>
                <input type="number" name="amount" id="topUpAmount" min="10" step="0.01" required
                    style="width: 100%; background: #0a0a0a; border: 1px solid #2a2a2a; border-radius: 8px; padding: 12px 16px; color: #ffffff; font-size: 16px;"
                    placeholder="Enter amount">
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 24px;">
                <button type="button" onclick="setAmount(10)" style="background: #2a2a2a; border: none; color: #fff; padding: 8px; border-radius: 6px; cursor: pointer; font-weight: 600;">$10</button>
                <button type="button" onclick="setAmount(25)" style="background: #2a2a2a; border: none; color: #fff; padding: 8px; border-radius: 6px; cursor: pointer; font-weight: 600;">$25</button>
                <button type="button" onclick="setAmount(50)" style="background: #2a2a2a; border: none; color: #fff; padding: 8px; border-radius: 6px; cursor: pointer; font-weight: 600;">$50</button>
                <button type="button" onclick="setAmount(100)" style="background: #2a2a2a; border: none; color: #fff; padding: 8px; border-radius: 6px; cursor: pointer; font-weight: 600;">$100</button>
            </div>
            
            <button type="submit" class="add-funds-btn" style="width: 100%; margin: 0;">
                <i class="fa-solid fa-credit-card"></i> Proceed to Payment
            </button>
        </form>
    </div>
</div>

<script>
function showTopUpModal() {
    document.getElementById('topUpModal').style.display = 'flex';
}

function hideTopUpModal() {
    document.getElementById('topUpModal').style.display = 'none';
    document.getElementById('topUpAmount').value = '';
}

function setAmount(amount) {
    document.getElementById('topUpAmount').value = amount;
}

// Close modal when clicking outside
document.getElementById('topUpModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        hideTopUpModal();
    }
});
</script>
@endsection
