<style>
    .site-header {
        background: white;
        padding: 15px 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .header-container {
        max-width: 1390px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-logo {
        display: flex;
        align-items: center;
        margin-right: 40px;
    }

    .header-logo img {
        height: 40px;
        width: auto;
    }

    .header-left {
        display: flex;
        align-items: center;
        flex: 1;
    }

    .header-nav {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        color: #2d3748;
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: color 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        padding: 10px 0;
    }

    .nav-link:hover {
        color: #ffa41f;
    }

    .nav-link svg {
        width: 12px;
        height: 12px;
        transition: transform 0.3s ease;
    }

    .nav-item:hover .nav-link svg {
        transform: rotate(180deg);
    }

    /* Dropdown Styles */
    .dropdown-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        padding: 30px;
        min-width: 950px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        z-index: 1000;
        margin-top: 10px;
    }

    .nav-item:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 40px;
    }

    .dropdown-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .dropdown-item {
        display: flex;
        gap: 15px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        transform: translateX(3px);
    }

    .dropdown-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dropdown-icon svg {
        width: 40px;
        height: 40px;
        color: #2d3748;
    }

    .dropdown-content {
        flex: 1;
    }

    .dropdown-title {
        font-size: 14px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 5px;
    }

    .dropdown-description {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 5px;
    }

    .dropdown-link {
        color: #00bcd4;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .dropdown-link:hover {
        color: #0097a7;
    }

    .dropdown-link svg {
        width: 14px;
        height: 14px;
    }

    /* Simple dropdown items (no icon) */
    .dropdown-item-simple {
        display: block;
        text-decoration: none;
        margin-bottom: 15px;
    }

    .dropdown-item-simple:hover .dropdown-title {
        color: #ffa41f;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .header-actions a {
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: color 0.3s ease;
    }

    .header-actions a:hover {
        color: #2d3748;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .header-action-btn {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .header-action-btn:hover {
        background: rgba(255, 164, 31, 0.1);
        color: #ffa41f;
    }

    .header-action-btn svg {
        width: 22px;
        height: 22px;
    }

    /* Cart Badge */
    .cart-badge {
        position: absolute;
        top: -2px;
        right: -2px;
        background: #ef4444;
        color: white;
        font-size: 11px;
        font-weight: 700;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    /* Account Dropdown */
    .account-dropdown {
        position: relative;
    }

    .account-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        padding: 8px;
        min-width: 180px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .account-dropdown:hover .account-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .account-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #2d3748;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .account-menu a:hover {
        background: #f8f9fa;
        color: #ffa41f;
    }

    .account-menu a svg {
        width: 18px;
        height: 18px;
    }

    .account-menu-divider {
        height: 1px;
        background: #e5e7eb;
        margin: 8px 0;
    }

    /* User Profile Section in Dropdown */
    .account-user-info {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 8px;
    }

    .account-user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .account-user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 18px;
        flex-shrink: 0;
    }

    .account-user-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .account-user-details {
        flex: 1;
        min-width: 0;
    }

    .account-user-name {
        font-size: 14px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .account-user-email {
        font-size: 12px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Language/Currency Dropdown */
    .language-dropdown {
        position: relative;
    }

    .language-menu {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        padding: 8px;
        width: 255px;
        max-height: 400px;
        overflow-y: auto;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .language-menu::-webkit-scrollbar {
        width: 6px;
    }

    .language-menu::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .language-menu::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }

    .language-menu::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }

    .language-dropdown:hover .language-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .language-menu a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        color: #2d3748;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .language-menu a:hover {
        background: #f8f9fa;
        color: #ffa41f;
    }

    .language-menu a.active {
        background: rgba(255, 164, 31, 0.1);
        color: #ffa41f;
    }

    .language-flag {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }


</style>

