@extends('layouts.admin')

@section('title', 'Domain Prices')
@section('page-title', 'Domain Prices')

@section('content')
<style>
    .prices-container {
        padding: 0;
    }

    .page-header {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .btn-export {
        background: #10b981;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-export:hover {
        background: #059669;
        color: white;
    }

    .search-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .search-wrapper {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px;
        color: #ffffff;
    }

    .search-input:focus {
        outline: none;
        border-color: #3b82f6;
    }

    .btn-search, .btn-clear {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-search {
        background: #3b82f6;
        color: white;
    }

    .btn-search:hover {
        background: #2563eb;
    }

    .btn-clear {
        background: #ef4444;
        color: white;
    }

    .btn-clear:hover {
        background: #dc2626;
    }

    .table-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        overflow-x: auto;
    }

    .prices-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .prices-table thead {
        background: #0a0a0a;
    }

    .prices-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .prices-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }

    .prices-table tbody tr:hover {
        background: #222222;
    }

    .prices-table td {
        padding: 16px;
        color: #ffffff;
    }

    .tld-name {
        font-weight: 600;
        color: #3b82f6;
    }

    .price-input {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 6px;
        padding: 8px 12px;
        color: #ffffff;
        width: 100px;
        font-size: 14px;
    }

    .price-input:focus {
        outline: none;
        border-color: #3b82f6;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-success {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .badge-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .badge-secondary {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }

    .btn-update {
        background: #3b82f6;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .btn-update:hover {
        background: #2563eb;
    }

    .btn-update.saved {
        background: #10b981;
    }

    /* Custom Pagination */
    .pagination-wrapper {
        margin-top: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .pagination-info {
        color: #9ca3af;
        font-size: 14px;
    }

    .pagination-links {
        display: flex;
        gap: 12px;
    }

    .pagination-btn {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        color: #ffffff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-btn:hover:not(.disabled) {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .search-wrapper {
            flex-direction: column;
        }

        .search-input {
            width: 100%;
        }

        .pagination-wrapper {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="prices-container">
    <!-- Page Header -->
    <div class="page-header">
        <h2>Domain Prices Management</h2>
        <a href="{{ route('admin.domain-prices.export') }}" class="btn-export">
            <i class="fas fa-download"></i> Export Prices
        </a>
    </div>

    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #10b981; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Section -->
    <div class="search-section">
        <form method="GET" action="{{ route('admin.domain-prices.index') }}">
            <div class="search-wrapper">
                <input type="text" name="search" class="search-input" placeholder="Search TLD..." value="{{ $search }}">
                <button class="btn-search" type="submit">
                    <i class="fas fa-search"></i> Search
                </button>
                @if($search)
                    <a href="{{ route('admin.domain-prices.index') }}" class="btn-clear">
                        <i class="fas fa-times"></i> Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <table class="prices-table">
            <thead>
                <tr>
                    <th>Extension</th>
                    <th>Register Price</th>
                    <th>Renew Price</th>
                    <th>ICANN Fee</th>
                    <th>Category</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prices as $price)
                <tr id="row-{{ $price->id }}">
                    <td><span class="tld-name">{{ $price->tld }}</span></td>
                    <td>
                        <input type="number" class="price-input" 
                               data-id="{{ $price->id }}" data-field="registration_price"
                               value="{{ $price->registration_price }}" step="0.01" min="0">
                    </td>
                    <td>
                        <input type="number" class="price-input"
                               data-id="{{ $price->id }}" data-field="renewal_price"
                               value="{{ $price->renewal_price }}" step="0.01" min="0">
                    </td>
                    <td>
                        <input type="number" class="price-input"
                               data-id="{{ $price->id }}" data-field="icann_fee"
                               value="{{ $price->icann_fee }}" step="0.01" min="0">
                    </td>
                    <td><span class="badge badge-secondary">{{ $price->category }}</span></td>
                    <td>
                        <span class="badge {{ $price->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $price->is_active ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td>
                        <button class="btn-update update-btn" data-id="{{ $price->id }}">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #9ca3af; padding: 40px;">No TLDs found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Custom Pagination -->
        @if($prices->total() > 0)
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $prices->firstItem() }} to {{ $prices->lastItem() }} of {{ $prices->total() }} results
            </div>
            <div class="pagination-links">
                @if($prices->onFirstPage())
                    <span class="pagination-btn disabled">« Previous</span>
                @else
                    <a href="{{ $prices->previousPageUrl() }}" class="pagination-btn">« Previous</a>
                @endif

                @if($prices->hasMorePages())
                    <a href="{{ $prices->nextPageUrl() }}" class="pagination-btn">Next »</a>
                @else
                    <span class="pagination-btn disabled">Next »</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.content : '{{ csrf_token() }}';
    
    if (!csrfToken) {
        console.error('CSRF token not found!');
        return;
    }

   document.querySelectorAll('.update-btn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const row = document.getElementById(`row-${id}`);
            
            const data = {
                registration_price: row.querySelector('[data-field="registration_price"]').value,
                renewal_price: row.querySelector('[data-field="renewal_price"]').value,
                icann_fee: row.querySelector('[data-field="icann_fee"]').value,
            };

            try {
                const response = await fetch(`{{ url('/admin/domain-prices') }}/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                
                if (result.success) {
                    this.textContent = '✓ Saved!';
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-success');
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-save"></i> Update';
                        this.classList.remove('btn-success');
                        this.classList.add('btn-primary');
                    }, 2000);
                } else {
                    alert('Error updating price');
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    });
});
</script>
@endsection
