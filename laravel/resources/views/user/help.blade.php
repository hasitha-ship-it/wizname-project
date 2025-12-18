@extends('layouts.user')

@section('title', 'Help')
@section('page-title', 'Help Center')

@section('content')
<style>
    /* Search Bar */
    .help-search {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 40px 32px;
        margin-bottom: 32px;
        text-align: center;
    }
    
    .help-search h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 16px;
    }
    
    .help-search-box {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .help-search-box input {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 16px 50px 16px 50px;
        color: #ffffff;
        font-size: 16px;
    }
    
    .help-search-box input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .help-search-box .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 18px;
    }
    
    /* Help Categories */
    .help-categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .help-category {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .help-category:hover {
        border-color: #ffa41f;
        transform: translateY(-2px);
    }
    
    .category-icon {
        width: 64px;
        height: 64px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px;
        color: #ffa41f;
    }
    
    .category-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .category-desc {
        color: #9ca3af;
        font-size: 14px;
    }
    
    /* FAQ Section */
    .faq-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        margin-bottom: 32px;
    }
    
    .section-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 24px;
    }
    
    .faq-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .faq-item {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .faq-question {
        padding: 16px 20px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s;
    }
    
    .faq-question:hover {
        background: #1a1a1a;
    }
    
    .faq-question-text {
        font-weight: 600;
        font-size: 15px;
    }
    
    .faq-icon {
        color: #9ca3af;
        transition: transform 0.2s;
    }
    
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s;
        color: #9ca3af;
        font-size: 14px;
        line-height: 1.6;
    }
    
    .faq-item.active .faq-answer {
        padding: 0 20px 16px;
        max-height: 500px;
    }
    
    /* Contact Section */
    .contact-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }
    
    .contact-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        text-align: center;
    }
    
    .contact-icon {
        width: 56px;
        height: 56px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 24px;
        color: #ffa41f;
    }
    
    .contact-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .contact-desc {
        color: #9ca3af;
        font-size: 14px;
        margin-bottom: 16px;
    }
    
    .contact-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
    }
    
    .contact-btn:hover {
        background: #ff9500;
    }
    
    @media (max-width: 768px) {
        .help-categories {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Search Section -->
<div class="help-search">
    <h2>How can we help you?</h2>
    <div class="help-search-box">
        <i class="fa-solid fa-search search-icon"></i>
        <input type="text" placeholder="Search for help...">
    </div>
</div>

<!-- Help Categories -->
<div class="help-categories">
    <div class="help-category">
        <div class="category-icon">
            <i class="fa-solid fa-globe"></i>
        </div>
        <div class="category-title">Domain</div>
        <div class="category-desc">Domain registration, transfer & management</div>
    </div>
    
    <div class="help-category">
        <div class="category-icon">
            <i class="fa-solid fa-server"></i>
        </div>
        <div class="category-title">Hosting</div>
        <div class="category-desc">Web hosting, email & FTP accounts</div>
    </div>
    
    <div class="help-category">
        <div class="category-icon">
            <i class="fa-solid fa-network-wired"></i>
        </div>
        <div class="category-title">DNS</div>
        <div class="category-desc">DNS settings & nameserver configuration</div>
    </div>
    
    <div class="help-category">
        <div class="category-icon">
            <i class="fa-solid fa-credit-card"></i>
        </div>
        <div class="category-title">Billing</div>
        <div class="category-desc">Payments, invoices & subscriptions</div>
    </div>
</div>

<!-- FAQ Section -->
<div class="faq-section">
    <h3 class="section-title">Frequently Asked Questions</h3>
    
    <div class="faq-list">
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">How do I transfer a domain to Wizname?</span>
                <i class="fa-solid fa-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
                To transfer a domain to Wizname: 1) Unlock your domain at your current registrar, 2) Get your authorization code (EPP code), 3) Initiate the transfer in your Wizname dashboard, 4) Enter the authorization code, 5) Wait for the transfer to complete (usually 5-7 days).
            </div>
        </div>
        
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">What payment methods are accepted?</span>
                <i class="fa-solid fa-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
                We accept credit cards (Visa, Mastercard, American Express), PayPal, bank transfers, and cryptocurrency payments. You can manage your payment methods in the Billing section of your dashboard.
            </div>
        </div>
        
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Is my personal information secure?</span>
                <i class="fa-solid fa-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
                Yes, we take security seriously. All data is encrypted using industry-standard SSL/TLS protocols. We offer WHOIS privacy protection for all domains, and we never share your personal information with third parties without your consent.
            </div>
        </div>
        
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">How do I renew a domain?</span>
                <i class="fa-solid fa-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
                Domains can be renewed from your "My Domains" page. Click on the domain you want to renew and select the renewal period. You can also enable auto-renewal to ensure your domains never expire.
            </div>
        </div>
        
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">How do I contact a domain seller?</span>
                <i class="fa-solid fa-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
                To contact a domain seller, go to the Offers page, search for the domain, and click "Make an Offer". Your message will be sent to the seller along with your offer. The seller will respond via email or through the Wizname platform.
            </div>
        </div>
    </div>
</div>

<!-- Contact Section -->
<div class="contact-section">
    <div class="contact-card">
        <div class="contact-icon">
            <i class="fa-solid fa-comments"></i>
        </div>
        <div class="contact-title">Live Chat</div>
        <div class="contact-desc">Chat with our support team in real-time</div>
        <button class="contact-btn" onclick="startChat()">Start Chat</button>
    </div>
    
    <div class="contact-card">
        <div class="contact-icon">
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="contact-title">Send Email</div>
        <div class="contact-desc">Get help via email within 24 hours</div>
        <button class="contact-btn" onclick="sendEmail()">Send Email</button>
    </div>
</div>

<script>
    function toggleFAQ(element) {
        const faqItem = element.closest('.faq-item');
        const wasActive = faqItem.classList.contains('active');
        
        // Close all FAQ items
        document.querySelectorAll('.faq-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Toggle current item
        if (!wasActive) {
            faqItem.classList.add('active');
        }
    }
    
    function startChat() {
        alert('Live chat will open here. Integration with chat service (e.g., Intercom, LiveChat) needed.');
        // window.Intercom('show');
    }
    
    function sendEmail() {
        window.location.href = 'mailto:support@wizname.com?subject=Support Request';
    }
</script>
@endsection
