@extends('layouts.user')

@section('title', 'Offers')
@section('page-title', 'Offers')

@section('content')
<style>
    /* Page Header */
    .page-header {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .page-header-text h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header-text p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    /* Toggle Switch */
    .offer-toggle {
        display: flex;
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 4px;
    }
    
    .toggle-btn {
        padding: 10px 24px;
        background: transparent;
        color: #9ca3af;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 600;
        font-size: 14px;
    }
    
    .toggle-btn.active {
        background: #ffa41f;
        color: #003155;
    }
    
    /* Search Section */
    .search-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        margin-bottom: 32px;
    }
    
    .search-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
    }
    
    .domain-search-box {
        position: relative;
        margin-bottom: 16px;
    }
    
    .domain-search-box input {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 16px 120px 16px 20px;
        color: #ffffff;
        font-size: 16px;
    }
    
    .domain-search-box input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .domain-search-box button {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .domain-search-box button:hover {
        background: #ff9500;
    }
    
    .search-hint {
        color: #9ca3af;
        font-size: 13px;
    }
    
    /* Domain Result Card */
    .domain-result {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        margin-bottom: 32px;
        display: none;
    }
    
    .domain-result.show {
        display: block;
    }
    
    .domain-card {
        background: #0a0a0a;
        border: 1px solid #ffa41f;
        border-radius: 8px;
        padding: 24px;
    }
    
    .domain-card-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 20px;
    }
    
    .domain-name-large {
        font-size: 32px;
        font-weight: 700;
        color: #ffa41f;
    }
    
    .domain-price-large {
        font-size: 28px;
        font-weight: 700;
        color: #10b981;
    }
    
    .domain-details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .detail-item {
        text-align: center;
    }
    
    .detail-label {
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 6px;
    }
    
    .detail-value {
        font-weight: 600;
        font-size: 15px;
    }
    
    .make-offer-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 14px 32px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
    }
    
    .make-offer-btn:hover {
        background: #ff9500;
        transform: translateY(-1px);
    }
    
    /* Not Available Message */
    .not-available-msg {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        border-radius: 8px;
        padding: 20px;
        color: #ef4444;
        text-align: center;
        margin-top: 20px;
    }
    
    .not-available-msg i {
        font-size: 32px;
        margin-bottom: 12px;
    }
    
    /* Sedo Result */
    .sedo-result {
        background: #0a0a0a;
        border: 1px solid #3b82f6;
        border-radius: 8px;
        padding: 24px;
        margin-top: 20px;
    }
    
    .sedo-badge {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 16px;
    }
    
    /* Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 10000;
        align-items: center;
        justify-content: center;
    }
    
    .modal.show {
        display: flex;
    }
    
    .modal-content {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
    }
    
    .modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 24px;
        cursor: pointer;
        padding: 8px;
    }
    
    .modal-close:hover {
        color: #ffffff;
    }
    
    .modal-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 24px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-input {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px;
        color: #ffffff;
        font-size: 16px;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .form-hint {
        color: #9ca3af;
        font-size: 13px;
        margin-top: 8px;
    }
    
    .submit-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 14px 32px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
    }
    
    .submit-btn:hover {
        background: #ff9500;
    }
    
    /* Received Offers Section */
    .received-offers-section {
        display: none;
    }
    
    .received-offers-section.show {
        display: block;
    }
    
    .offers-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .offer-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .offer-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 16px;
    }
    
    .offer-domain {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .offer-from {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .offer-amount {
        font-size: 24px;
        font-weight: 700;
        color: #ffa41f;
    }
    
    .offer-details {
        background: #0a0a0a;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }
    
    .offer-detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .offer-detail-row:last-child {
        margin-bottom: 0;
    }
    
    .offer-message {
        background: #0a0a0a;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
        color: #9ca3af;
        font-size: 14px;
        font-style: italic;
    }
    
    .offer-actions {
        display: flex;
        gap: 12px;
    }
    
    .offer-btn {
        flex: 1;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        border: none;
    }
    
    .offer-btn.accept {
        background: #10b981;
        color: #ffffff;
    }
    
    .offer-btn.accept:hover {
        background: #059669;
    }
    
    .offer-btn.decline {
        background: transparent;
        color: #ef4444;
        border: 1px solid #ef4444;
    }
    
    .offer-btn.decline:hover {
        background: rgba(239, 68, 68, 0.1);
    }
    
    .offer-btn.counter {
        background: transparent;
        color: #ffa41f;
        border: 1px solid #ffa41f;
    }
    
    .offer-btn.counter:hover {
        background: rgba(255, 164, 31, 0.1);
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-accepted {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-declined {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
    }
    
    .empty-state i {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    
    @media (max-width: 768px) {
        .domain-details-grid {
            grid-template-columns: 1fr;
        }
        
        .offer-actions {
            flex-direction: column;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-text">
        <h2>Offers</h2>
        <p>Manage offers for domains and discover new opportunities</p>
    </div>
    
    <!-- Toggle -->
    <div class="offer-toggle">
        <button class="toggle-btn active" onclick="switchTab('send')">
            <i class="fa-solid fa-paper-plane"></i> Send Offer
        </button>
        <button class="toggle-btn" onclick="switchTab('received')">
            <i class="fa-solid fa-inbox"></i> Received Offers
        </button>
    </div>
</div>

<!-- Send Offer Section -->
<div id="sendOfferSection" class="send-offer-section">
    <!-- Domain Search -->
    <div class="search-section">
        <h3 class="search-title">Search for Domain</h3>
        <div class="domain-search-box">
            <input type="text" id="domainSearchInput" placeholder="Enter domain name (e.g., example.com)">
            <button onclick="searchDomain()">
                <i class="fa-solid fa-search"></i> Search
            </button>
        </div>
        <p class="search-hint">Search for domains in Wizname marketplace or check availability via Sedo</p>
    </div>
    
    <!-- Loading State -->
    <div id="loadingState" style="display: none; text-align: center; padding: 40px;">
        <i class="fa-solid fa-spinner fa-spin" style="font-size: 32px; color: #ffa41f;"></i>
        <p style="color: #9ca3af; margin-top: 16px;">Searching for domain...</p>
    </div>
    
    <!-- Domain Result (Wizname Database) -->
    <div id="domainResult" class="domain-result">
        <div class="domain-card">
            <div class="domain-card-header">
                <div class="domain-name-large" id="resultDomainName">premium.com</div>
            </div>
            
            <div class="domain-details-grid">
                <div class="detail-item">
                    <div class="detail-label">Owner Name</div>
                    <div class="detail-value" id="resultOwnerName">John Doe</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Country</div>
                    <div class="detail-value" id="resultOwnerCountry">United States</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Contact Email</div>
                    <div class="detail-value" id="resultOwnerEmail" style="font-size: 13px;">owner@example.com</div>
                </div>
            </div>
            
            <!-- WHOIS Information Section -->
            <div style="background: rgba(255, 164, 31, 0.05); border: 1px solid rgba(255, 164, 31, 0.2); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                    <i class="fa-solid fa-info-circle" style="color: #ffa41f;"></i>
                    <h4 style="font-size: 16px; font-weight: 700; color: #ffa41f;">WHOIS Information</h4>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Registrar</div>
                        <div style="font-size: 14px; font-weight: 600;" id="whoisRegistrar">GoDaddy.com, LLC</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Created Date</div>
                        <div style="font-size: 14px; font-weight: 600;" id="whoisCreated">2018-03-15</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Expiration Date</div>
                        <div style="font-size: 14px; font-weight: 600;" id="whoisExpiry">2026-03-15</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Updated Date</div>
                        <div style="font-size: 14px; font-weight: 600;" id="whoisUpdated">2025-01-10</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Nameservers</div>
                        <div style="font-size: 13px; font-weight: 500;" id="whoisNameservers">ns1.godaddy.com, ns2.godaddy.com</div>
                    </div>
                    <div style="grid-column: 1 / -1;" id="whoisEmailContainer">
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Contact Email</div>
                        <div style="font-size: 14px; font-weight: 600; color: #ffa41f;" id="whoisEmail">contact@premium.com</div>
                    </div>
                </div>
            </div>
            
            <button class="make-offer-btn" onclick="openOfferModal()">
                <i class="fa-solid fa-tag"></i> Make an Offer
            </button>
        </div>
    </div>
    
    <!-- Sedo Result -->
    <div id="sedoResult" class="domain-result">
        <div class="sedo-result">
            <span class="sedo-badge"><i class="fa-solid fa-globe"></i> Via Sedo Brokerage</span>
            <div class="domain-card-header">
                <div class="domain-name-large" id="sedoDomainName">example.com</div>
                <div class="domain-price-large" id="sedoDomainPrice">Contact for Price</div>
            </div>
            
            <div class="domain-details-grid">
                <div class="detail-item">
                    <div class="detail-label">Your Asking Price</div>
                    <div class="detail-value" style="color: #ffa41f;" id="sedoAskingPrice">$15,000</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value" style="color: #10b981;">For Sale</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Source</div>
                    <div class="detail-value">Sedo Marketplace</div>
                </div>
            </div>
            
            <!-- WHOIS Information Section for Sedo -->
            <div style="background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 8px; padding: 20px; margin-bottom: 24px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                    <i class="fa-solid fa-info-circle" style="color: #3b82f6;"></i>
                    <h4 style="font-size: 16px; font-weight: 700; color: #3b82f6;">WHOIS Information</h4>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Registrar</div>
                        <div style="font-size: 14px; font-weight: 600;" id="sedoWhoisRegistrar">Sedo Domain Parking</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Created Date</div>
                        <div style="font-size: 14px; font-weight: 600;" id="sedoWhoisCreated">1995-08-14</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Expiration Date</div>
                        <div style="font-size: 14px; font-weight: 600;" id="sedoWhoisExpiry">2026-08-13</div>
                    </div>
                    <div>
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Status</div>
                        <div style="font-size: 14px; font-weight: 600;" id="sedoWhoisStatus">Client Transfer Prohibited</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div style="color: #9ca3af; font-size: 12px; margin-bottom: 4px;">Nameservers</div>
                        <div style="font-size: 13px; font-weight: 500;" id="sedoWhoisNameservers">sedoparking.com nameservers</div>
                    </div>
                </div>
            </div>
            
            <button class="make-offer-btn" onclick="redirectToSedoOffer()">
                <i class="fa-solid fa-external-link-alt"></i> Make Offer via Sedo
            </button>
        </div>
    </div>
    
    <!-- Not Available Message -->
    <div id="notAvailableMsg" class="domain-result">
        <div class="not-available-msg">
            <i class="fa-solid fa-ban"></i>
            <p style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Domain Not Available</p>
            <p>This domain is taken and is not currently listed for sale by our partners.</p>
        </div>
    </div>
</div>

<!-- Received Offers Section -->
<div id="receivedOffersSection" class="received-offers-section">
    <div class="offers-list" id="offersList">
        <!-- Offers will be loaded dynamically -->
        <div style="text-align: center; padding: 40px; color: #9ca3af;">
            <i class="fa-solid fa-spinner fa-spin" style="font-size: 32px;"></i>
            <p style="margin-top: 16px;">Loading offers...</p>
        </div>
    </div>
</div>

<!-- Offer Modal -->
<div id="offerModal" class="modal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeOfferModal()">
            <i class="fa-solid fa-times"></i>
        </button>
        
        <h3 class="modal-title">Make an Offer</h3>
        
        <div class="form-group">
            <label class="form-label">Domain</label>
            <input type="text" class="form-input" id="modalDomainName" readonly>
        </div>
        
        <div class="form-group">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-input" id="modalUsername" value="{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}" readonly>
        </div>
        
        <div class="form-group">
            <label class="form-label">Your Email</label>
            <input type="email" class="form-input" id="modalEmail" value="{{ auth()->user()->email }}" readonly>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="modalOfferPrice">Your Offer Price ($)</label>
            <input type="number" id="modalOfferPrice" class="form-input" placeholder="Enter your offer amount" min="0" step="100" required>
            <p class="form-hint">Enter the amount you're willing to pay for this domain</p>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="modalOfferMessage">Note (Optional)</label>
            <textarea id="modalOfferMessage" class="form-input" rows="4" placeholder="Add a note to the seller..."></textarea>
            <p class="form-hint">Include any additional information or questions</p>
        </div>
        
        <button class="submit-btn" onclick="submitOffer()">
            <i class="fa-solid fa-paper-plane"></i> Send Offer
        </button>
    </div>
</div>

<script>
    let currentDomainData = null;
    let currentSource = null; // 'wizname' or 'sedo'
    
    // Switch between tabs
    function switchTab(tab) {
        const sendSection = document.getElementById('sendOfferSection');
        const receivedSection = document.getElementById('receivedOffersSection');
        const toggleBtns = document.querySelectorAll('.toggle-btn');
        
        toggleBtns.forEach(btn => btn.classList.remove('active'));
        
        if (tab === 'send') {
            sendSection.style.display = 'block';
            receivedSection.classList.remove('show');
            toggleBtns[0].classList.add('active');
        } else {
            sendSection.style.display = 'none';
            receivedSection.classList.add('show');
            toggleBtns[1].classList.add('active');
            
            // Load received offers when switching to this tab
            loadReceivedOffers();
        }
    }
    
    // Load received offers from API
    async function loadReceivedOffers() {
        const offersList = document.getElementById('offersList');
        
        try {
            const response = await fetch('{{ route("api.offers.received") }}', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            const offers = await response.json();
            
            if (offers.length === 0) {
                offersList.innerHTML = `
                    <div class="empty-state">
                        <i class="fa-solid fa-inbox"></i>
                        <h3 style="font-size: 20px; margin: 16px 0 8px;">No Offers Yet</h3>
                        <p>You haven't received any offers for your domains.</p>
                    </div>
                `;
                return;
            }
            
            // Display offers
            offersList.innerHTML = offers.map(offer => {
                const statusClass = `status-${offer.status}`;
                const showActions = offer.status === 'pending';
                
                return `
                    <div class="offer-card">
                        <div class="offer-header">
                            <div>
                                <div class="offer-domain">${offer.domain}</div>
                                <div class="offer-from">From: ${offer.from_name} (${offer.from_email})</div>
                            </div>
                            <div>
                                <div class="offer-amount">$${Number(offer.offer_amount).toLocaleString()}</div>
                                <span class="status-badge ${statusClass}">${offer.status.charAt(0).toUpperCase() + offer.status.slice(1)}</span>
                            </div>
                        </div>
                        
                        <div class="offer-details">
                            <div class="offer-detail-row">
                                <span style="color: #9ca3af;">Offer Amount:</span>
                                <span style="color: #ffa41f; font-weight: 700;">$${Number(offer.offer_amount).toLocaleString()}</span>
                            </div>
                            <div class="offer-detail-row">
                                <span style="color: #9ca3af;">From Country:</span>
                                <span>${offer.from_country}</span>
                            </div>
                            <div class="offer-detail-row">
                                <span style="color: #9ca3af;">Received:</span>
                                <span>${offer.received_at}</span>
                            </div>
                        </div>
                        
                        ${offer.message ? `
                            <div class="offer-message">
                                "${offer.message}"
                            </div>
                        ` : ''}
                        
                        ${showActions ? `
                            <div class="offer-actions">
                                <button class="offer-btn accept" onclick="acceptOffer(${offer.id})">
                                    <i class="fa-solid fa-check"></i> Accept Offer
                                </button>
                                <button class="offer-btn decline" onclick="declineOffer(${offer.id})">
                                    <i class="fa-solid fa-times"></i> Decline
                                </button>
                            </div>
                        ` : ''}
                    </div>
                `;
            }).join('');
            
        } catch (error) {
            console.error('Error loading offers:', error);
            offersList.innerHTML = `
                <div class="empty-state">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                    <p>Failed to load offers. Please try again later.</p>
                </div>
            `;
        }
    }
    
    // Search domain
    async function searchDomain() {
        const domainInput = document.getElementById('domainSearchInput');
        const domain = domainInput.value.trim();
        
        if (!domain) {
            alert('Please enter a domain name');
            return;
        }
        
        // Hide all results
        document.getElementById('domainResult').classList.remove('show');
        document.getElementById('sedoResult').classList.remove('show');
        document.getElementById('notAvailableMsg').classList.remove('show');
        document.getElementById('loadingState').style.display = 'block';
        
        try {
            // Call real API endpoint
            const response = await fetch('{{ route("user.searchDomain") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ domain: domain })
            });
            
            const result = await response.json();
            
            document.getElementById('loadingState').style.display = 'none';
            
            if (result.found) {
                if (result.source === 'wizname') {
                    // Domain found in Wizname database
                    showWiznameDomain(result.data);
                    currentSource = 'wizname';
                } else if (result.source === 'sedo') {
                    // Domain available for sale via Sedo
                    showSedoDomain(result.data);
                    currentSource = 'sedo';
                }
            } else {
                // Domain not available
                showNotAvailable();
                currentSource = null;
            }
        } catch (error) {
            console.error('Search error:', error);
            document.getElementById('loadingState').style.display = 'none';
            alert('An error occurred while searching. Please try again.');
        }
    }
    
    // Show Wizname domain result
    function showWiznameDomain(domainData) {
        document.getElementById('resultDomainName').textContent = domainData.domain;
        document.getElementById('resultOwnerName').textContent = domainData.owner_name || 'N/A';
        document.getElementById('resultOwnerCountry').textContent = domainData.owner_country || 'N/A';
        document.getElementById('resultOwnerEmail').textContent = domainData.owner_email || 'N/A';
        
        currentDomainData = domainData;
        document.getElementById('domainResult').classList.add('show');
    }
    
    // Show Sedo domain result
    function showSedoDomain(domainData) {
        document.getElementById('sedoDomainName').textContent = domainData.domain;
        document.getElementById('sedoDomainPrice').textContent = domainData.price || 'Contact for Price';
        
        currentDomainData = domainData;
        document.getElementById('sedoResult').classList.add('show');
    }
    
    // Show not available message
    function showNotAvailable() {
        document.getElementById('notAvailableMsg').classList.add('show');
    }
    
    // Open offer modal (for Wizname domains)
    function openOfferModal() {
        if (!currentDomainData) return;
        
        document.getElementById('modalDomainName').value = currentDomainData.domain;
        document.getElementById('modalOfferPrice').value = '';
        document.getElementById('modalOfferMessage').value = '';
        
        document.getElementById('offerModal').classList.add('show');
    }
    
    // Close offer modal
    function closeOfferModal() {
        document.getElementById('offerModal').classList.remove('show');
    }
    
    // Submit offer
    async function submitOffer() {
        const offerPrice = document.getElementById('modalOfferPrice').value;
        const message = document.getElementById('modalOfferMessage').value;
        
        if (!offerPrice || offerPrice <= 0) {
            alert('Please enter a valid offer price');
            return;
        }
        
        const submitBtn = document.querySelector('.submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
        
        try {
            // Submit offer to backend
            const response = await fetch('{{ route("user.submitOffer") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    domain: currentDomainData.domain,
                    offer_price: offerPrice,
                    message: message,
                    source: currentSource
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(`Offer submitted successfully!\n\nDomain: ${currentDomainData.domain}\nYour Offer: $${Number(offerPrice).toLocaleString()}\n\nThe seller will be notified.`);
                closeOfferModal();
            } else {
                alert(result.message || 'Failed to submit offer. Please try again.');
            }
        } catch (error) {
            console.error('Submission error:', error);
            alert('An error occurred while submitting your offer. Please try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Offer';
        }
    }
    
    // Redirect to Sedo offer page
    function redirectToSedoOffer() {
        if (!currentDomainData) return;
        
        alert(`Redirecting to Sedo offer page for ${currentDomainData.domain}...\n\nYou will be able to make an offer through Sedo's platform.`);
        
        // In production, implement Sedo offer submission
        // This would typically call the submitOffer function with source='sedo'
    }
    
    // Close modal when clicking outside
    document.getElementById('offerModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeOfferModal();
        }
    });
    
    // Enter key to search
    document.getElementById('domainSearchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchDomain();
        }
    });
</script>
@endsection
