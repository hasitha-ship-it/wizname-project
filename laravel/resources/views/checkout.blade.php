<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - WizName</title>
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
            background: #F7FAFC;
            color: #1A202C;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .page-header {
            margin-bottom: 48px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #1A202C;
            letter-spacing: -0.02em;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 32px;
        }

        /* Left Column - Forms */
        .checkout-forms {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .form-card {
            background: white;
            border-radius: 10px;
            padding: 28px;
            border: 1px solid #E2E8F0;
        }

        .form-card-header {
            font-size: 16px;
            font-weight: 600;
            color: #1A202C;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-card-header svg {
            width: 20px;
            height: 20px;
            color: #64748B;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 8px;
        }

        .form-label .required {
            color: #EF4444;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            background: #FFFFFF;
            color: #1A202C;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #5B7FFF;
            box-shadow: 0 0 0 3px rgba(91, 127, 255, 0.08);
        }

        .form-input:hover, .form-select:hover, .form-textarea:hover {
            border-color: #CBD5E0;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Order Summary (Right Column) */
        .order-summary {
            background: white;
            border-radius: 10px;
            padding: 0;
            border: 1px solid #E2E8F0;
            position: sticky;
            top: 24px;
            max-height: max-content;
        }

        .summary-box {
            padding: 28px;
        }

        .summary-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 600;
            color: #1A202C;
            margin-bottom: 24px;
        }

        .summary-icon {
            color: #64748B;
            width: 20px;
            height: 20px;
        }

        .summary-items {
            margin-bottom: 0;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #E2E8F0;
        }

        .summary-header-label {
            font-size: 13px;
            color: #64748B;
            font-weight: 500;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-label {
            color: #64748B;
            font-weight: 400;
        }

        .summary-value {
            font-weight: 500;
            color: #1A202C;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 16px;
            margin-top: 16px;
            border-top: 1px solid #E2E8F0;
        }

        .total-label {
            font-size: 15px;
            font-weight: 600;
            color: #1A202C;
        }

        .total-value {
            font-size: 22px;
            font-weight: 700;
            color: #5B7FFF;
        }

        .summary-divider {
            height: 1px;
            background: #E2E8F0;
            margin: 16px 0;
        }

        .summary-note {
            font-size: 12px;
            color: #94A3B8;
            margin-top: 16px;
            line-height: 1.6;
        }

        .checkout-btn {
            width: 100%;
            padding: 14px 20px;
            background: #5B7FFF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .checkout-btn:hover {
            background: #4A6EEE;
            transform: translateY(-1px);
        }

        .checkout-btn:active {
            transform: translateY(0);
        }

        .btn-place-order {
            width: 100%;
            padding: 14px 20px;
            background: #5B7FFF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 20px;
        }

        .btn-place-order:hover {
            background: #4A6EEE;
            transform: translateY(-1px);
        }

        .btn-place-order:active {
            transform: translateY(0);
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            background: #F0FDF4;
            border-radius: 8px;
            margin-top: 20px;
            border: 1px solid #D1FAE5;
        }

        .security-badge svg {
            width: 18px;
            height: 18px;
            color: #10B981;
            flex-shrink: 0;
        }

        .security-badge span {
            font-size: 13px;
            color: #059669;
            font-weight: 500;
        }

        /* Loading Button State */
        .btn-place-order.loading {
            position: relative;
            color: transparent;
            pointer-events: none;
        }

        .btn-place-order.loading::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            top: 50%;
            left: 50%;
            margin-left: -9px;
            margin-top: -9px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }

        @keyframes spinner {
            to { transform: rotate(360deg); }
        }

        .page-title {
            color: #1A202C;
        }

        .btn-customize-cart {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 18px;
            background: white;
            border: 1px solid #E2E8F0;
            color: #64748B;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            margin-top: 12px;
        }

        .btn-customize-cart:hover {
            background: #F8FAFC;
            border-color: #CBD5E0;
            color: #475569;
        }

        @media (max-width: 768px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: relative;
                top: 0;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 32px 16px;
            }
        }
    </style>
