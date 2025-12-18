<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Item - WizName</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            padding: 0;
            margin: 0;
            color: #2d3748;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px 140px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #1a202c;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-subtitle {
            font-size: 16px;
            color: #64748b;
        }

        /* Cart Items - Match Cart Page Design */
        .cart-items-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }

        .cart-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .item-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .item-title-section {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .domain-icon {
            width: 44px;
            height: 44px;
            background: #fff5e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffa41f;
            font-size: 18px;
            flex-shrink: 0;
        }

        .item-title-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .item-domain-name {
            font-size: 17px;
            font-weight: 700;
            color: #2d3748;
            line-height: 1.2;
        }

        .item-badge {
            display: inline-block;
            background: #d4f4dd;
            color: #0d9488;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            width: fit-content;
        }

        .btn-remove-item {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 6px;
            transition: color 0.2s;
            flex-shrink: 0;
        }

        .btn-remove-item:hover {
            color: #ff6b6b;
        }

        .item-pricing {
            display: flex;
            gap: 24px;
            align-items: flex-start;
            justify-content: space-between;
        }

        .pricing-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pricing-left {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .registration-period {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .period-label {
            font-size: 15px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 6px;
        }

        /* Custom Collapsible Dropdown - Minimalistic */
        .period-selector {
            width: 100%;
            max-width: 100%;
        }

        .period-current {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .period-current:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .period-current-text {
            font-size: 15px;
            font-weight: 600;
            color: #2d3748;
        }

        .period-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.2s;
        }

        .period-arrow.open {
            transform: rotate(180deg);
        }

        .period-options {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            margin-top: 6px;
            border-radius: 8px;
            background: white;
            border: 1px solid #e2e8f0;
        }

        .period-options.open {
            max-height: 400px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .period-option {
            padding: 10px 16px;
            cursor: pointer;
            transition: all 0.15s;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .period-option:last-child {
            border-bottom: none;
        }

        .period-option:hover {
            background: #f8fafc;
        }

        .period-option.active {
            background: #fff5e6;
            border-left: 2px solid #ffa41f;
        }

        .period-option-text {
            font-size: 15px;
            font-weight: 500;
            color: #2d3748;
        }

        .period-option.active .period-option-text {
            color: #ffa41f;
            font-weight: 600;
        }

        .period-option-badge {
            font-size: 11px;
            color: #0d9488;
            font-weight: 600;
            background: #d4f4dd;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .period-select {
            display: none;
        }

        .renewal-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            border: 2px dashed #d9dae0;
        }

        .renewal-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 15px;
            padding: 10px 0;
        }

        .renewal-label {
            color: #64748b;
            font-weight: 600;
        }

        .renewal-value {
            font-weight: 700;
            color: #2d3748;
        }

        .period-option-price {
            color: #ffa41f;
            font-weight: 700;
            font-size: 14px;
        }

        .pricing-right {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 200px;
            padding: 16px;
            background: #fef9f3;
            border-radius: 8px;
            border: 1px solid #fed7aa;
            margin-top: 72px;
        }

        .pricing-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .pricing-label {
            color: #64748b;
            font-weight: 500;
        }

        .pricing-value {
            font-weight: 700;
            color: #1a202c;
        }

        .pricing-total {
            margin-top: 8px;
        }

        .pricing-total .pricing-label {
            font-weight: 700;
            color: #1a202c;
        }

        .pricing-total .pricing-value {
            font-size: 18px;
            color: #ffa41f;
        }

        .pricing-items {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 2px solid #fed7aa;
        }

        .renewal-info {
            color: #0d9488;
            font-weight: 700;
            font-size: 15px;
        }

        .renewal-price {
            color: #ffa41f;
            font-weight: 700;
            font-size: 16px;
        }

        .renewal-date {
            color: #0d9488;
            font-weight: 700;
            font-size: 15px;
        }

        .pricing-right {
            display: flex;
            flex-direction: column;
        }

        .item-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .price-label {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .price-value {
            font-size: 26px;
            font-weight: 800;
            color: #ffa41f;
        }

        .price-period {
            font-size: 16px;
            color: #64748b;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 16px;
        }

        .detail-label {
            color: #64748b;
            font-weight: 600;
        }

        .detail-value {
            color: #1a202c;
            font-weight: 700;
        }

        /* Cart Sticky Footer - Exact Copy from Domain-Check */
        .cart-sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #003155;
            backdrop-filter: blur(10px);
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
            padding: 16px 20px;
            z-index: 1000;
            border-top: 1px solid #ffffff;
        }

        .cart-footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .cart-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .cart-icon-wrapper {
            position: relative;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-icon-wrapper svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ff3b3b;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .cart-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .cart-items-text {
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .cart-total {
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        .cart-actions {
            display: flex;
            gap: 12px;
        }

        .btn-view-items,
        .btn-checkout {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-view-items {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-view-items:hover {
            background: white;
            color: #ffa41f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-checkout {
            background: #ffa41f;
            color: white;
            border: 2px solid #ffa41f;
        }

        .btn-checkout:hover {
            background: #e69619;
            color: white;
            border-color: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        .empty-cart {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            color: #cbd5e1;
        }

        .domain-name {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 16px;
            word-break: break-all;
        }
        .item-domain-name {
            font-size: 22px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 4px;
        }

        .item-extension {
            font-size: 16px;
            color: #64748b;
            font-weight: 600;
        }

        .empty-title {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .empty-text {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 32px;
        }

        .btn-browse {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: #ffa41f;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-browse:hover {
            background: #ff9000;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 164, 31, 0.4);
        }

        @media (max-width: 968px) {
            .item-pricing {
                flex-direction: column;
            }

            .pricing-right {
                width: 100%;
            }

            .cart-footer-content {
                flex-direction: column;
                gap: 12px;
            }

            .cart-actions {
                width: 100%;
            }

            .btn-view-items,
            .btn-checkout {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    @include('components.header')

    <div class="container">
        @if($count > 0)
            <div class="page-header">
                <h1 class="page-title">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    Your Items
                </h1>
                <p class="page-subtitle">{{ $count }} {{ $count == 1 ? 'domain ready' : 'domains ready' }} for checkout</p>
            </div>

            <div class="cart-items-section">
                @foreach($cartItems as $item)
                <div class="cart-item" data-cart-id="{{ $item->id }}" data-icann-per-year="{{ $item->icann_fee_per_year ?? 0.18 }}" data-registration-price="{{ $item->price }}" data-renewal-price="{{ $item->current_renewal_price ?? $item->renewal_price ?? $item->price }}">
                    <!-- Item Header -->
                    <div class="item-header">
                        <div class="item-title-section">
                            <div class="domain-icon">🌐</div>
                            <div class="item-title-info">
                                <div class="item-domain-name">{{ $item->domain }}</div>
                                <span class="item-badge">✓ Available</span>
                            </div>
                        </div>
                        <button class="btn-remove-item" onclick="removeItem({{ $item->id }})" title="Remove">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Item Pricing -->
                    <div class="item-pricing">
                        <div class="pricing-left">
                            <div class="registration-period">
                                <label class="period-label">Registration Period</label>
                                
                                <!-- Custom Collapsible Dropdown -->
                                <div class="period-selector" data-cart-id="{{ $item->id }}">
                                    <div class="period-current" onclick="togglePeriodOptions({{ $item->id }})">
                                        <span class="period-current-text">
                                            <span class="current-years">{{ $item->registration_years ?? 1 }}</span> {{ ($item->registration_years ?? 1) == 1 ? 'Year' : 'Years' }}
                                        </span>
                                        <svg class="period-arrow" viewBox="0 0 24 24" fill="none" stroke="#ffa41f" stroke-width="3">
                                            <path d="M6 9l6 6 6-6"></path>
                                        </svg>
                                    </div>
                                    
                                    <div class="period-options" id="periodOptions{{ $item->id }}">
                                        @foreach([1, 2, 3, 5, 10] as $year)
                                            <div class="period-option {{ ($item->registration_years ?? 1) == $year ? 'active' : '' }}" 
                                                 onclick="selectPeriod({{ $item->id }}, {{ $year }})">
                                                <span class="period-option-text">{{ $year }} {{ $year == 1 ? 'Year' : 'Years' }}</span>
                                                @if($year > 1)
                                                    <span class="period-option-badge">Save More!</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Hidden select for form submission -->
                                <select class="period-select" id="periodSelect{{ $item->id }}" data-cart-id="{{ $item->id }}">
                                    @foreach([1, 2, 3, 5, 10] as $year)
                                        <option value="{{ $year }}" {{ ($item->registration_years ?? 1) == $year ? 'selected' : '' }}>
                                            {{ $year }} {{ $year == 1 ? 'Year' : 'Years' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Renewal Info -->
                            <div class="renewal-info">
                                <div class="renewal-row">
                                    <span class="renewal-label">Renewal Price:</span>
                                    <span class="renewal-price">${{ number_format($item->current_renewal_price ?? $item->renewal_price, 2) }}/year</span>
                                </div>
                                <div class="renewal-row">
                                    <span class="renewal-label">Renews On:</span>
                                    <span class="renewal-date">{{ \Carbon\Carbon::now()->addYears($item->registration_years ?? 1)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <!-- Pricing Summary -->
                        <div class="pricing-right">
                            <!-- Domain Price & ICANN Fee Group -->
                            <div class="pricing-items">
                                <div class="pricing-row">
                                    <span class="pricing-label">Domain ({{ $item->registration_years ?? 1 }} yr)</span>
                                    <span class="pricing-value">${{ number_format($item->price * ($item->registration_years ?? 1), 2) }}</span>
                                </div>
                                <div class="pricing-row">
                                    <span class="pricing-label">ICANN Fee</span>
                                    <span class="pricing-value">${{ number_format($item->icann_fee_per_year * ($item->registration_years ?? 1), 2) }}</span>
                                </div>
                            </div>
                            
                            <!-- Subtotal -->
                            <div class="pricing-row pricing-total">
                                <span class="pricing-label">Subtotal</span>
                                <span class="pricing-value">${{ number_format(($item->price * ($item->registration_years ?? 1)) + ($item->icann_fee_per_year * ($item->registration_years ?? 1)), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-cart">
                <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <h2 class="empty-title">Your cart is empty</h2>
                <p class="empty-text">Find your perfect domain name today!</p>
                <a href="{{ url('/domain-check') }}" class="btn-browse">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    Search Domains
                </a>
            </div>
        @endif
    </div>

    <!-- Cart Sticky Footer -->
    <div class="cart-sticky-footer">
        <div class="cart-footer-content">
            <div class="cart-info">
                <div class="cart-icon-wrapper">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="cart-badge">{{ $count }}</span>
                </div>
                <div class="cart-details">
                    <span class="cart-items-text">{{ $count }} {{ $count == 1 ? 'domain' : 'domains' }} in cart</span>
                    <span class="cart-total" id="footerTotal">${{ number_format($grandTotal, 2) }}</span>
                </div>
            </div>
            <div class="cart-actions">
                <button onclick="history.back()" class="btn-view-items">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Continue Shopping
                </button>
                <a href="{{ route('cart') }}" class="btn-checkout">
                    Proceed to Checkout
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    @include('components.footer')

    <script>
        const BASE_URL = '{{ config("app.url") }}';
        
        // Currency helper functions (local copies for this page)
        function getCurrentCurrency() {
            return localStorage.getItem('selectedCurrency') || 'USD';
        }
        
        function getExchangeRate(currency) {
            // Try to get from cached exchange rates
            const cachedRates = localStorage.getItem('exchangeRatesCache');
            if (cachedRates) {
                try {
                    const rates = JSON.parse(cachedRates);
                    return rates[currency]?.rate || 1;
                } catch (e) {
                    console.error('Error parsing exchange rates:', e);
                }
            }
            return 1;
        }
        
        function getCurrencySymbol(currency) {
            const symbols = {
                USD: '$', EUR: '€', GBP: '£', CAD: 'C$', AUD: 'A$', NZD: 'NZ$',
                JPY: '¥', CNY: '¥', SGD: 'S$', CHF: 'CHF', AED: 'AED',
                LKR: 'Rs', INR: '₹', KRW: '₩', MXN: 'MX$', BRL: 'R$',
                ZAR: 'R', MYR: 'RM', THB: '฿'
            };
            return symbols[currency] || '$';
        }
        
        function convertPrice(usdPrice, targetCurrency = null) {
            const currency = targetCurrency || getCurrentCurrency();
            const rate = getExchangeRate(currency);
            return usdPrice * rate;
        }
        
        function formatCurrency(amount, currency = null) {
            const curr = currency || getCurrentCurrency();
            const symbol = getCurrencySymbol(curr);
            
            // Format based on currency (whole numbers for large-value currencies)
            if (curr === 'LKR' || curr === 'INR' || curr === 'JPY' || curr === 'CNY' || curr === 'KRW' || curr === 'THB') {
                return symbol + amount.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            } else {
                return symbol + amount.toFixed(2);
            }
        }
        
        
        // Toggle period options
        function togglePeriodOptions(cartId) {
            const options = document.getElementById('periodOptions' + cartId);
            const arrow = document.querySelector(`[data-cart-id="${cartId}"] .period-arrow`);
            
            options.classList.toggle('open');
            arrow.classList.toggle('open');
        }

        // Select period option
        function selectPeriod(cartId, years) {
            // Close dropdown
            const options = document.getElementById('periodOptions' + cartId);
            const arrow = document.querySelector(`[data-cart-id="${cartId}"] .period-arrow`);
            options.classList.remove('open');
            arrow.classList.remove('open');
            
            // Update current display
            const currentYears = document.querySelector(`[data-cart-id="${cartId}"] .current-years`);
            const currentText = document.querySelector(`[data-cart-id="${cartId}"] .period-current-text`);
            currentYears.textContent = years;
            currentText.innerHTML = `<span class="current-years">${years}</span> ${years == 1 ? 'Year' : 'Years'}`;
            
            // Update active state
            const allOptions = options.querySelectorAll('.period-option');
            allOptions.forEach((opt, index) => {
                opt.classList.remove('active');
            });
            const yearOptions = [1, 2, 3, 5, 10];
            const selectedIndex = yearOptions.indexOf(years);
            if (selectedIndex >= 0) {
                allOptions[selectedIndex].classList.add('active');
            }
            
            // Update hidden select
            const select = document.getElementById('periodSelect' + cartId);
            select.value = years;
            
            // Update prices
            updatePeriod(cartId, years);
        }
        
        function updatePeriod(cartId, years) {
            years = parseInt(years);
            const card = document.querySelector(`[data-cart-id="${cartId}"]`);
            if (!card) {
                console.error('[Cart] Card not found for ID:', cartId);
                return;
            }
            
            // Read data attributes with detailed logging
            const icannPerYear = parseFloat(card.getAttribute('data-icann-per-year')) || 0;
            const registrationPrice = parseFloat(card.getAttribute('data-registration-price')) || 0;
            const renewalPrice = parseFloat(card.getAttribute('data-renewal-price')) || 0;
            
            console.log('[Cart] Data attributes:', {
                'data-icann-per-year': card.getAttribute('data-icann-per-year'),
                'data-registration-price': card.getAttribute('data-registration-price'),
                'data-renewal-price': card.getAttribute('data-renewal-price')
            });
            
            console.log('[Cart] Parsed values:', {
                years,
                icannPerYear,
                registrationPrice,
                renewalPrice
            });
            
            if (registrationPrice === 0) {
                console.error('[Cart] Registration price is 0! Check data attributes.');
            }
            
            // Calculate USD prices using correct formula
            // Year 1: registration price
            // Year 2+: registration price + ((years - 1) * renewal price)
            let domainTotalUSD = registrationPrice + ((years - 1) * renewalPrice);
            
            // ICANN fee is charged per year
            const icannTotalUSD = icannPerYear * years;
            
            // Total = Domain + ICANN
            const itemTotalUSD = domainTotalUSD + icannTotalUSD;
            
            console.log('[Cart] Calculation breakdown for ' + years + ' year(s):');
            console.log('  Domain = ' + registrationPrice + ' + (' + (years-1) + ' × ' + renewalPrice + ') = ' + domainTotalUSD);
            console.log('  ICANN = ' + icannPerYear + ' × ' + years + ' = ' + icannTotalUSD);
            console.log('  Total = ' + domainTotalUSD + ' + ' + icannTotalUSD + ' = ' + itemTotalUSD);
            
            // Convert to selected currency
            const currentCurrency = getCurrentCurrency();
            const domainTotal = convertPrice(domainTotalUSD);
            const icannTotal = convertPrice(icannTotalUSD);
            const itemTotal = convertPrice(itemTotalUSD);
            
            console.log('[Cart] After currency conversion to ' + currentCurrency + ':', {
                domainTotal: domainTotal.toFixed(2),
                icannTotal: icannTotal.toFixed(2),
                itemTotal: itemTotal.toFixed(2)
            });
            
            // Get all pricing-value elements (they are in order: Domain, ICANN, Subtotal)
            const pricingValues = card.querySelectorAll('.pricing-value');
            
            console.log('[Cart] Found ' + pricingValues.length + ' pricing-value elements');
            
            if (pricingValues.length >= 3) {
                // First pricing-value is Domain price
                pricingValues[0].setAttribute('data-price-usd', domainTotalUSD.toFixed(2));
                pricingValues[0].textContent = formatCurrency(domainTotal);
                console.log('[Cart] Set Domain display: ' + pricingValues[0].textContent);
                
                // Second pricing-value is ICANN Fee
                pricingValues[1].setAttribute('data-price-usd', icannTotalUSD.toFixed(2));
                pricingValues[1].textContent = formatCurrency(icannTotal);
                console.log('[Cart] Set ICANN display: ' + pricingValues[1].textContent);
                
                // Third pricing-value is Subtotal
                pricingValues[2].setAttribute('data-price-usd', itemTotalUSD.toFixed(2));
                pricingValues[2].textContent = formatCurrency(itemTotal);
                console.log('[Cart] Set Subtotal display: ' + pricingValues[2].textContent);
            } else {
                console.error('[Cart] ERROR: Could not find all 3 pricing-value elements. Found:', pricingValues.length);
                // Try to log what elements we did find
                pricingValues.forEach((el, idx) => {
                    console.log('  Element ' + idx + ':', el.className, el.textContent);
                });
            }
            
            // Update the label to show correct years
            const domainLabel = card.querySelector('.pricing-label');
            if (domainLabel && domainLabel.textContent.includes('Domain')) {
                domainLabel.textContent = `Domain (${years} ${years == 1 ? 'yr' : 'yrs'})`;
            }
            
            card.querySelectorAll('.years-display').forEach(el => el.textContent = years);
            card.querySelectorAll('.years-text').forEach(el => el.textContent = years == 1 ? 'yr' : 'yrs');
            
            // Update renewal date
            const today = new Date();
            const renewalDate = new Date(today);
            renewalDate.setFullYear(today.getFullYear() + years);
            
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const formattedDate = months[renewalDate.getMonth()] + ' ' + 
                                 renewalDate.getDate() + ', ' + 
                                 renewalDate.getFullYear();
            
            const renewalDateEl = card.querySelector('.renewal-date');
            if (renewalDateEl) {
                renewalDateEl.textContent = formattedDate;
            }
            
            updateFooterTotal();
            
            fetch(`${BASE_URL}/cart/${cartId}/period`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ years: years })
            }).catch(error => console.error('Error:', error));
        }
        
        function updateFooterTotal() {
            let grandTotalUSD = 0;
            
            // Sum up all Subtotal values (last pricing-value in each card)
            document.querySelectorAll('.cart-item').forEach(card => {
                const pricingValues = card.querySelectorAll('.pricing-value');
                if (pricingValues.length >= 3) {
                    const usdPrice = parseFloat(pricingValues[2].getAttribute('data-price-usd')) || 0;
                    grandTotalUSD += usdPrice;
                }
            });
            
            // Convert to selected currency
            const grandTotal = convertPrice(grandTotalUSD);
            
            const footerTotalEl = document.getElementById('footerTotal');
            if (footerTotalEl) {
                footerTotalEl.setAttribute('data-price-usd', grandTotalUSD.toFixed(2));
                footerTotalEl.textContent = formatCurrency(grandTotal);
            }
        }

        function removeItem(cartId) {
            if (!confirm('Remove this domain from your cart?')) return;

            fetch(`${BASE_URL}/cart/${cartId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) window.location.reload();
                else alert('Failed to remove item');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item');
            });
        }
        
        // Currency conversion for cart page
        console.log('[Cart] Script loaded - setting up currency conversion');
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('[Cart] ========== DOM CONTENT LOADED ==========');
            console.log('[Cart] Page URL:', window.location.href);
            console.log('[Cart] Available functions:', {
                getCurrentCurrency: typeof getCurrentCurrency,
                convertPrice: typeof convertPrice,
                formatCurrency: typeof formatCurrency
            });
            
            // Function to extract USD prices from server-rendered HTML (one time only)
            function extractInitialPrices() {
                console.log('[Cart] Extracting initial USD prices from HTML...');
                
                document.querySelectorAll('.cart-item').forEach((card, idx) => {
                    console.log('[Cart] Processing cart item #' + idx);
                    const pricingValues = card.querySelectorAll('.pricing-value');
                    console.log('[Cart]   Found ' + pricingValues.length + ' pricing-value elements');
                    
                    // Extract USD prices from pricing values
                    pricingValues.forEach((el, i) => {
                        if (!el.getAttribute('data-price-usd')) {
                            const text = el.textContent.trim();
                            const match = text.match(/\$([0-9,]+\.?\d*)/);
                            if (match) {
                                const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                                el.setAttribute('data-price-usd', usdPrice);
                                console.log('[Cart]   [' + i + '] Set USD:', usdPrice, 'Class:', el.className);
                            }
                        }
                    });
                    
                    // Extract renewal price (has /year suffix)
                    const renewalPrice = card.querySelector('.renewal-price');
                    if (renewalPrice && !renewalPrice.getAttribute('data-price-usd')) {
                        const text = renewalPrice.textContent.trim();
                        const match = text.match(/\$([0-9,]+\.?\d*)/);
                        if (match) {
                            const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                            renewalPrice.setAttribute('data-price-usd', usdPrice);
                            console.log('[Cart]   Renewal price USD:', usdPrice);
                        }
                    }
                });
                
                // Extract footer total
                const footerTotal = document.getElementById('footerTotal');
                if (footerTotal && !footerTotal.getAttribute('data-price-usd')) {
                    const text = footerTotal.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        footerTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart]   Footer total USD:', usdPrice);
                    }
                }
                
                console.log('[Cart] ✅ Price extraction complete');
            }
            
            // Function to update all cart prices to selected currency
            function updateCartPrices() {
                const currency = getCurrentCurrency();
                console.log('[Cart] ========== UPDATING PRICES ==========');
                console.log('[Cart] Target currency:', currency);
                
                let updateCount = 0;
                
                // Update pricing values (Domain, ICANN, Subtotal)
                document.querySelectorAll('.cart-item').forEach(card => {
                    const pricingValues = card.querySelectorAll('.pricing-value');
                    
                    pricingValues.forEach(el => {
                        const usdPrice = parseFloat(el.getAttribute('data-price-usd')) || 0;
                        if (usdPrice > 0) {
                            const converted = convertPrice(usdPrice);
                            const formatted = formatCurrency(converted);
                            el.textContent = formatted;
                            updateCount++;
                            console.log('[Cart] Updated:', usdPrice, 'USD →', formatted);
                        }
                    });
                    
                    // Update renewal price (keep /year suffix)
                    const renewalPrice = card.querySelector('.renewal-price');
                    if (renewalPrice) {
                        const renewalUSD = parseFloat(renewalPrice.getAttribute('data-price-usd')) || 0;
                        if (renewalUSD > 0) {
                            const converted = convertPrice(renewalUSD);
                            renewalPrice.textContent = formatCurrency(converted) + '/year';
                            updateCount++;
                        }
                    }
                });
                
                // Update footer total
                const footerTotal = document.getElementById('footerTotal');
                if (footerTotal) {
                    const totalUSD = parseFloat(footerTotal.getAttribute('data-price-usd')) || 0;
                    if (totalUSD > 0) {
                        const converted = convertPrice(totalUSD);
                        footerTotal.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                console.log('[Cart] ✅ Updated ' + updateCount + ' prices to ' + currency);
            }
            
            // Extract USD prices on load (one time)
            extractInitialPrices();
            
            // Wait briefly for header currency system to load, then convert prices
            setTimeout(function() {
                console.log('[Cart] Running initial currency conversion...');
                updateCartPrices();
            }, 300);
            
            // Listen for currency changes from header
            console.log('[Cart] Registering currencyChanged event listener...');
            window.addEventListener('currencyChanged', function(event) {
                console.log('[Cart] ⚡⚡⚡ CURRENCY CHANGED EVENT RECEIVED ⚡⚡⚡');
                console.log('[Cart] Event detail:', event.detail);
                console.log('[Cart] Event type:', event.type);
                updateCartPrices();
            });
            
            console.log('[Cart] ✅ Event listener registered successfully');
            console.log('[Cart] ========== INITIALIZATION COMPLETE ==========');
        });
    </script>
</body>
</html>