<header class="site-header">
    <div class="header-container">
        <div class="header-left">
            <div class="header-logo">
                <a href="/">
                    <img src="{{ asset('images/wizname-logo.png') }}" alt="WizName Logo">
                </a>
            </div>

            <nav class="header-nav">
                <!-- Domains Dropdown -->
                <div class="nav-item">
                    <span class="nav-link">
                        Domains
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                    <div class="dropdown-menu">
                        <div class="dropdown-grid">
                            <!-- Column 1 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item">
                                    <div class="dropdown-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                        </svg>
                                    </div>
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Buy domain</div>
                                        <div class="dropdown-description">Check the domain availability and register it</div>
                                        <span class="dropdown-link">
                                            Search my domain →
                                        </span>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item">
                                    <div class="dropdown-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                        </svg>
                                    </div>
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Transfer Domain</div>
                                        <div class="dropdown-description">Bring your domain from another provider to manage it with us</div>
                                        <span class="dropdown-link">
                                            Transfer my domain →
                                        </span>
                                    </div>
                                </a>
                            </div>

                            <!-- Column 2 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Check Whois</div>
                                        <div class="dropdown-description">Check the public data of any registered domain</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Rates</div>
                                        <div class="dropdown-description">Registration, renewal and transfer prices of all domains</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Bulk Search</div>
                                        <div class="dropdown-description">Combine words and TLDs to search multiple domains at once</div>
                                    </div>
                                </a>
                            </div>

                            <!-- Column 3 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Domain extensions</div>
                                        <div class="dropdown-description">Generic, territorial or new extensions, search for your ideal domain</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Redirect & Parking</div>
                                        <div class="dropdown-description">Free service included with any domain registration</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hosting and Servers Dropdown -->
                <div class="nav-item">
                    <span class="nav-link">
                        Hosting and Servers
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                    <div class="dropdown-menu">
                        <div class="dropdown-grid">
                            <!-- Column 1 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item">
                                    <div class="dropdown-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                        </svg>
                                    </div>
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Web Hosting and E-Mail</div>
                                        <div class="dropdown-description">Create your website + professional email accounts</div>
                                        <span class="dropdown-link">
                                            View Plans →
                                        </span>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item">
                                    <div class="dropdown-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                                            <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                                            <line x1="6" y1="6" x2="6.01" y2="6"></line>
                                            <line x1="6" y1="18" x2="6.01" y2="18"></line>
                                        </svg>
                                    </div>
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Dedicated Servers</div>
                                        <div class="dropdown-description">Create your website + professional email accounts</div>
                                        <span class="dropdown-link">
                                            View Plans →
                                        </span>
                                    </div>
                                </a>
                            </div>

                            <!-- Column 2 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Check Whois</div>
                                        <div class="dropdown-description">Check the public data of any registered domain</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Rates</div>
                                        <div class="dropdown-description">Registration, renewal and transfer prices of all domains</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Bulk Search</div>
                                        <div class="dropdown-description">Combine words and TLDs to search multiple domains at once</div>
                                    </div>
                                </a>
                            </div>

                            <!-- Column 3 -->
                            <div class="dropdown-column">
                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Domain extensions</div>
                                        <div class="dropdown-description">Generic, territorial or new extensions, search for your ideal domain</div>
                                    </div>
                                </a>

                                <a href="#" class="dropdown-item-simple">
                                    <div class="dropdown-content">
                                        <div class="dropdown-title">Redirect & Parking</div>
                                        <div class="dropdown-description">Free service included with any domain registration</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resellers Link -->
                <a href="#" class="nav-link">Resellers</a>
            </nav>
        </div>

        <div class="header-actions">
            <!-- Currency Dropdown -->
            <div class="language-dropdown">
                <button class="header-action-btn" title="Currency" id="currencyBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </button>
                <div class="language-menu">
                    <a href="#" class="currency-option active" data-currency="USD" data-rate="1" data-symbol="$">
                        <span>🇺🇸 USD</span>
                        <span>US Dollar</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="EUR" data-rate="0.92" data-symbol="€">
                        <span>🇪🇺 EUR</span>
                        <span>Euro</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="GBP" data-rate="0.79" data-symbol="£">
                        <span>🇬🇧 GBP</span>
                        <span>British Pound</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="CAD" data-rate="1.36" data-symbol="C$">
                        <span>🇨🇦 CAD</span>
                        <span>Canadian Dollar</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="AUD" data-rate="1.52" data-symbol="A$">
                        <span>🇦🇺 AUD</span>
                        <span>Australian Dollar</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="NZD" data-rate="1.65" data-symbol="NZ$">
                        <span>🇳🇿 NZD</span>
                        <span>New Zealand Dollar</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="JPY" data-rate="148" data-symbol="¥">
                        <span>🇯🇵 JPY</span>
                        <span>Japanese Yen</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="CNY" data-rate="7.25" data-symbol="¥">
                        <span>🇨🇳 CNY</span>
                        <span>Chinese Yuan</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="SGD" data-rate="1.35" data-symbol="S$">
                        <span>🇸🇬 SGD</span>
                        <span>Singapore Dollar</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="CHF" data-rate="0.88" data-symbol="CHF">
                        <span>🇨🇭 CHF</span>
                        <span>Swiss Franc</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="AED" data-rate="3.67" data-symbol="AED">
                        <span>🇦🇪 AED</span>
                        <span>UAE Dirham</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="LKR" data-rate="305" data-symbol="Rs">
                        <span>🇱🇰 LKR</span>
                        <span>Sri Lankan Rupee</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="INR" data-rate="83" data-symbol="₹">
                        <span>🇮🇳 INR</span>
                        <span>Indian Rupee</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="KRW" data-rate="1320" data-symbol="₩">
                        <span>🇰🇷 KRW</span>
                        <span>South Korean Won</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="MXN" data-rate="17.5" data-symbol="MX$">
                        <span>🇲🇽 MXN</span>
                        <span>Mexican Peso</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="BRL" data-rate="4.95" data-symbol="R$">
                        <span>🇧🇷 BRL</span>
                        <span>Brazilian Real</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="ZAR" data-rate="18.5" data-symbol="R">
                        <span>🇿🇦 ZAR</span>
                        <span>South African Rand</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="MYR" data-rate="4.65" data-symbol="RM">
                        <span>🇲🇾 MYR</span>
                        <span>Malaysian Ringgit</span>
                    </a>
                    <a href="#" class="currency-option" data-currency="THB" data-rate="35.5" data-symbol="฿">
                        <span>🇹🇭 THB</span>
                        <span>Thai Baht</span>
                    </a>
                </div>
            </div>

            <!-- Cart Button with Badge -->
            <a href="{{ route('cart') }}" class="header-action-btn" title="Shopping Cart" id="headerCartBtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="cart-badge" id="headerCartBadge" style="display: none;">0</span>
            </a>

            <!-- Account Dropdown -->
            <div class="account-dropdown">
                <button class="header-action-btn" title="Account">
                    @auth
                        @if(auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="{{ auth()->user()->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        @endif
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    @endauth
                </button>
                <div class="account-menu">
                    @auth
                        <!-- User Profile Section -->
                        <div class="account-user-info">
                            <div class="account-user-profile">
                                <div class="account-user-avatar">
                                    @if(auth()->user()->profile_image)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="{{ auth()->user()->name }}">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="account-user-details">
                                    <div class="account-user-name">{{ auth()->user()->name }}</div>
                                    <div class="account-user-email">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Menu Items -->
                        <a href="{{ route('user.dashboard') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            </svg>
                            Dashboard
                        </a>
                        <div class="account-menu-divider"></div>
                        <a href="#" onclick="event.preventDefault(); logoutUser();">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </a>
                    @else
                        <a href="{{ route('login') }}?redirect={{ urlencode(url()->current()) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                            Sign In
                        </a>
                        <a href="{{ route('register') }}?redirect={{ urlencode(url()->current()) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                <line x1="23" y1="11" x2="17" y2="11"></line>
                            </svg>
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // ===============================
    // Currency Conversion System with Live Rates
    // ===============================
    
    // Fallback exchange rates (in case API fails)
    const fallbackRates = {
        USD: { rate: 1, symbol: '$', flag: '🇺🇸' },
        EUR: { rate: 0.93, symbol: '€', flag: '🇪🇺' },
        GBP: { rate: 0.79, symbol: '£', flag: '🇬🇧' },
        CAD: { rate: 1.43, symbol: 'C$', flag: '🇨🇦' },
        AUD: { rate: 1.58, symbol: 'A$', flag: '🇦🇺' },
        NZD: { rate: 1.75, symbol: 'NZ$', flag: '🇳🇿' },
        JPY: { rate: 157, symbol: '¥', flag: '🇯🇵' },
        CNY: { rate: 7.28, symbol: '¥', flag: '🇨🇳' },
        SGD: { rate: 1.36, symbol: 'S$', flag: '🇸🇬' },
        CHF: { rate: 0.90, symbol: 'CHF', flag: '🇨🇭' },
        AED: { rate: 3.67, symbol: 'AED', flag: '🇦🇪' },
        LKR: { rate: 308, symbol: 'Rs', flag: '🇱🇰' },
        INR: { rate: 84.5, symbol: '₹', flag: '🇮🇳' },
        KRW: { rate: 1430, symbol: '₩', flag: '🇰🇷' },
        MXN: { rate: 20.5, symbol: 'MX$', flag: '🇲🇽' },
        BRL: { rate: 6.10, symbol: 'R$', flag: '🇧🇷' },
        ZAR: { rate: 18.8, symbol: 'R', flag: '🇿🇦' },
        MYR: { rate: 4.48, symbol: 'RM', flag: '🇲🇾' },
        THB: { rate: 35.8, symbol: '฿', flag: '🇹🇭' }
    };
    
    // Live exchange rates (will be fetched from API)
    let exchangeRates = { ...fallbackRates };
    
    // Fetch live exchange rates from API
    async function fetchExchangeRates() {
        try {
            console.log('[Currency] Fetching live exchange rates...');
            
            // Check if we have cached rates
            const cachedData = localStorage.getItem('exchangeRatesCache');
            const cacheTimestamp = localStorage.getItem('exchangeRatesCacheTime');
            
            if (cachedData && cacheTimestamp) {
                const now = Date.now();
                const cacheAge = now - parseInt(cacheTimestamp);
                const oneDay = 24 * 60 * 60 * 1000; // 24 hours in milliseconds
                
                // If cache is less than 24 hours old, use it
                if (cacheAge < oneDay) {
                    console.log('[Currency] Using cached rates (age: ' + Math.round(cacheAge / 1000 / 60 / 60) + ' hours)');
                    const cached = JSON.parse(cachedData);
                    updateExchangeRates(cached);
                    return;
                }
            }
            
            // Fetch fresh rates from API
            const response = await fetch('https://api.exchangerate-api.com/v4/latest/USD');
            
            if (!response.ok) {
                throw new Error('API request failed');
            }
            
            const data = await response.json();
            console.log('[Currency] Live rates fetched successfully');
            
            // Update rates with API data
            const apiRates = {
                USD: { rate: 1, symbol: '$', flag: '🇺🇸' },
                EUR: { rate: data.rates.EUR || fallbackRates.EUR.rate, symbol: '€', flag: '🇪🇺' },
                GBP: { rate: data.rates.GBP || fallbackRates.GBP.rate, symbol: '£', flag: '🇬🇧' },
                CAD: { rate: data.rates.CAD || fallbackRates.CAD.rate, symbol: 'C$', flag: '🇨🇦' },
                AUD: { rate: data.rates.AUD || fallbackRates.AUD.rate, symbol: 'A$', flag: '🇦🇺' },
                NZD: { rate: data.rates.NZD || fallbackRates.NZD.rate, symbol: 'NZ$', flag: '🇳🇿' },
                JPY: { rate: data.rates.JPY || fallbackRates.JPY.rate, symbol: '¥', flag: '🇯🇵' },
                CNY: { rate: data.rates.CNY || fallbackRates.CNY.rate, symbol: '¥', flag: '🇨🇳' },
                SGD: { rate: data.rates.SGD || fallbackRates.SGD.rate, symbol: 'S$', flag: '🇸🇬' },
                CHF: { rate: data.rates.CHF || fallbackRates.CHF.rate, symbol: 'CHF', flag: '🇨🇭' },
                AED: { rate: data.rates.AED || fallbackRates.AED.rate, symbol: 'AED', flag: '🇦🇪' },
                LKR: { rate: data.rates.LKR || fallbackRates.LKR.rate, symbol: 'Rs', flag: '🇱🇰' },
                INR: { rate: data.rates.INR || fallbackRates.INR.rate, symbol: '₹', flag: '🇮🇳' },
                KRW: { rate: data.rates.KRW || fallbackRates.KRW.rate, symbol: '₩', flag: '🇰🇷' },
                MXN: { rate: data.rates.MXN || fallbackRates.MXN.rate, symbol: 'MX$', flag: '🇲🇽' },
                BRL: { rate: data.rates.BRL || fallbackRates.BRL.rate, symbol: 'R$', flag: '🇧🇷' },
                ZAR: { rate: data.rates.ZAR || fallbackRates.ZAR.rate, symbol: 'R', flag: '🇿🇦' },
                MYR: { rate: data.rates.MYR || fallbackRates.MYR.rate, symbol: 'RM', flag: '🇲🇾' },
                THB: { rate: data.rates.THB || fallbackRates.THB.rate, symbol: '฿', flag: '🇹🇭' }
            };
            
            // Cache the rates
            localStorage.setItem('exchangeRatesCache', JSON.stringify(apiRates));
            localStorage.setItem('exchangeRatesCacheTime', Date.now().toString());
            
            updateExchangeRates(apiRates);
            
        } catch (error) {
            console.error('[Currency] Failed to fetch live rates, using fallback:', error);
            updateExchangeRates(fallbackRates);
        }
    }
    
    // Update global exchange rates and refresh prices
    function updateExchangeRates(newRates) {
        exchangeRates = newRates;
        // Update all prices on the page
        if (typeof updateAllPrices === 'function') {
            updateAllPrices();
        }
    }
    
    // Get current currency from localStorage or default to USD
    function getCurrentCurrency() {
        return localStorage.getItem('selectedCurrency') || 'USD';
    }
    
    // Set current currency in localStorage
    function setCurrentCurrency(currency) {
        localStorage.setItem('selectedCurrency', currency);
    }
    
    // Convert price from USD to selected currency
    function convertPrice(usdPrice, targetCurrency = null) {
        const currency = targetCurrency || getCurrentCurrency();
        const rate = exchangeRates[currency]?.rate || 1;
        return usdPrice * rate;
    }
    
    // Format currency with symbol
    function formatCurrency(amount, currency = null) {
        const curr = currency || getCurrentCurrency();
        const symbol = exchangeRates[curr]?.symbol || '$';
        
        // Format based on currency (whole numbers for large-value currencies)
        if (curr === 'LKR' || curr === 'INR' || curr === 'JPY' || curr === 'CNY' || curr === 'KRW' || curr === 'THB') {
            // For large amounts, use comma separation
            return symbol + amount.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        } else {
            return symbol + amount.toFixed(2);
        }
    }
    
    // Update all prices on the page
    function updateAllPrices() {
        const currency = getCurrentCurrency();
        console.log('[Currency] Updating all prices to:', currency);
        
        // Find all elements with data-price-usd attribute
        document.querySelectorAll('[data-price-usd]').forEach(element => {
            const usdPrice = parseFloat(element.getAttribute('data-price-usd'));
            if (!isNaN(usdPrice)) {
                const convertedPrice = convertPrice(usdPrice);
                const formattedPrice = formatCurrency(convertedPrice);
                
                // Update the element's text content
                element.textContent = formattedPrice;
            }
        });
        
        // Dispatch custom event for other components to listen
        window.dispatchEvent(new CustomEvent('currencyChanged', {
            detail: { currency, rates: exchangeRates[currency] }
        }));
    }
    
    // Initialize currency selector UI
    function initCurrencySelector() {
        const currentCurrency = getCurrentCurrency();
        console.log('[Currency] Current currency:', currentCurrency);
        
        // Update active state in dropdown
        document.querySelectorAll('.currency-option').forEach(option => {
            const optionCurrency = option.getAttribute('data-currency');
            if (optionCurrency === currentCurrency) {
                option.classList.add('active');
            } else {
                option.classList.remove('active');
            }
        });
        
        // Add click handlers to currency options
        document.querySelectorAll('.currency-option').forEach(option => {
            option.addEventListener('click', function(e) {
                e.preventDefault();
                
                const selectedCurrency = this.getAttribute('data-currency');
                console.log('[Currency] Selected:', selectedCurrency);
                
                // Update active state
                document.querySelectorAll('.currency-option').forEach(opt => {
                    opt.classList.remove('active');
                });
                this.classList.add('active');
                
                // Save to localStorage
                setCurrentCurrency(selectedCurrency);
                
                // Update all prices
                updateAllPrices();
            });
        });
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch live exchange rates first
        fetchExchangeRates();
        
        // Initialize currency selector
        initCurrencySelector();
        
        // Update prices after a short delay to ensure DOM is ready
        setTimeout(updateAllPrices, 100);
    });
    
    // ===============================
    // Original Header Functions
    // ===============================
    
    // Update cart badge count
    function updateHeaderCartBadge() {
        fetch('{{ url('/cart/count') }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('headerCartBadge');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            })
            .catch(error => console.error('Error fetching cart count:', error));
    }

    // Update cart badge on page load
    document.addEventListener('DOMContentLoaded', updateHeaderCartBadge);

    // Listen for cart update events
    window.addEventListener('cartUpdated', updateHeaderCartBadge);

    // Logout user via AJAX
    function logoutUser() {
        fetch('{{ route('logout') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            credentials: 'same-origin'
        })
        .then(response => {
            if (response.ok) {
                // Reload the page to update the UI
                window.location.reload();
            } else {
                console.error('Logout failed');
            }
        })
        .catch(error => console.error('Error during logout:', error));
    }

</script>
