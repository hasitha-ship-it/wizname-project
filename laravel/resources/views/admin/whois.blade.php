@extends('layouts.admin')

@section('title', 'WHOIS Lookup')

@section('content')
<div class="admin-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fa-solid fa-magnifying-glass-chart"></i>
                Domain WHOIS Lookup
            </h1>
            <p class="page-description">Search and retrieve domain registration information</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="whois-search-section">
        <div class="search-card">
            <h2 class="card-title">
                <i class="fa-solid fa-globe"></i>
                Search Domain
            </h2>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.whois.lookup') }}" method="POST" class="whois-form">
                @csrf
                <div class="search-input-group">
                    <div class="input-icon">
                        <i class="fa-solid fa-search"></i>
                    </div>
                    <input 
                        type="text" 
                        name="domain" 
                        class="search-input" 
                        placeholder="Enter domain name (e.g., example.com)"
                        value="{{ old('domain', $domain ?? '') }}"
                        required
                    >
                    <button type="submit" class="btn-search">
                        <i class="fa-solid fa-search"></i>
                        Lookup
                    </button>
                </div>
                <p class="search-hint">
                    <i class="fa-solid fa-info-circle"></i>
                    Enter a domain name without http:// or www. Supports .com, .net, .org, .io, and many more TLDs
                </p>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    @if(isset($whoisData))
    <div class="whois-results-section">
        <div class="results-header">
            <h2 class="results-title">
                <i class="fa-solid fa-circle-check" style="color: #10b981;"></i>
                WHOIS Information for: <span style="color: #ffa41f;">{{ $domain }}</span>
            </h2>
            <button class="btn-copy" onclick="copyToClipboard()">
                <i class="fa-solid fa-copy"></i>
                Copy Raw Data
            </button>
        </div>

        <div class="results-grid">
            <!-- Parsed Information Card -->
            <div class="result-card">
                <h3 class="card-subtitle">
                    <i class="fa-solid fa-file-lines"></i>
                    Key Information
                </h3>
                <div class="info-group">
                    @if(isset($parsedInfo['registrar']))
                    <div class="info-item">
                        <span class="info-label">Registrar:</span>
                        <span class="info-value">{{ $parsedInfo['registrar'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($parsedInfo['created']))
                    <div class="info-item">
                        <span class="info-label">Created Date:</span>
                        <span class="info-value">{{ $parsedInfo['created'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($parsedInfo['expires']))
                    <div class="info-item">
                        <span class="info-label">Expires Date:</span>
                        <span class="info-value" style="color: #ffa41f;">{{ $parsedInfo['expires'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($parsedInfo['updated']))
                    <div class="info-item">
                        <span class="info-label">Last Updated:</span>
                        <span class="info-value">{{ $parsedInfo['updated'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($parsedInfo['status']))
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">{{ $parsedInfo['status'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($parsedInfo['nameservers']) && count($parsedInfo['nameservers']) > 0)
                    <div class="info-item">
                        <span class="info-label">Name Servers:</span>
                        <span class="info-value">
                            @foreach($parsedInfo['nameservers'] as $ns)
                                {{ $ns }}<br>
                            @endforeach
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Raw Data Card -->
            <div class="result-card">
                <h3 class="card-subtitle">
                    <i class="fa-solid fa-code"></i>
                    Raw WHOIS Data
                </h3>
                <div class="raw-data" id="rawWhoisData">
                    <pre>{{ $rawData }}</pre>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .whois-search-section {
        margin-bottom: 32px;
    }
    
    .search-card {
        background: #1a1a1a;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        margin-top: 32px;
    }
    
    .card-title {
        font-size: 20px;
        color: #ffffff;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .card-title i {
        color: #ffa41f;
    }
    
    .whois-form {
        max-width: 800px;
    }
    
    .search-input-group {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    
    .input-icon {
        position: absolute;
        left: 16px;
        color: #6b7280;
        pointer-events: none;
    }
    
    .search-input {
        flex: 1;
        padding: 14px 16px 14px 48px;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        color: #ffffff;
        font-size: 15px;
        transition: all 0.2s;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #ffa41f;
        box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
    }
    
    .btn-search {
        padding: 14px 32px;
        background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(255, 164, 31, 0.3);
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 164, 31, 0.4);
    }
    
    .search-hint {
        color: #9ca3af;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .search-hint i {
        color: #ffa41f;
    }
    
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid #10b981;
        color: #10b981;
    }
    
    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        color: #ef4444;
    }
    
    /* Results Section */
    .whois-results-section {
        margin-top: 32px;
    }
    
    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .results-title {
        font-size: 20px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .btn-copy {
        padding: 10px 20px;
        background: #2a2a2a;
        border: 1px solid #3a3a3a;
        border-radius: 8px;
        color: #ffffff;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    
    .btn-copy:hover {
        background: #3a3a3a;
        border-color: #ffa41f;
    }
    
    .results-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    
    .result-card {
        background: #1a1a1a;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .card-subtitle {
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .card-subtitle i {
        color: #ffa41f;
    }
    
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .info-item {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 12px;
    }
    
    .info-label {
        color: #9ca3af;
        font-size: 14px;
        font-weight: 500;
    }
    
    .info-value {
        color: #ffffff;
        font-size: 14px;
    }
    
    .raw-data {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 20px;
        max-height: 500px;
        overflow-y: auto;
    }
    
    .raw-data pre {
        color: #e5e7eb;
        font-family: 'Courier New', monospace;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    
    @media (max-width: 1024px) {
        .results-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function copyToClipboard() {
        const rawData = document.getElementById('rawWhoisData').innerText;
        navigator.clipboard.writeText(rawData).then(() => {
            const btn = document.querySelector('.btn-copy');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
            btn.style.background = '#10b981';
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '#2a2a2a';
            }, 2000);
        });
    }
</script>

@endsection
