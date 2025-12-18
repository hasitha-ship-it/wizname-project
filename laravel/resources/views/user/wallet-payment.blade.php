@extends('layouts.user')

@section('title', 'Payment')
@section('page-title', 'Payment Gateway')

@section('content')
<style>
    .payment-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    
    .payment-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
    }
    
    .payment-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 36px;
        color: #ffa41f;
    }
    
    .payment-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 12px;
    }
    
    .payment-amount {
        font-size: 48px;
        font-weight: 700;
        color: #ffa41f;
        margin: 24px 0;
    }
    
    .payment-details {
        background: #0a0a0a;
        border-radius: 8px;
        padding: 20px;
        margin: 24px 0;
        text-align: left;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .detail-value {
        font-weight: 600;
        font-size: 14px;
    }
    
    .btn {
        padding: 14px 32px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 16px;
        border: none;
        margin: 8px;
    }
    
    .btn-primary {
        background: #ffa41f;
        color: #003155;
    }
    
    .btn-primary:hover {
        background: #ff9500;
        transform: translateY(-1px);
    }
    
    .btn-secondary {
        background: transparent;
        color: #9ca3af;
        border: 1px solid #2a2a2a;
    }
    
    .btn-secondary:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
</style>

<div class="payment-container">
    <div class="payment-card">
        <div class="payment-icon">
            <i class="fa-solid fa-credit-card"></i>
        </div>
        
        <h2 class="payment-title">Payment Gateway Simulation</h2>
        <p style="color: #9ca3af; margin-bottom: 24px;">
            This is a simulated payment page. Click "Complete Payment" to simulate a successful transaction.
        </p>
        
        <div class="payment-amount">${{ number_format($transaction->amount, 2) }}</div>
        
        <div class="payment-details">
            <div class="detail-row">
                <span class="detail-label">Transaction ID</span>
                <span class="detail-value">#{{ $transaction->id }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Type</span>
                <span class="detail-value">{{ $transaction->transaction_type }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">{{ $transaction->status }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Description</span>
                <span class="detail-value">{{ $transaction->description }}</span>
            </div>
        </div>
        
        <form action="{{ route('wallet.callback', $transaction->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check-circle"></i> Complete Payment
            </button>
            <a href="{{ route('user.billing') }}" class="btn btn-secondary">
                <i class="fa-solid fa-times"></i> Cancel
            </a>
        </form>
        
        
    </div>
</div>
@endsection