</head>
<body>
    @include('components.header')

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Checkout</h1>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="checkout-layout">
                <!-- Left Column - Forms -->
                <div class="checkout-forms">
                    <!-- Billing Information -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Billing Information
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name <span class="required">*</span></label>
                                <input type="text" name="first_name" class="form-input" value="{{ $user->first_name ?? $user->name ?? old('first_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name <span class="required">*</span></label>
                                <input type="text" name="last_name" class="form-input" value="{{ $user->last_name ?? old('last_name') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" value="{{ $user->email ?? old('email') }}" required readonly style="background: #f8f9fa;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone <span class="required">*</span></label>
                            <div style="display: flex; gap: 8px;">
                                <select name="country_code" id="countryCodeSelect" class="form-select" style="max-width: 150px;" required>
                                    <option value="+1" {{ ($detected_phone_code ?? '+1') == '+1' ? 'selected' : '' }}>🇺🇸 US/CA (+1)</option>
                                    <option value="+7" {{ ($detected_phone_code ?? '+1') == '+7' ? 'selected' : '' }}>🇷🇺 Russia (+7)</option>
                                    <option value="+20" {{ ($detected_phone_code ?? '+1') == '+20' ? 'selected' : '' }}>🇪🇬 Egypt (+20)</option>
                                    <option value="+27" {{ ($detected_phone_code ?? '+1') == '+27' ? 'selected' : '' }}>🇿🇦 South Africa (+27)</option>
                                    <option value="+30" {{ ($detected_phone_code ?? '+1') == '+30' ? 'selected' : '' }}>🇬🇷 Greece (+30)</option>
                                    <option value="+31" {{ ($detected_phone_code ?? '+1') == '+31' ? 'selected' : '' }}>🇳🇱 Netherlands (+31)</option>
                                    <option value="+32" {{ ($detected_phone_code ?? '+1') == '+32' ? 'selected' : '' }}>🇧🇪 Belgium (+32)</option>
                                    <option value="+33" {{ ($detected_phone_code ?? '+1') == '+33' ? 'selected' : '' }}>🇫🇷 France (+33)</option>
                                    <option value="+34" {{ ($detected_phone_code ?? '+1') == '+34' ? 'selected' : '' }}>🇪🇸 Spain (+34)</option>
                                    <option value="+36" {{ ($detected_phone_code ?? '+1') == '+36' ? 'selected' : '' }}>🇭🇺 Hungary (+36)</option>
                                    <option value="+39" {{ ($detected_phone_code ?? '+1') == '+39' ? 'selected' : '' }}>🇮🇹 Italy (+39)</option>
                                    <option value="+40" {{ ($detected_phone_code ?? '+1') == '+40' ? 'selected' : '' }}>🇷🇴 Romania (+40)</option>
                                    <option value="+41" {{ ($detected_phone_code ?? '+1') == '+41' ? 'selected' : '' }}>🇨🇭 Switzerland (+41)</option>
                                    <option value="+43" {{ ($detected_phone_code ?? '+1') == '+43' ? 'selected' : '' }}>🇦🇹 Austria (+43)</option>
                                    <option value="+44" {{ ($detected_phone_code ?? '+1') == '+44' ? 'selected' : '' }}>🇬🇧 UK (+44)</option>
                                    <option value="+45" {{ ($detected_phone_code ?? '+1') == '+45' ? 'selected' : '' }}>🇩🇰 Denmark (+45)</option>
                                    <option value="+46" {{ ($detected_phone_code ?? '+1') == '+46' ? 'selected' : '' }}>🇸🇪 Sweden (+46)</option>
                                    <option value="+47" {{ ($detected_phone_code ?? '+1') == '+47' ? 'selected' : '' }}>🇳🇴 Norway (+47)</option>
                                    <option value="+48" {{ ($detected_phone_code ?? '+1') == '+48' ? 'selected' : '' }}>🇵🇱 Poland (+48)</option>
                                    <option value="+49" {{ ($detected_phone_code ?? '+1') == '+49' ? 'selected' : '' }}>🇩🇪 Germany (+49)</option>
                                    <option value="+51" {{ ($detected_phone_code ?? '+1') == '+51' ? 'selected' : '' }}>🇵🇪 Peru (+51)</option>
                                    <option value="+52" {{ ($detected_phone_code ?? '+1') == '+52' ? 'selected' : '' }}>🇲🇽 Mexico (+52)</option>
                                    <option value="+53" {{ ($detected_phone_code ?? '+1') == '+53' ? 'selected' : '' }}>🇨🇺 Cuba (+53)</option>
                                    <option value="+54" {{ ($detected_phone_code ?? '+1') == '+54' ? 'selected' : '' }}>🇦🇷 Argentina (+54)</option>
                                    <option value="+55" {{ ($detected_phone_code ?? '+1') == '+55' ? 'selected' : '' }}>🇧🇷 Brazil (+55)</option>
                                    <option value="+56" {{ ($detected_phone_code ?? '+1') == '+56' ? 'selected' : '' }}>🇨🇱 Chile (+56)</option>
                                    <option value="+57" {{ ($detected_phone_code ?? '+1') == '+57' ? 'selected' : '' }}>🇨🇴 Colombia (+57)</option>
                                    <option value="+58" {{ ($detected_phone_code ?? '+1') == '+58' ? 'selected' : '' }}>🇻🇪 Venezuela (+58)</option>
                                    <option value="+60" {{ ($detected_phone_code ?? '+1') == '+60' ? 'selected' : '' }}>🇲🇾 Malaysia (+60)</option>
                                    <option value="+61" {{ ($detected_phone_code ?? '+1') == '+61' ? 'selected' : '' }}>🇦🇺 Australia (+61)</option>
                                    <option value="+62" {{ ($detected_phone_code ?? '+1') == '+62' ? 'selected' : '' }}>🇮🇩 Indonesia (+62)</option>
                                    <option value="+63" {{ ($detected_phone_code ?? '+1') == '+63' ? 'selected' : '' }}>🇵🇭 Philippines (+63)</option>
                                    <option value="+64" {{ ($detected_phone_code ?? '+1') == '+64' ? 'selected' : '' }}>🇳🇿 New Zealand (+64)</option>
                                    <option value="+65" {{ ($detected_phone_code ?? '+1') == '+65' ? 'selected' : '' }}>🇸🇬 Singapore (+65)</option>
                                    <option value="+66" {{ ($detected_phone_code ?? '+1') == '+66' ? 'selected' : '' }}>🇹🇭 Thailand (+66)</option>
                                    <option value="+81" {{ ($detected_phone_code ?? '+1') == '+81' ? 'selected' : '' }}>🇯🇵 Japan (+81)</option>
                                    <option value="+82" {{ ($detected_phone_code ?? '+1') == '+82' ? 'selected' : '' }}>🇰🇷 South Korea (+82)</option>
                                    <option value="+84" {{ ($detected_phone_code ?? '+1') == '+84' ? 'selected' : '' }}>🇻🇳 Vietnam (+84)</option>
                                    <option value="+86" {{ ($detected_phone_code ?? '+1') == '+86' ? 'selected' : '' }}>🇨🇳 China (+86)</option>
                                    <option value="+90" {{ ($detected_phone_code ?? '+1') == '+90' ? 'selected' : '' }}>🇹🇷 Turkey (+90)</option>
                                    <option value="+91" {{ ($detected_phone_code ?? '+1') == '+91' ? 'selected' : '' }}>🇮🇳 India (+91)</option>
                                    <option value="+92" {{ ($detected_phone_code ?? '+1') == '+92' ? 'selected' : '' }}>🇵🇰 Pakistan (+92)</option>
                                    <option value="+93" {{ ($detected_phone_code ?? '+1') == '+93' ? 'selected' : '' }}>🇦🇫 Afghanistan (+93)</option>
                                    <option value="+94" {{ ($detected_phone_code ?? '+1') == '+94' ? 'selected' : '' }}>🇱🇰 Sri Lanka (+94)</option>
                                    <option value="+95" {{ ($detected_phone_code ?? '+1') == '+95' ? 'selected' : '' }}>🇲🇲 Myanmar (+95)</option>
                                    <option value="+98" {{ ($detected_phone_code ?? '+1') == '+98' ? 'selected' : '' }}>🇮🇷 Iran (+98)</option>
                                    <option value="+212" {{ ($detected_phone_code ?? '+1') == '+212' ? 'selected' : '' }}>🇲🇦 Morocco (+212)</option>
                                    <option value="+213" {{ ($detected_phone_code ?? '+1') == '+213' ? 'selected' : '' }}>🇩🇿 Algeria (+213)</option>
                                    <option value="+216" {{ ($detected_phone_code ?? '+1') == '+216' ? 'selected' : '' }}>🇹🇳 Tunisia (+216)</option>
                                    <option value="+218" {{ ($detected_phone_code ?? '+1') == '+218' ? 'selected' : '' }}>🇱🇾 Libya (+218)</option>
                                    <option value="+220" {{ ($detected_phone_code ?? '+1') == '+220' ? 'selected' : '' }}>🇬🇲 Gambia (+220)</option>
                                    <option value="+221" {{ ($detected_phone_code ?? '+1') == '+221' ? 'selected' : '' }}>🇸🇳 Senegal (+221)</option>
                                    <option value="+233" {{ ($detected_phone_code ?? '+1') == '+233' ? 'selected' : '' }}>🇬🇭 Ghana (+233)</option>
                                    <option value="+234" {{ ($detected_phone_code ?? '+1') == '+234' ? 'selected' : '' }}>🇳🇬 Nigeria (+234)</option>
                                    <option value="+249" {{ ($detected_phone_code ?? '+1') == '+249' ? 'selected' : '' }}>🇸🇩 Sudan (+249)</option>
                                    <option value="+250" {{ ($detected_phone_code ?? '+1') == '+250' ? 'selected' : '' }}>🇷🇼 Rwanda (+250)</option>
                                    <option value="+251" {{ ($detected_phone_code ?? '+1') == '+251' ? 'selected' : '' }}>🇪🇹 Ethiopia (+251)</option>
                                    <option value="+254" {{ ($detected_phone_code ?? '+1') == '+254' ? 'selected' : '' }}>🇰🇪 Kenya (+254)</option>
                                    <option value="+255" {{ ($detected_phone_code ?? '+1') == '+255' ? 'selected' : '' }}>🇹🇿 Tanzania (+255)</option>
                                    <option value="+256" {{ ($detected_phone_code ?? '+1') == '+256' ? 'selected' : '' }}>🇺🇬 Uganda (+256)</option>
                                    <option value="+260" {{ ($detected_phone_code ?? '+1') == '+260' ? 'selected' : '' }}>🇿🇲 Zambia (+260)</option>
                                    <option value="+263" {{ ($detected_phone_code ?? '+1') == '+263' ? 'selected' : '' }}>🇿🇼 Zimbabwe (+263)</option>
                                    <option value="+351" {{ ($detected_phone_code ?? '+1') == '+351' ? 'selected' : '' }}>🇵🇹 Portugal (+351)</option>
                                    <option value="+352" {{ ($detected_phone_code ?? '+1') == '+352' ? 'selected' : '' }}>🇱🇺 Luxembourg (+352)</option>
                                    <option value="+353" {{ ($detected_phone_code ?? '+1') == '+353' ? 'selected' : '' }}>🇮🇪 Ireland (+353)</option>
                                    <option value="+354" {{ ($detected_phone_code ?? '+1') == '+354' ? 'selected' : '' }}>🇮🇸 Iceland (+354)</option>
                                    <option value="+355" {{ ($detected_phone_code ?? '+1') == '+355' ? 'selected' : '' }}>🇦🇱 Albania (+355)</option>
                                    <option value="+357" {{ ($detected_phone_code ?? '+1') == '+357' ? 'selected' : '' }}>🇨🇾 Cyprus (+357)</option>
                                    <option value="+358" {{ ($detected_phone_code ?? '+1') == '+358' ? 'selected' : '' }}>🇫🇮 Finland (+358)</option>
                                    <option value="+359" {{ ($detected_phone_code ?? '+1') == '+359' ? 'selected' : '' }}>🇧🇬 Bulgaria (+359)</option>
                                    <option value="+370" {{ ($detected_phone_code ?? '+1') == '+370' ? 'selected' : '' }}>🇱🇹 Lithuania (+370)</option>
                                    <option value="+371" {{ ($detected_phone_code ?? '+1') == '+371' ? 'selected' : '' }}>🇱🇻 Latvia (+371)</option>
                                    <option value="+372" {{ ($detected_phone_code ?? '+1') == '+372' ? 'selected' : '' }}>🇪🇪 Estonia (+372)</option>
                                    <option value="+373" {{ ($detected_phone_code ?? '+1') == '+373' ? 'selected' : '' }}>🇲🇩 Moldova (+373)</option>
                                    <option value="+374" {{ ($detected_phone_code ?? '+1') == '+374' ? 'selected' : '' }}>🇦🇲 Armenia (+374)</option>
                                    <option value="+375" {{ ($detected_phone_code ?? '+1') == '+375' ? 'selected' : '' }}>🇧🇾 Belarus (+375)</option>
                                    <option value="+376" {{ ($detected_phone_code ?? '+1') == '+376' ? 'selected' : '' }}>🇦🇩 Andorra (+376)</option>
                                    <option value="+377" {{ ($detected_phone_code ?? '+1') == '+377' ? 'selected' : '' }}>🇲🇨 Monaco (+377)</option>
                                    <option value="+380" {{ ($detected_phone_code ?? '+1') == '+380' ? 'selected' : '' }}>🇺🇦 Ukraine (+380)</option>
                                    <option value="+381" {{ ($detected_phone_code ?? '+1') == '+381' ? 'selected' : '' }}>🇷🇸 Serbia (+381)</option>
                                    <option value="+385" {{ ($detected_phone_code ?? '+1') == '+385' ? 'selected' : '' }}>🇭🇷 Croatia (+385)</option>
                                    <option value="+386" {{ ($detected_phone_code ?? '+1') == '+386' ? 'selected' : '' }}>🇸🇮 Slovenia (+386)</option>
                                    <option value="+387" {{ ($detected_phone_code ?? '+1') == '+387' ? 'selected' : '' }}>🇧🇦 Bosnia (+387)</option>
                                    <option value="+420" {{ ($detected_phone_code ?? '+1') == '+420' ? 'selected' : '' }}>🇨🇿 Czech Rep (+420)</option>
                                    <option value="+421" {{ ($detected_phone_code ?? '+1') == '+421' ? 'selected' : '' }}>🇸🇰 Slovakia (+421)</option>
                                    <option value="+501" {{ ($detected_phone_code ?? '+1') == '+501' ? 'selected' : '' }}>🇧🇿 Belize (+501)</option>
                                    <option value="+502" {{ ($detected_phone_code ?? '+1') == '+502' ? 'selected' : '' }}>🇬🇹 Guatemala (+502)</option>
                                    <option value="+503" {{ ($detected_phone_code ?? '+1') == '+503' ? 'selected' : '' }}>🇸🇻 El Salvador (+503)</option>
                                    <option value="+504" {{ ($detected_phone_code ?? '+1') == '+504' ? 'selected' : '' }}>🇭🇳 Honduras (+504)</option>
                                    <option value="+505" {{ ($detected_phone_code ?? '+1') == '+505' ? 'selected' : '' }}>🇳🇮 Nicaragua (+505)</option>
                                    <option value="+506" {{ ($detected_phone_code ?? '+1') == '+506' ? 'selected' : '' }}>🇨🇷 Costa Rica (+506)</option>
                                    <option value="+507" {{ ($detected_phone_code ?? '+1') == '+507' ? 'selected' : '' }}>🇵🇦 Panama (+507)</option>
                                    <option value="+591" {{ ($detected_phone_code ?? '+1') == '+591' ? 'selected' : '' }}>🇧🇴 Bolivia (+591)</option>
                                    <option value="+593" {{ ($detected_phone_code ?? '+1') == '+593' ? 'selected' : '' }}>🇪🇨 Ecuador (+593)</option>
                                    <option value="+595" {{ ($detected_phone_code ?? '+1') == '+595' ? 'selected' : '' }}>🇵🇾 Paraguay (+595)</option>
                                    <option value="+598" {{ ($detected_phone_code ?? '+1') == '+598' ? 'selected' : '' }}>🇺🇾 Uruguay (+598)</option>
                                    <option value="+852" {{ ($detected_phone_code ?? '+1') == '+852' ? 'selected' : '' }}>🇭🇰 Hong Kong (+852)</option>
                                    <option value="+853" {{ ($detected_phone_code ?? '+1') == '+853' ? 'selected' : '' }}>🇲🇴 Macau (+853)</option>
                                    <option value="+855" {{ ($detected_phone_code ?? '+1') == '+855' ? 'selected' : '' }}>🇰🇭 Cambodia (+855)</option>
                                    <option value="+856" {{ ($detected_phone_code ?? '+1') == '+856' ? 'selected' : '' }}>🇱🇦 Laos (+856)</option>
                                    <option value="+880" {{ ($detected_phone_code ?? '+1') == '+880' ? 'selected' : '' }}>🇧🇩 Bangladesh (+880)</option>
                                    <option value="+886" {{ ($detected_phone_code ?? '+1') == '+886' ? 'selected' : '' }}>🇹🇼 Taiwan (+886)</option>
                                    <option value="+960" {{ ($detected_phone_code ?? '+1') == '+960' ? 'selected' : '' }}>🇲🇻 Maldives (+960)</option>
                                    <option value="+961" {{ ($detected_phone_code ?? '+1') == '+961' ? 'selected' : '' }}>🇱🇧 Lebanon (+961)</option>
                                    <option value="+962" {{ ($detected_phone_code ?? '+1') == '+962' ? 'selected' : '' }}>🇯🇴 Jordan (+962)</option>
                                    <option value="+963" {{ ($detected_phone_code ?? '+1') == '+963' ? 'selected' : '' }}>🇸🇾 Syria (+963)</option>
                                    <option value="+964" {{ ($detected_phone_code ?? '+1') == '+964' ? 'selected' : '' }}>🇮🇶 Iraq (+964)</option>
                                    <option value="+965" {{ ($detected_phone_code ?? '+1') == '+965' ? 'selected' : '' }}>🇰🇼 Kuwait (+965)</option>
                                    <option value="+966" {{ ($detected_phone_code ?? '+1') == '+966' ? 'selected' : '' }}>🇸🇦 Saudi Arabia (+966)</option>
                                    <option value="+967" {{ ($detected_phone_code ?? '+1') == '+967' ? 'selected' : '' }}>🇾🇪 Yemen (+967)</option>
                                    <option value="+968" {{ ($detected_phone_code ?? '+1') == '+968' ? 'selected' : '' }}>🇴🇲 Oman (+968)</option>
                                    <option value="+971" {{ ($detected_phone_code ?? '+1') == '+971' ? 'selected' : '' }}>🇦🇪 UAE (+971)</option>
                                    <option value="+972" {{ ($detected_phone_code ?? '+1') == '+972' ? 'selected' : '' }}>🇮🇱 Israel (+972)</option>
                                    <option value="+973" {{ ($detected_phone_code ?? '+1') == '+973' ? 'selected' : '' }}>🇧🇭 Bahrain (+973)</option>
                                    <option value="+974" {{ ($detected_phone_code ?? '+1') == '+974' ? 'selected' : '' }}>🇶🇦 Qatar (+974)</option>
                                    <option value="+975" {{ ($detected_phone_code ?? '+1') == '+975' ? 'selected' : '' }}>🇧🇹 Bhutan (+975)</option>
                                    <option value="+976" {{ ($detected_phone_code ?? '+1') == '+976' ? 'selected' : '' }}>🇲🇳 Mongolia (+976)</option>
                                    <option value="+977" {{ ($detected_phone_code ?? '+1') == '+977' ? 'selected' : '' }}>🇳🇵 Nepal (+977)</option>
                                    <option value="+992" {{ ($detected_phone_code ?? '+1') == '+992' ? 'selected' : '' }}>🇹🇯 Tajikistan (+992)</option>
                                    <option value="+993" {{ ($detected_phone_code ?? '+1') == '+993' ? 'selected' : '' }}>🇹🇲 Turkmenistan (+993)</option>
                                    <option value="+994" {{ ($detected_phone_code ?? '+1') == '+994' ? 'selected' : '' }}>🇦🇿 Azerbaijan (+994)</option>
                                    <option value="+995" {{ ($detected_phone_code ?? '+1') == '+995' ? 'selected' : '' }}>🇬🇪 Georgia (+995)</option>
                                    <option value="+996" {{ ($detected_phone_code ?? '+1') == '+996' ? 'selected' : '' }}>🇰🇬 Kyrgyzstan (+996)</option>
                                    <option value="+998" {{ ($detected_phone_code ?? '+1') == '+998' ? 'selected' : '' }}>🇺🇿 Uzbekistan (+998)</option>
                                </select>
                                <input type="tel" name="phone" id="phoneInput" class="form-input" value="{{ $user->phone_number ?? $user->phone ?? old('phone') }}" required style="flex: 1;">
                            </div>
                            <div id="phoneValidationMessage" style="margin-top: 8px; font-size: 13px; min-height: 20px; color: #64748B; font-weight: 500;"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address <span class="required">*</span></label>
                            <input type="text" name="address" class="form-input" value="{{ $user->street_address ?? old('address') }}" required>
                        </div>

                        @if($user->street_address_2)
                        <div class="form-group">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" name="address_2" class="form-input" value="{{ $user->street_address_2 ?? old('address_2') }}">
                        </div>
                        @endif

                        <!-- Country Selection -->
                        <div class="form-group">
                            <label class="form-label">Country <span class="required">*</span></label>
                            <select name="country" id="countrySelect" class="form-select" required>
                                <option value="">Select Country</option>
                            </select>
                        </div>

                        <!-- State Selection -->
                        <div class="form-group">
                            <label class="form-label">State/Province <span class="required">*</span></label>
                            <select name="state" id="stateSelect" class="form-select" required disabled>
                                <option value="">Select Country First</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <!-- City Selection -->
                            <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <select name="city" id="citySelect" class="form-select" required disabled>
                                    <option value="">Select State First</option>
                                </select>
                            </div>

                            <!-- Zip Code -->
                            <div class="form-group">
                                <label class="form-label">ZIP/Postal Code <span class="required">*</span></label>
                                <input type="text" name="zip_code" class="form-input" value="{{ $user->postcode ?? old('zip_code') }}" required>
                            </div>
                        </div>

                        <!-- Embedded comprehensive country/state/city data -->
                        <script>
                            // Get saved values from Laravel
                            const savedCountry = "{{ $user->country ?? old('country', $detected_country ?? '') }}";
                            const savedState = "{{ $user->state ?? old('state') }}";
                            const savedCity = "{{ $user->city ?? old('city') }}";

                            // Comprehensive embedded data - no external dependencies!
                            const countriesData = [{"name":"Afghanistan","code":"AF","states":[{"name":"Kabul","cities":["Kabul"]},{"name":"Kandahar","cities":["Kandahar"]},{"name":"Herat","cities":["Herat"]}]},{"name":"Argentina","code":"AR","states":[{"name":"Buenos Aires","cities":["Buenos Aires","La Plata","Mar del Plata"]},{"name":"Córdoba","cities":["Córdoba","Villa Carlos Paz"]},{"name":"Santa Fe","cities":["Rosario","Santa Fe"]}]},{"name":"Australia","code":"AU","states":[{"name":"New South Wales","cities":["Sydney","Newcastle","Wollongong"]},{"name":"Victoria","cities":["Melbourne","Geelong","Ballarat"]},{"name":"Queensland","cities":["Brisbane","Gold Coast","Townsville"]},{"name":"Western Australia","cities":["Perth","Fremantle"]},{"name":"South Australia","cities":["Adelaide"]},{"name":"Tasmania","cities":["Hobart","Launceston"]}]},{"name":"Austria","code":"AT","states":[{"name":"Vienna","cities":["Vienna"]},{"name":"Tyrol","cities":["Innsbruck"]},{"name":"Upper Austria","cities":["Linz"]}]},{"name":"Bangladesh","code":"BD","states":[{"name":"Dhaka","cities":["Dhaka","Narayanganj","Gazipur"]},{"name":"Chittagong","cities":["Chittagong","Cox's Bazar"]},{"name":"Rajshahi","cities":["Rajshahi"]},{"name":"Khulna","cities":["Khulna"]},{"name":"Sylhet","cities":["Sylhet"]}]},{"name":"Belgium","code":"BE","states":[{"name":"Brussels","cities":["Brussels"]},{"name":"Antwerp","cities":["Antwerp"]},{"name":"East Flanders","cities":["Ghent"]}]},{"name":"Brazil","code":"BR","states":[{"name":"São Paulo","cities":["São Paulo","Campinas","Santos"]},{"name":"Rio de Janeiro","cities":["Rio de Janeiro","Niterói"]},{"name":"Minas Gerais","cities":["Belo Horizonte","Uberlândia"]},{"name":"Bahia","cities":["Salvador"]},{"name":"Paraná","cities":["Curitiba","Londrina"]},{"name":"Rio Grande do Sul","cities":["Porto Alegre"]}]},{"name":"Canada","code":"CA","states":[{"name":"Ontario","cities":["Toronto","Ottawa","Mississauga","Hamilton"]},{"name":"Quebec","cities":["Montreal","Quebec City","Laval"]},{"name":"British Columbia","cities":["Vancouver","Surrey","Victoria"]},{"name":"Alberta","cities":["Calgary","Edmonton"]},{"name":"Manitoba","cities":["Winnipeg"]},{"name":"Saskatchewan","cities":["Saskatoon","Regina"]}]},{"name":"Chile","code":"CL","states":[{"name":"Santiago Metropolitan","cities":["Santiago"]},{"name":"Valparaíso","cities":["Valparaíso","Viña del Mar"]},{"name":"Biobío","cities":["Concepción"]}]},{"name":"China","code":"CN","states":[{"name":"Beijing","cities":["Beijing"]},{"name":"Shanghai","cities":["Shanghai"]},{"name":"Guangdong","cities":["Guangzhou","Shenzhen","Dongguan"]},{"name":"Shandong","cities":["Jinan","Qingdao"]},{"name":"Jiangsu","cities":["Nanjing","Suzhou"]},{"name":"Sichuan","cities":["Chengdu"]},{"name":"Zhejiang","cities":["Hangzhou","Ningbo"]}]},{"name":"Colombia","code":"CO","states":[{"name":"Bogotá","cities":["Bogotá"]},{"name":"Antioquia","cities":["Medellín"]},{"name":"Valle del Cauca","cities":["Cali"]},{"name":"Atlántico","cities":["Barranquilla"]}]},{"name":"Czech Republic","code":"CZ","states":[{"name":"Prague","cities":["Prague"]},{"name":"South Moravian","cities":["Brno"]},{"name":"Moravian-Silesian","cities":["Ostrava"]}]},{"name":"Denmark","code":"DK","states":[{"name":"Capital Region","cities":["Copenhagen"]},{"name":"Central Denmark","cities":["Aarhus"]},{"name":"Southern Denmark","cities":["Odense"]}]},{"name":"Egypt","code":"EG","states":[{"name":"Cairo","cities":["Cairo","Giza"]},{"name":"Alexandria","cities":["Alexandria"]},{"name":"Giza","cities":["Giza"]},{"name":"Qalyubia","cities":["Banha"]},{"name":"Sharqia","cities":["Zagazig"]}]},{"name":"Finland","code":"FI","states":[{"name":"Uusimaa","cities":["Helsinki","Espoo","Vantaa"]},{"name":"Pirkanmaa","cities":["Tampere"]},{"name":"Southwest Finland","cities":["Turku"]}]},{"name":"France","code":"FR","states":[{"name":"Île-de-France","cities":["Paris","Boulogne-Billancourt"]},{"name":"Provence-Alpes-Côte d'Azur","cities":["Marseille","Nice","Toulon"]},{"name":"Auvergne-Rhône-Alpes","cities":["Lyon","Grenoble"]},{"name":"Nouvelle-Aquitaine","cities":["Bordeaux"]},{"name":"Occitanie","cities":["Toulouse","Montpellier"]},{"name":"Hauts-de-France","cities":["Lille"]}]},{"name":"Germany","code":"DE","states":[{"name":"Bavaria","cities":["Munich","Nuremberg","Augsburg"]},{"name":"North Rhine-Westphalia","cities":["Cologne","Düsseldorf","Dortmund"]},{"name":"Baden-Württemberg","cities":["Stuttgart","Mannheim"]},{"name":"Berlin","cities":["Berlin"]},{"name":"Hamburg","cities":["Hamburg"]},{"name":"Hesse","cities":["Frankfurt","Wiesbaden"]}]},{"name":"Greece","code":"GR","states":[{"name":"Attica","cities":["Athens","Piraeus"]},{"name":"Central Macedonia","cities":["Thessaloniki"]},{"name":"Crete","cities":["Heraklion"]}]},{"name":"Hungary","code":"HU","states":[{"name":"Budapest","cities":["Budapest"]},{"name":"Pest","cities":["Érd"]},{"name":"Borsod-Abaúj-Zemplén","cities":["Miskolc"]}]},{"name":"India","code":"IN","states":[{"name":"Maharashtra","cities":["Mumbai","Pune","Nagpur"]},{"name":"Karnataka","cities":["Bangalore","Mysore"]},{"name":"Tamil Nadu","cities":["Chennai","Coimbatore"]},{"name":"West Bengal","cities":["Kolkata"]},{"name":"Gujarat","cities":["Ahmedabad","Surat"]},{"name":"Delhi","cities":["New Delhi","Delhi"]},{"name":"Uttar Pradesh","cities":["Lucknow","Kanpur"]},{"name":"Rajasthan","cities":["Jaipur","Jodhpur"]},{"name":"Kerala","cities":["Thiruvananthapuram","Kochi"]},{"name":"Punjab","cities":["Chandigarh","Ludhiana"]}]},{"name":"Indonesia","code":"ID","states":[{"name":"Jakarta","cities":["Jakarta"]},{"name":"West Java","cities":["Bandung"]},{"name":"East Java","cities":["Surabaya"]},{"name":"Central Java","cities":["Semarang"]},{"name":"Bali","cities":["Denpasar"]}]},{"name":"Iran","code":"IR","states":[{"name":"Tehran","cities":["Tehran"]},{"name":"Khorasan Razavi","cities":["Mashhad"]},{"name":"Isfahan","cities":["Isfahan"]},{"name":"Fars","cities":["Shiraz"]}]},{"name":"Iraq","code":"IQ","states":[{"name":"Baghdad","cities":["Baghdad"]},{"name":"Basra","cities":["Basra"]},{"name":"Nineveh","cities":["Mosul"]},{"name":"Erbil","cities":["Erbil"]}]},{"name":"Ireland","code":"IE","states":[{"name":"Dublin","cities":["Dublin"]},{"name":"Cork","cities":["Cork"]},{"name":"Galway","cities":["Galway"]},{"name":"Limerick","cities":["Limerick"]}]},{"name":"Israel","code":"IL","states":[{"name":"Tel Aviv","cities":["Tel Aviv"]},{"name":"Jerusalem","cities":["Jerusalem"]},{"name":"Haifa","cities":["Haifa"]},{"name":"Central","cities":["Rishon LeZion"]}]},{"name":"Italy","code":"IT","states":[{"name":"Lazio","cities":["Rome","Latina"]},{"name":"Lombardy","cities":["Milan","Brescia"]},{"name":"Campania","cities":["Naples","Salerno"]},{"name":"Sicily","cities":["Palermo","Catania"]},{"name":"Piedmont","cities":["Turin"]},{"name":"Veneto","cities":["Venice","Verona"]}]},{"name":"Japan","code":"JP","states":[{"name":"Tokyo","cities":["Tokyo"]},{"name":"Osaka","cities":["Osaka"]},{"name":"Kanagawa","cities":["Yokohama"]},{"name":"Aichi","cities":["Nagoya"]},{"name":"Hokkaido","cities":["Sapporo"]},{"name":"Fukuoka","cities":["Fukuoka"]}]},{"name":"Kenya","code":"KE","states":[{"name":"Nairobi","cities":["Nairobi"]},{"name":"Mombasa","cities":["Mombasa"]},{"name":"Kiambu","cities":["Thika"]},{"name":"Nakuru","cities":["Nakuru"]}]},{"name":"Malaysia","code":"MY","states":[{"name":"Selangor","cities":["Petaling Jaya","Shah Alam"]},{"name":"Johor","cities":["Johor Bahru"]},{"name":"Kuala Lumpur","cities":["Kuala Lumpur"]},{"name":"Penang","cities":["George Town"]},{"name":"Perak","cities":["Ipoh"]},{"name":"Sabah","cities":["Kota Kinabalu"]},{"name":"Sarawak","cities":["Kuching"]}]},{"name":"Mexico","code":"MX","states":[{"name":"Mexico City","cities":["Mexico City"]},{"name":"Jalisco","cities":["Guadalajara"]},{"name":"Nuevo León","cities":["Monterrey"]},{"name":"Puebla","cities":["Puebla"]},{"name":"Guanajuato","cities":["León"]},{"name":"Veracruz","cities":["Veracruz"]}]},{"name":"Morocco","code":"MA","states":[{"name":"Casablanca-Settat","cities":["Casablanca"]},{"name":"Rabat-Salé-Kénitra","cities":["Rabat"]},{"name":"Fès-Meknès","cities":["Fès"]},{"name":"Marrakesh-Safi","cities":["Marrakech"]}]},{"name":"Netherlands","code":"NL","states":[{"name":"North Holland","cities":["Amsterdam","Haarlem"]},{"name":"South Holland","cities":["Rotterdam","The Hague"]},{"name":"North Brabant","cities":["Eindhoven","Tilburg"]},{"name":"Utrecht","cities":["Utrecht"]},{"name":"Gelderland","cities":["Nijmegen"]}]},{"name":"New Zealand","code":"NZ","states":[{"name":"Auckland","cities":["Auckland"]},{"name":"Wellington","cities":["Wellington"]},{"name":"Canterbury","cities":["Christchurch"]},{"name":"Waikato","cities":["Hamilton"]}]},{"name":"Nigeria","code":"NG","states":[{"name":"Lagos","cities":["Lagos","Ikeja"]},{"name":"Kano","cities":["Kano"]},{"name":"Oyo","cities":["Ibadan"]},{"name":"Rivers","cities":["Port Harcourt"]},{"name":"Kaduna","cities":["Kaduna"]},{"name":"Abuja","cities":["Abuja"]}]},{"name":"Norway","code":"NO","states":[{"name":"Oslo","cities":["Oslo"]},{"name":"Viken","cities":["Drammen"]},{"name":"Rogaland","cities":["Stavanger"]},{"name":"Vestland","cities":["Bergen"]}]},{"name":"Pakistan","code":"PK","states":[{"name":"Punjab","cities":["Lahore","Faisalabad","Rawalpindi"]},{"name":"Sindh","cities":["Karachi","Hyderabad"]},{"name":"Khyber Pakhtunkhwa","cities":["Peshawar"]},{"name":"Balochistan","cities":["Quetta"]},{"name":"Islamabad","cities":["Islamabad"]}]},{"name":"Peru","code":"PE","states":[{"name":"Lima","cities":["Lima"]},{"name":"Arequipa","cities":["Arequipa"]},{"name":"La Libertad","cities":["Trujillo"]},{"name":"Cusco","cities":["Cusco"]}]},{"name":"Philippines","code":"PH","states":[{"name":"Metro Manila","cities":["Manila","Quezon City","Makati"]},{"name":"Calabarzon","cities":["Calamba"]},{"name":"Central Luzon","cities":["Angeles"]},{"name":"Central Visayas","cities":["Cebu City"]},{"name":"Davao","cities":["Davao City"]}]},{"name":"Poland","code":"PL","states":[{"name":"Masovian","cities":["Warsaw"]},{"name":"Silesian","cities":["Katowice"]},{"name":"Greater Poland","cities":["Poznań"]},{"name":"Lesser Poland","cities":["Kraków"]},{"name":"Lower Silesian","cities":["Wrocław"]}]},{"name":"Portugal","code":"PT","states":[{"name":"Lisbon","cities":["Lisbon"]},{"name":"Porto","cities":["Porto"]},{"name":"Setúbal","cities":["Almada"]},{"name":"Braga","cities":["Braga"]}]},{"name":"Romania","code":"RO","states":[{"name":"Bucharest","cities":["Bucharest"]},{"name":"Ilfov","cities":["Voluntari"]},{"name":"Cluj","cities":["Cluj-Napoca"]},{"name":"Timiș","cities":["Timișoara"]}]},{"name":"Russia","code":"RU","states":[{"name":"Moscow","cities":["Moscow"]},{"name":"Moscow Oblast","cities":["Balashikha"]},{"name":"Saint Petersburg","cities":["Saint Petersburg"]},{"name":"Krasnodar Krai","cities":["Krasnodar"]},{"name":"Sverdlovsk Oblast","cities":["Yekaterinburg"]},{"name":"Rostov Oblast","cities":["Rostov-on-Don"]}]},{"name":"Saudi Arabia","code":"SA","states":[{"name":"Riyadh","cities":["Riyadh"]},{"name":"Makkah","cities":["Mecca","Jeddah"]},{"name":"Madinah","cities":["Medina"]},{"name":"Eastern Province","cities":["Dammam"]},{"name":"Asir","cities":["Abha"]}]},{"name":"Singapore","code":"SG","states":[{"name":"Central","cities":["Singapore"]},{"name":"East","cities":["Bedok"]},{"name":"North","cities":["Woodlands"]},{"name":"North-East","cities":["Hougang"]},{"name":"West","cities":["Jurong"]}]},{"name":"South Africa","code":"ZA","states":[{"name":"Gauteng","cities":["Johannesburg","Pretoria"]},{"name":"KwaZulu-Natal","cities":["Durban"]},{"name":"Western Cape","cities":["Cape Town"]},{"name":"Eastern Cape","cities":["Port Elizabeth"]}]},{"name":"South Korea","code":"KR","states":[{"name":"Seoul","cities":["Seoul"]},{"name":"Busan","cities":["Busan"]},{"name":"Incheon","cities":["Incheon"]},{"name":"Daegu","cities":["Daegu"]},{"name":"Gyeonggi","cities":["Suwon"]},{"name":"Gangwon","cities":["Chuncheon"]}]},{"name":"Spain","code":"ES","states":[{"name":"Madrid","cities":["Madrid"]},{"name":"Catalonia","cities":["Barcelona"]},{"name":"Andalusia","cities":["Seville","Málaga"]},{"name":"Valencia","cities":["Valencia"]},{"name":"Basque Country","cities":["Bilbao"]}]},{"name":"Sri Lanka","code":"LK","states":[{"name":"Western","cities":["Colombo","Dehiwala-Mount Lavinia","Moratuwa","Negombo","Gampaha","Kalutara"]},{"name":"Central","cities":["Kandy","Matale","Nuwara Eliya"]},{"name":"Southern","cities":["Galle","Matara","Hambantota"]},{"name":"Northern","cities":["Jaffna","Kilinochchi","Mannar"]},{"name":"Eastern","cities":["Trincomalee","Batticaloa","Ampara"]},{"name":"North Western","cities":["Kurunegala","Puttalam"]},{"name":"North Central","cities":["Anuradhapura","Polonnaruwa"]},{"name":"Uva","cities":["Badulla","Monaragala"]},{"name":"Sabaragamuwa","cities":["Ratnapura","Kegalle"]}]},{"name":"Sweden","code":"SE","states":[{"name":"Stockholm","cities":["Stockholm"]},{"name":"Västra Götaland","cities":["Gothenburg"]},{"name":"Skåne","cities":["Malmö"]},{"name":"Uppsala","cities":["Uppsala"]}]},{"name":"Switzerland","code":"CH","states":[{"name":"Zurich","cities":["Zurich"]},{"name":"Bern","cities":["Bern"]},{"name":"Geneva","cities":["Geneva"]},{"name":"Basel-City","cities":["Basel"]}]},{"name":"Taiwan","code":"TW","states":[{"name":"Taipei","cities":["Taipei"]},{"name":"New Taipei","cities":["Banqiao"]},{"name":"Taichung","cities":["Taichung"]},{"name":"Kaohsiung","cities":["Kaohsiung"]},{"name":"Tainan","cities":["Tainan"]}]},{"name":"Thailand","code":"TH","states":[{"name":"Bangkok","cities":["Bangkok"]},{"name":"Chiang Mai","cities":["Chiang Mai"]},{"name":"Nonthaburi","cities":["Nonthaburi"]},{"name":"Chon Buri","cities":["Pattaya"]},{"name":"Khon Kaen","cities":["Khon Kaen"]}]},{"name":"Turkey","code":"TR","states":[{"name":"Istanbul","cities":["Istanbul"]},{"name":"Ankara","cities":["Ankara"]},{"name":"Izmir","cities":["Izmir"]},{"name":"Bursa","cities":["Bursa"]},{"name":"Antalya","cities":["Antalya"]}]},{"name":"Ukraine","code":"UA","states":[{"name":"Kyiv","cities":["Kyiv"]},{"name":"Kharkiv","cities":["Kharkiv"]},{"name":"Odesa","cities":["Odesa"]},{"name":"Dnipropetrovsk","cities":["Dnipro"]},{"name":"Lviv","cities":["Lviv"]}]},{"name":"United Arab Emirates","code":"AE","states":[{"name":"Dubai","cities":["Dubai"]},{"name":"Abu Dhabi","cities":["Abu Dhabi"]},{"name":"Sharjah","cities":["Sharjah"]},{"name":"Ajman","cities":["Ajman"]},{"name":"Ras Al Khaimah","cities":["Ras Al Khaimah"]}]},{"name":"United Kingdom","code":"GB","states":[{"name":"England","cities":["London","Birmingham","Manchester","Liverpool"]},{"name":"Scotland","cities":["Edinburgh","Glasgow"]},{"name":"Wales","cities":["Cardiff","Swansea"]},{"name":"Northern Ireland","cities":["Belfast"]}]},{"name":"United States","code":"US","states":[{"name":"California","cities":["Los Angeles","San Diego","San Jose","San Francisco"]},{"name":"Texas","cities":["Houston","San Antonio","Dallas","Austin"]},{"name":"Florida","cities":["Jacksonville","Miami","Tampa","Orlando"]},{"name":"New York","cities":["New York City","Buffalo","Rochester"]},{"name":"Pennsylvania","cities":["Philadelphia","Pittsburgh"]},{"name":"Illinois","cities":["Chicago","Aurora"]},{"name":"Ohio","cities":["Columbus","Cleveland","Cincinnati"]},{"name":"Georgia","cities":["Atlanta","Augusta"]},{"name":"North Carolina","cities":["Charlotte","Raleigh"]},{"name":"Michigan","cities":["Detroit","Grand Rapids"]}]},{"name":"Venezuela","code":"VE","states":[{"name":"Capital","cities":["Caracas"]},{"name":"Zulia","cities":["Maracaibo"]},{"name":"Carabobo","cities":["Valencia"]},{"name":"Miranda","cities":["Los Teques"]}]},{"name":"Vietnam","code":"VN","states":[{"name":"Hanoi","cities":["Hanoi"]},{"name":"Ho Chi Minh City","cities":["Ho Chi Minh City"]},{"name":"Da Nang","cities":["Da Nang"]},{"name":"Hai Phong","cities":["Hai Phong"]}]}];

                            // Initialize on page load
                            document.addEventListener('DOMContentLoaded', function() {
                                const countrySelect = document.getElementById('countrySelect');
                                const stateSelect = document.getElementById('stateSelect');
                                const citySelect = document.getElementById('citySelect');
                                
                                // Populate countries
                                countriesData.forEach(country => {
                                    const option = document.createElement('option');
                                    option.value = country.name;
                                    option.textContent = country.name;
                                    if (country.name === savedCountry) {
                                        option.selected = true;
                                    }
                                    countrySelect.appendChild(option);
                                });

                                // If country is preselected, load states
                                if (savedCountry) {
                                    loadStates();
                                }

                                // Event listeners
                                countrySelect.addEventListener('change', loadStates);
                                stateSelect.addEventListener('change', loadCities);
                            });

                            function loadStates() {
                                const countrySelect = document.getElementById('countrySelect');
                                const stateSelect = document.getElementById('stateSelect');
                                const citySelect = document.getElementById('citySelect');
                                
                                const selectedCountryName = countrySelect.value;
                                
                                if (!selectedCountryName || !countriesData) {
                                    stateSelect.disabled = true;
                                    citySelect.disabled = true;
                                    return;
                                }

                                // Find selected country data
                                const country = countriesData.find(c => c.name === selectedCountryName);
                                
                                if (!country || !country.states) {
                                    stateSelect.disabled = true;
                                    citySelect.disabled = true;
                                    return;
                                }

                                // Populate states
                                stateSelect.innerHTML = '<option value="">Select State</option>';
                                stateSelect.disabled = false;

                                country.states.forEach(state => {
                                    const option = document.createElement('option');
                                    option.value = state.name;
                                    option.textContent = state.name;
                                    if (state.name === savedState) {
                                        option.selected = true;
                                    }
                                    stateSelect.appendChild(option);
                                });

                                // If state is preselected, load cities
                                if (savedState) {
                                    loadCities();
                                }
                                
                                // Reset city
                                citySelect.innerHTML = '<option value="">Select State First</option>';
                                citySelect.disabled = true;
                            }

                            function loadCities() {
                                const countrySelect = document.getElementById('countrySelect');
                                const stateSelect = document.getElementById('stateSelect');
                                const citySelect = document.getElementById('citySelect');
                                
                                const selectedCountryName = countrySelect.value;
                                const selectedStateName = stateSelect.value;
                                
                                if (!selectedCountryName || !selectedStateName || !countriesData) {
                                    citySelect.disabled = true;
                                    return;
                                }

                                // Find selected country and state
                                const country = countriesData.find(c => c.name === selectedCountryName);
                                if (!country) return;

                                const state = country.states.find(s => s.name === selectedStateName);
                                if (!state || !state.cities) {
                                    citySelect.disabled = true;
                                    return;
                                }

                                // Populate cities
                                citySelect.innerHTML = '<option value="">Select City</option>';
                                citySelect.disabled = false;

                                if (state.cities && state.cities.length > 0) {
                                    state.cities.forEach(city => {
                                        const option = document.createElement('option');
                                        option.value = city;
                                        option.textContent = city;
                                        if (city === savedCity) {
                                            option.selected = true;
                                        }
                                        citySelect.appendChild(option);
                                    });
                                } else {
                                    citySelect.innerHTML = '<option value="">No cities available</option>';
                                }
                            }
                        </script>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Payment Method
                        </div>

                        <!-- Payment Method Selection -->
                        <div class="payment-methods-container">
                            <!-- Credit/Debit Cards -->
                            <div class="payment-option" data-method="card">
                                <input type="radio" name="payment_method" id="payment_card" value="visa" checked>
                                <label for="payment_card" class="payment-option-label">
                                    <div class="payment-option-header">
                                        <div class="payment-option-title">
                                            <div class="payment-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <rect x="1" y="4" width="22" height="16" rx="2" stroke-width="2"/>
                                                    <path d="M1 10h22" stroke-width="2"/>
                                                </svg>
                                            </div>
                                            <span>Credit / Debit Card</span>
                                        </div>
                                        <div class="payment-brands">
                                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='25' viewBox='0 0 40 25'%3E%3Crect width='40' height='25' rx='3' fill='%231A1F71'/%3E%3Ctext x='20' y='16' text-anchor='middle' fill='white' font-size='10' font-weight='bold' font-family='Arial'%3EVISA%3C/text%3E%3C/svg%3E" alt="Visa">
                                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='25' viewBox='0 0 40 25'%3E%3Crect width='40' height='25' rx='3' fill='%23EB001B'/%3E%3Ccircle cx='15' cy='12.5' r='8' fill='%23FF5F00'/%3E%3Ccircle cx='25' cy='12.5' r='8' fill='%23F79E1B'/%3E%3C/svg%3E" alt="Mastercard">
                                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='25' viewBox='0 0 40 25'%3E%3Crect width='40' height='25' rx='3' fill='%23006FCF'/%3E%3Ctext x='20' y='15' text-anchor='middle' fill='white' font-size='8' font-weight='bold' font-family='Arial'%3EAMEX%3C/text%3E%3C/svg%3E" alt="Amex">
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <!-- PayPal -->
                            <div class="payment-option" data-method="paypal">
                                <input type="radio" name="payment_method" id="payment_paypal" value="paypal">
                                <label for="payment_paypal" class="payment-option-label">
                                    <div class="payment-option-header">
                                        <div class="payment-option-title">
                                            <div class="payment-icon paypal-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M20.067 8.478c.492.88.556 2.014.3 3.327-.74 3.806-3.276 5.12-6.514 5.12h-.5a.805.805 0 00-.794.68l-.04.22-.63 3.993-.028.15a.804.804 0 01-.794.679H7.72a.483.483 0 01-.477-.558L9.22 7.58a.975.975 0 01.963-.823h4.194c1.337 0 2.358.276 3.053.843.36.293.622.65.79 1.064"/>
                                                </svg>
                                            </div>
                                            <span>PayPal</span>
                                        </div>
                                        <div class="payment-secure-badge">Secure</div>
                                    </div>
                                </label>
                            </div>

                            <!-- Bitcoin -->
                            <div class="payment-option" data-method="bitcoin">
                                <input type="radio" name="payment_method" id="payment_bitcoin" value="bitcoin">
                                <label for="payment_bitcoin" class="payment-option-label">
                                    <div class="payment-option-header">
                                        <div class="payment-option-title">
                                            <div class="payment-icon bitcoin-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.562 9.75c.046-.563-.344-1.188-1.031-1.313l.422-1.688-1.031-.234-.422 1.688c-.328-.094-.656-.188-.938-.234l.047-.188.375-1.5-1.031-.235-.422 1.688-.75-.187-.047-.188-1.406-.375-.281 1.125s.75.188.75.188c.422.093.516.422.5.703l-1.219 4.875c-.062.156-.234.375-.562.281 0 0-.75-.188-.75-.188l-.516 1.219 1.313.328.328.094.797.188-.422 1.687 1.031.235.422-1.688c.328.094.656.188.984.234l-.422 1.688 1.031.234.422-1.688c1.594.281 2.766.141 3.235-1.125.375-.984.016-1.594-.703-1.969.5-.094.891-.406.984-1.031zm-1.734 2.438c-.281 1.125-2.203.516-2.828.375l.5-2.016c.625.157 2.625.469 2.328 1.641zm.281-2.437c-.25 1.031-1.781.516-2.281.375l.469-1.875c.5.141 2.109.391 1.812 1.5z"/>
                                                </svg>
                                            </div>
                                            <span>Bitcoin</span>
                                        </div>
                                        <div class="payment-secure-badge">Crypto</div>
                                    </div>
                                </label>
                            </div>

                            <!-- My Wallet -->
                            <div class="payment-option" data-method="wallet">
                                <input type="radio" name="payment_method" id="payment_wallet" value="wallet">
                                <label for="payment_wallet" class="payment-option-label">
                                    <div class="payment-option-header">
                                        <div class="payment-option-title">
                                            <div class="payment-icon wallet-icon">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path d="M21 12h-5a2 2 0 00-2 2v0a2 2 0 002 2h5V5H5a2 2 0 00-2 2v10a2 2 0 002 2h16v-5z" stroke-width="2" stroke-linecap="round"/>
                                                    <circle cx="17" cy="14" r="1" fill="currentColor"/>
                                                </svg>
                                            </div>
                                            <span>My Wallet</span>
                                        </div>
                                        @auth
                                            <div class="wallet-balance-badge">
                                                ${{ number_format(auth()->user()->wallet->current_balance ?? 0, 2) }}
                                            </div>
                                        @endauth
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Card Details Form -->
                        <div id="cardDetailsForm" class="payment-details-section">
                            <div class="form-group">
                                <label class="form-label">Card Number <span class="required">*</span></label>
                                <input type="text" id="cardNumber" name="card_number" class="form-input" placeholder="1234 5678 9012 3456" maxlength="19">
                                <div id="cardTypeIndicator" class="card-type-hint"></div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Expiry Date <span class="required">*</span></label>
                                    <input type="text" id="expiryDate" name="expiry_date" class="form-input" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">CVV <span class="required">*</span></label>
                                    <input type="text" id="cvv" name="cvv" class="form-input" placeholder="123" maxlength="4">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Cardholder Name <span class="required">*</span></label>
                                <input type="text" name="cardholder_name" class="form-input" placeholder="John Doe">
                            </div>
                        </div>

                        <!-- Wallet Balance Message -->
                        <div id="walletBalanceMessage" class="payment-details-section" style="display: none;">
                            @auth
                                @if((auth()->user()->wallet->current_balance ?? 0) >= $total)
                                    <div class="balance-alert balance-success">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <strong>Sufficient Balance</strong>
                                            <p>Your wallet has ${{ number_format(auth()->user()->wallet->current_balance, 2) }} available</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="balance-alert balance-warning">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <strong>Insufficient Balance</strong>
                                            <p>Required: ${{ number_format($total, 2) }} | Available: ${{ number_format(auth()->user()->wallet->current_balance ?? 0, 2) }}</p>
                                            <a href="{{ route('user.billing') }}" class="btn-topup">Top Up Wallet →</a>
                                        </div>
                                    </div>
                                @endif
                            @endauth
                        </div>

                        <div class="security-badge">
                            <svg fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"></path>
                            </svg>
                            <span>Your payment information is secure and encrypted</span>
                        </div>

                        <style>
                            .payment-methods-container {
                                display: flex;
                                flex-direction: column;
                                gap: 12px;
                                margin-bottom: 24px;
                            }

                            .payment-option {
                                position: relative;
                            }

                            .payment-option input[type="radio"] {
                                position: absolute;
                                opacity: 0;
                                pointer-events: none;
                            }

                            .payment-option-label {
                                display: block;
                                padding: 16px 18px;
                                border: 1px solid #E2E8F0;
                                border-radius: 8px;
                                background: white;
                                cursor: pointer;
                                transition: all 0.2s ease;
                            }

                            .payment-option-label:hover {
                                border-color: #5B7FFF;
                                background: #F7FAFF;
                            }

                            .payment-option input:checked + .payment-option-label {
                                border-color: #5B7FFF;
                                background: #F0F4FF;
                                box-shadow: 0 0 0 3px rgba(91, 127, 255, 0.08);
                            }

                            .payment-option-header {
                                display: flex;
                                align-items: center;
                                justify-content: space-between;
                            }

                            .payment-option-title {
                                display: flex;
                                align-items: center;
                                gap: 12px;
                                font-weight: 500;
                                color: #1A202C;
                                font-size: 14px;
                            }

                            .payment-icon {
                                width: 36px;
                                height: 36px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                background: #F8FAFC;
                                border-radius: 6px;
                                color: #64748B;
                            }

                            .paypal-icon {
                                background: #FFF4E5;
                                color: #003087;
                            }

                            .bitcoin-icon {
                                background: #FFF7ED;
                                color: #F7931A;
                            }

                            .wallet-icon {
                                background: #ECFDF5;
                                color: #10B981;
                            }

                            .payment-brands {
                                display: flex;
                                gap: 6px;
                                align-items: center;
                            }

                            .payment-brands img {
                                height: 22px;
                                border-radius: 3px;
                                opacity: 0.9;
                            }

                            .payment-secure-badge {
                                font-size: 11px;
                                font-weight: 600;
                                color: #10B981;
                                background: #D1FAE5;
                                padding: 4px 10px;
                                border-radius: 10px;
                            }

                            .wallet-balance-badge {
                                font-size: 13px;
                                font-weight: 600;
                                color: #10B981;
                                background: #D1FAE5;
                                padding: 5px 12px;
                                border-radius: 10px;
                            }

                            .payment-details-section {
                                margin-top: 20px;
                                padding-top: 20px;
                                border-top: 1px solid #E2E8F0;
                            }

                            .card-type-hint {
                                margin-top: 6px;
                                font-size: 12px;
                                color: #64748B;
                                min-height: 18px;
                            }

                            .balance-alert {
                                display: flex;
                                gap: 12px;
                                padding: 14px;
                                border-radius: 8px;
                                align-items: flex-start;
                            }

                            .balance-alert svg {
                                flex-shrink: 0;
                                margin-top: 2px;
                            }

                            .balance-alert strong {
                                display: block;
                                font-size: 13px;
                                margin-bottom: 4px;
                            }

                            .balance-alert p {
                                font-size: 12px;
                                margin: 0;
                            }

                            .balance-success {
                                background: #ECFDF5;
                                color: #065F46;
                                border: 1px solid #A7F3D0;
                            }

                            .balance-warning {
                                background: #FEF3C7;
                                color: #92400E;
                                border: 1px solid #FCD34D;
                            }

                            .btn-topup {
                                display: inline-block;
                                margin-top: 8px;
                                color: #5B7FFF;
                                font-weight: 600;
                                font-size: 12px;
                                text-decoration: none;
                            }

                            .btn-topup:hover {
                                text-decoration: underline;
                            }

                            @media (max-width: 640px) {
                                .payment-option-header {
                                    flex-direction: column;
                                    align-items: flex-start;
                                    gap: 12px;
                                }
                            }
                        </style>

                        <script>
                            // Payment method selection
                            document.querySelectorAll('.payment-option').forEach(option => {
                                option.addEventListener('click', function() {
                                    const radio = this.querySelector('input[type="radio"]');
                                    radio.checked = true;
                                    
                                    const method = this.dataset.method;
                                    const cardForm = document.getElementById('cardDetailsForm');
                                    const walletMessage = document.getElementById('walletBalanceMessage');
                                    
                                    // Show/hide appropriate section
                                    if (method === 'card') {
                                        cardForm.style.display = 'block';
                                        walletMessage.style.display = 'none';
                                    } else if (method === 'wallet') {
                                        cardForm.style.display = 'none';
                                        walletMessage.style.display = 'block';
                                    } else {
                                        cardForm.style.display = 'none';
                                        walletMessage.style.display = 'none';
                                    }
                                });
                            });

                            // Card number formatting
                            const cardNumberInput = document.getElementById('cardNumber');
                            const cardTypeIndicator = document.getElementById('cardTypeIndicator');
                            
                            if (cardNumberInput) {
                                cardNumberInput.addEventListener('input', function(e) {
                                    let value = e.target.value.replace(/\s/g, '');
                                    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                                    e.target.value = formattedValue;

                                    const cleanNumber = value.replace(/\D/g, '');
                                    let cardType = '';
                                    
                                    if (cleanNumber.startsWith('4')) {
                                        cardType = 'Visa';
                                    } else if (cleanNumber.startsWith('5')) {
                                        cardType = 'Mastercard';
                                    } else if (cleanNumber.startsWith('3')) {
                                        cardType = 'American Express';
                                    }
                                    
                                    cardTypeIndicator.textContent = cardType ? `Card type: ${cardType}` : '';
                                });
                            }

                            // Expiry date formatting
                            const expiryInput = document.getElementById('expiryDate');
                            if (expiryInput) {
                                expiryInput.addEventListener('input', function(e) {
                                    let value = e.target.value.replace(/\D/g, '');
                                    if (value.length >= 2) {
                                        value = value.slice(0, 2) + '/' + value.slice(2, 4);
                                    }
                                    e.target.value = value;
                                });
                            }

                            // CVV - numbers only
                            const cvvInput = document.getElementById('cvv');
                            if (cvvInput) {
                                cvvInput.addEventListener('input', function(e) {
                                    e.target.value = e.target.value.replace(/\D/g, '');
                                });
                            }

                            // Form validation before submit
                            const checkoutForm = document.querySelector('form');
                            if (checkoutForm) {
                                checkoutForm.addEventListener('submit', function(e) {
                                    const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
                                    
                                    if (!selectedMethod) {
                                        e.preventDefault();
                                        alert('Please select a payment method');
                                        return false;
                                    }

                                    const method = selectedMethod.value;
                                    
                                    // For card payments, validate card fields
                                    if (method === 'visa') {
                                        const cardNumber = document.getElementById('cardNumber');
                                        const expiryDate = document.getElementById('expiryDate');
                                        const cvv = document.getElementById('cvv');
                                        const cardholderName = document.querySelector('input[name="cardholder_name"]');
                                        
                                        if (!cardNumber || !cardNumber.value.trim()) {
                                            e.preventDefault();
                                            alert('Please enter card number');
                                            cardNumber.focus();
                                            return false;
                                        }
                                        
                                        if (!expiryDate || !expiryDate.value.trim()) {
                                            e.preventDefault();
                                            alert('Please enter expiry date');
                                            expiryDate.focus();
                                            return false;
                                        }
                                        
                                        if (!cvv || !cvv.value.trim()) {
                                            e.preventDefault();
                                            alert('Please enter CVV');
                                            cvv.focus();
                                            return false;
                                        }
                                        
                                        if (!cardholderName || !cardholderName.value.trim()) {
                                            e.preventDefault();
                                            alert('Please enter cardholder name');
                                            cardholderName.focus();
                                            return false;
                                        }
                                    }
                                    
                                    // Allow form to submit
                                    return true;
                                });
                            }
                        </script>
                    </div>

                    <!-- Special Notes -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Special Notes (Optional)
                        </div>

                        <div class="form-group">
                            <textarea name="notes" class="form-textarea" placeholder="Add any special instructions or notes about your order...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="order-summary">
                    <div class="summary-box">
                        <div class="summary-title">
                            <svg class="summary-icon" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Order Summary
                        </div>

                        <div class="summary-items">
                            <div class="summary-header">
                                <span class="summary-header-label">Items in Cart</span>
                                <span class="summary-header-label">{{ $count }}</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label">Domain Registration</span>
                                <span class="summary-value">${{ number_format($subtotal, 2) }}</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label">ICANN Fees</span>
                                <span class="summary-value">${{ number_format($icannFees, 2) }}</span>
                            </div>

                            @if($totalHosting > 0)
                            <div class="summary-row">
                                <span class="summary-label">Hosting</span>
                                <span class="summary-value">${{ number_format($totalHosting, 2) }}</span>
                            </div>
                            @endif

                            <div class="summary-divider"></div>

                            <div class="summary-total">
                                <span class="total-label">Total</span>
                                <span class="total-value">${{ number_format($total, 2) }}</span>
                            </div>

                            <p class="summary-note">* Prices shown include ICANN fees. Additional taxes may apply at checkout.</p>
                        </div>

                        <button type="submit" class="checkout-btn">
                            Complete Order
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <a href="{{ route('cart') }}" class="btn-customize-cart">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Customize Cart
                    </a>
                </div>
        </form>
    </div>

    @include('components.footer')

    <script>
        // Payment method toggle
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
                this.querySelector('input[type="radio"]').checked = true;

                // Show/hide card details based on payment method
                const cardDetails = document.getElementById('cardDetails');
                if (this.querySelector('input').value === 'credit_card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });

        // Card number formatting
        const cardNumberInput = document.querySelector('input[name="card_number"]');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formattedValue;
            });
        }

        // Expiry date formatting
        const expiryInput = document.querySelector('input[name="expiry_date"]');
        if (expiryInput) {
            expiryInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.slice(0, 2) + '/' + value.slice(2, 4);
                }
                e.target.value = value;
            });
        }

        // Form submission - direct submit without animation
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('.btn-place-order');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            // Allow form to submit normally
            // The form will be processed by the server and redirect to success page
        });

        // Phone number validation based on country code
        const phoneInput = document.getElementById('phoneInput');
        const countryCodeSelect = document.getElementById('countryCodeSelect');
        const phoneValidationMessage = document.getElementById('phoneValidationMessage');

        // Debug: Check if elements are found
        console.log('Phone validation elements:', {
            phoneInput: phoneInput ? 'Found' : 'Not found',
            countryCodeSelect: countryCodeSelect ? 'Found' : 'Not found',
            phoneValidationMessage: phoneValidationMessage ? 'Found' : 'Not found'
        });

        // Phone validation rules for different countries
        const phoneValidationRules = {
            '+1': { length: 10, name: 'US/Canada' },
            '+7': { length: 10, name: 'Russia' },
            '+20': { length: 10, name: 'Egypt' },
            '+27': { length: 9, name: 'South Africa' },
            '+30': { length: 10, name: 'Greece' },
            '+31': { length: 9, name: 'Netherlands' },
            '+32': { length: 9, name: 'Belgium' },
            '+33': { length: 9, name: 'France' },
            '+34': { length: 9, name: 'Spain' },
            '+36': { length: 9, name: 'Hungary' },
            '+39': { length: 10, name: 'Italy' },
            '+40': { length: 10, name: 'Romania' },
            '+41': { length: 9, name: 'Switzerland' },
            '+43': { length: 10, name: 'Austria' },
            '+44': { length: 10, name: 'UK' },
            '+45': { length: 8, name: 'Denmark' },
            '+46': { length: 9, name: 'Sweden' },
            '+47': { length: 8, name: 'Norway' },
            '+48': { length: 9, name: 'Poland' },
            '+49': { length: 10, name: 'Germany' },
            '+51': { length: 9, name: 'Peru' },
            '+52': { length: 10, name: 'Mexico' },
            '+53': { length: 8, name: 'Cuba' },
            '+54': { length: 10, name: 'Argentina' },
            '+55': { length: 11, name: 'Brazil' },
            '+56': { length: 9, name: 'Chile' },
            '+57': { length: 10, name: 'Colombia' },
            '+58': { length: 10, name: 'Venezuela' },
            '+60': { length: 9, name: 'Malaysia' },
            '+61': { length: 9, name: 'Australia' },
            '+62': { length: 10, name: 'Indonesia' },
            '+63': { length: 10, name: 'Philippines' },
            '+64': { length: 9, name: 'New Zealand' },
            '+65': { length: 8, name: 'Singapore' },
            '+66': { length: 9, name: 'Thailand' },
            '+81': { length: 10, name: 'Japan' },
            '+82': { length: 10, name: 'South Korea' },
            '+84': { length: 9, name: 'Vietnam' },
            '+86': { length: 11, name: 'China' },
            '+90': { length: 10, name: 'Turkey' },
            '+91': { length: 10, name: 'India' },
            '+92': { length: 10, name: 'Pakistan' },
            '+93': { length: 9, name: 'Afghanistan' },
            '+94': { length: 9, name: 'Sri Lanka' },
            '+95': { length: 9, name: 'Myanmar' },
            '+98': { length: 10, name: 'Iran' },
            '+212': { length: 9, name: 'Morocco' },
            '+213': { length: 9, name: 'Algeria' },
            '+216': { length: 8, name: 'Tunisia' },
            '+218': { length: 10, name: 'Libya' },
            '+220': { length: 7, name: 'Gambia' },
            '+221': { length: 9, name: 'Senegal' },
            '+233': { length: 9, name: 'Ghana' },
            '+234': { length: 10, name: 'Nigeria' },
            '+249': { length: 9, name: 'Sudan' },
            '+250': { length: 9, name: 'Rwanda' },
            '+251': { length: 9, name: 'Ethiopia' },
            '+254': { length: 9, name: 'Kenya' },
            '+255': { length: 9, name: 'Tanzania' },
            '+256': { length: 9, name: 'Uganda' },
            '+260': { length: 9, name: 'Zambia' },
            '+263': { length: 9, name: 'Zimbabwe' },
            '+351': { length: 9, name: 'Portugal' },
            '+352': { length: 9, name: 'Luxembourg' },
            '+353': { length: 9, name: 'Ireland' },
            '+354': { length: 7, name: 'Iceland' },
            '+355': { length: 9, name: 'Albania' },
            '+357': { length: 8, name: 'Cyprus' },
            '+358': { length: 9, name: 'Finland' },
            '+359': { length: 9, name: 'Bulgaria' },
            '+370': { length: 8, name: 'Lithuania' },
            '+371': { length: 8, name: 'Latvia' },
            '+372': { length: 8, name: 'Estonia' },
            '+373': { length: 8, name: 'Moldova' },
            '+374': { length: 8, name: 'Armenia' },
            '+375': { length: 9, name: 'Belarus' },
            '+376': { length: 6, name: 'Andorra' },
            '+377': { length: 8, name: 'Monaco' },
            '+380': { length: 9, name: 'Ukraine' },
            '+381': { length: 9, name: 'Serbia' },
            '+385': { length: 9, name: 'Croatia' },
            '+386': { length: 8, name: 'Slovenia' },
            '+387': { length: 8, name: 'Bosnia' },
            '+420': { length: 9, name: 'Czech Rep' },
            '+421': { length: 9, name: 'Slovakia' },
            '+501': { length: 7, name: 'Belize' },
            '+502': { length: 8, name: 'Guatemala' },
            '+503': { length: 8, name: 'El Salvador' },
            '+504': { length: 8, name: 'Honduras' },
            '+505': { length: 8, name: 'Nicaragua' },
            '+506': { length: 8, name: 'Costa Rica' },
            '+507': { length: 8, name: 'Panama' },
            '+591': { length: 8, name: 'Bolivia' },
            '+593': { length: 9, name: 'Ecuador' },
            '+595': { length: 9, name: 'Paraguay' },
            '+598': { length: 8, name: 'Uruguay' },
            '+852': { length: 8, name: 'Hong Kong' },
            '+853': { length: 8, name: 'Macau' },
            '+855': { length: 9, name: 'Cambodia' },
            '+856': { length: 9, name: 'Laos' },
            '+880': { length: 10, name: 'Bangladesh' },
            '+886': { length: 9, name: 'Taiwan' },
            '+960': { length: 7, name: 'Maldives' },
            '+961': { length: 8, name: 'Lebanon' },
            '+962': { length: 9, name: 'Jordan' },
            '+963': { length: 9, name: 'Syria' },
            '+964': { length: 10, name: 'Iraq' },
            '+965': { length: 8, name: 'Kuwait' },
            '+966': { length: 9, name: 'Saudi Arabia' },
            '+967': { length: 9, name: 'Yemen' },
            '+968': { length: 8, name: 'Oman' },
            '+971': { length: 9, name: 'UAE' },
            '+972': { length: 9, name: 'Israel' },
            '+973': { length: 8, name: 'Bahrain' },
            '+974': { length: 8, name: 'Qatar' },
            '+975': { length: 8, name: 'Bhutan' },
            '+976': { length: 8, name: 'Mongolia' },
            '+977': { length: 10, name: 'Nepal' },
            '+992': { length: 9, name: 'Tajikistan' },
            '+993': { length: 8, name: 'Turkmenistan' },
            '+994': { length: 9, name: 'Azerbaijan' },
            '+995': { length: 9, name: 'Georgia' },
            '+996': { length: 9, name: 'Kyrgyzstan' },
            '+998': { length: 9, name: 'Uzbekistan' }
        };

        function validatePhoneNumber() {
            if (!phoneInput || !countryCodeSelect || !phoneValidationMessage) {
                return true;
            }

            const countryCode = countryCodeSelect.value;
            const phoneNumber = phoneInput.value.replace(/\D/g, ''); // Remove non-digits
            const rule = phoneValidationRules[countryCode];

            if (!rule) {
                phoneValidationMessage.textContent = '';
                phoneValidationMessage.style.color = '#64748B';
                phoneValidationMessage.style.fontWeight = '400';
                return true;
            }

            if (phoneNumber.length === 0) {
                phoneValidationMessage.textContent = `Enter ${rule.length} digits for ${rule.name}`;
                phoneValidationMessage.style.color = '#64748B';
                phoneValidationMessage.style.fontWeight = '400';
                return false;
            } else if (phoneNumber.length < rule.length) {
                phoneValidationMessage.textContent = `${phoneNumber.length}/${rule.length} digits - Need ${rule.length - phoneNumber.length} more`;
                phoneValidationMessage.style.color = '#F59E0B';
                phoneValidationMessage.style.fontWeight = '500';
                return false;
            } else if (phoneNumber.length === rule.length) {
                phoneValidationMessage.textContent = '✓ Valid phone number';
                phoneValidationMessage.style.color = '#10B981';
                phoneValidationMessage.style.fontWeight = '600';
                return true;
            } else {
                phoneValidationMessage.textContent = `Too many digits - ${rule.name} numbers should be ${rule.length} digits`;
                phoneValidationMessage.style.color = '#EF4444';
                phoneValidationMessage.style.fontWeight = '500';
                return false;
            }
        }

        // Validate on input - with immediate execution
        if (phoneInput && countryCodeSelect && phoneValidationMessage) {
            console.log('Setting up phone validation...');
            
            // Add event listeners
            phoneInput.addEventListener('input', function() {
                console.log('Phone input changed');
                validatePhoneNumber();
            });
            
            phoneInput.addEventListener('keyup', function() {
                validatePhoneNumber();
            });
            
            countryCodeSelect.addEventListener('change', function() {
                console.log('Country code changed to:', countryCodeSelect.value);
                validatePhoneNumber();
            });
            
            // Run validation immediately on page load
            console.log('Running initial validation...');
            validatePhoneNumber();
        } else {
            console.error('Phone validation setup failed - missing elements');
        }
    </script>
</body>
</html>
