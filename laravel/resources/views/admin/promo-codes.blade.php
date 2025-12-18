@extends('layouts.admin')

@section('title', 'Promo Codes Management')
@section('page-title', 'Promo Codes')

@section('content')
<style>
    .promo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .btn-create-promo {
        padding: 12px 24px;
        background: #ffa41f;
        color: #1a1a1a;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-create-promo:hover {
        background: #e69619;
        transform: translateY(-1px);
    }

    .promo-table-container {
        background: #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        overflow-x: auto;
    }

    .promo-table {
        width: 100%;
        border-collapse: collapse;
    }

    .promo-table thead {
        background: #333;
    }

    .promo-table th {
        padding: 15px;
        text-align: left;
        color: #ffa41f;
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #444;
    }

    .promo-table td {
        padding: 15px;
        border-bottom: 1px solid #333;
        color: #e0e0e0;
    }

    .promo-table tbody tr:hover {
        background: #333;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-active {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }

    .badge-inactive {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .badge-percentage {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .badge-fixed {
        background: rgba(255, 164, 31, 0.2);
        color: #ffa41f;
    }

    .btn-action {
        padding: 6px 12px;
        margin: 0 4px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.3s;
    }

    .btn-edit {
        background: #3b82f6;
        color: white;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-toggle {
        background: #6b7280;
        color: white;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal.show {
        display: flex;
    }

    .modal-content {
        background: #2a2a2a;
        border-radius: 12px;
        padding: 30px;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .modal-title {
        font-size: 24px;
        font-weight: 700;
        color: #ffa41f;
    }

    .btn-close {
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 24px;
        cursor: pointer;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #e0e0e0;
        font-weight: 600;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px;
        background: #1a1a1a;
        border: 1px solid #444;
        border-radius: 6px;
        color: #e0e0e0;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: #ffa41f;
    }

    .form-select {
        width: 100%;
        padding: 10px;
        background: #1a1a1a;
        border: 1px solid #444;
        border-radius: 6px;
        color: #e0e0e0;
        font-size: 14px;
    }

    .extensions-container {
        max-height: 200px;
        overflow-y: auto;
        background: #1a1a1a;
        border: 1px solid #444;
        border-radius: 6px;
        padding: 10px;
    }

    .extension-item {
        display: flex;
        align-items: center;
        padding: 8px;
        margin-bottom: 4px;
        border-radius: 4px;
    }

    .extension-item:hover {
        background: #2a2a2a;
    }

    .extension-item input[type="checkbox"] {
        margin-right: 10px;
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #ffa41f;
    }

    .search-extensions {
        margin-bottom: 10px;
    }

    .select-all-btn {
        padding: 8px 16px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .btn-submit {
        padding: 12px 30px;
        background: #ffa41f;
        color: #1a1a1a;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
    }

    .btn-submit:hover {
        background: #e69619;
    }

    .message {
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        display: none;
    }

    .message.success {
        background: #28a745;
        color: white;
        display: block;
    }

    .message.error {
        background: #dc3545;
        color: white;
        display: block;
    }
</style>

<div id="message" class="message"></div>

<div class="promo-header">
    <div>
        <p style="color: #9ca3af; margin-top: 8px;">Create and manage promotional discount codes</p>
    </div>
    <button class="btn-create-promo" onclick="openModal()">
        <i class="fa-solid fa-plus"></i> Create Promo Code
    </button>
</div>

<div class="promo-table-container">
    <table class="promo-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Discount</th>
                <th>Extensions</th>
                <th>Expiry Date</th>
                <th>Uses</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="promo-tbody">
            @forelse($promoCodes as $promo)
            <tr>
                <td><strong>{{ $promo->code }}</strong></td>
                <td>
                    <span class="badge badge-{{ $promo->discount_type }}">
                        {{ ucfirst($promo->discount_type) }}
                    </span>
                </td>
                <td>
                    @if($promo->discount_type === 'percentage')
                        {{ $promo->discount_value }}%
                    @else
                        ${{ number_format($promo->discount_value, 2) }}
                    @endif
                </td>
                <td>{{ $promo->extensions->count() }} TLDs</td>
                <td>{{ $promo->expire_date->format('M d, Y') }}</td>
                <td>
                    {{ $promo->current_uses }}
                    @if($promo->max_uses)
                        / {{ $promo->max_uses }}
                    @else
                        / ∞
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $promo->is_active ? 'active' : 'inactive' }}">
                        {{ $promo->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <button class="btn-action btn-edit" onclick='editPromo(@json($promo))'>
                        <i class="fa-solid fa-edit"></i>
                    </button>
                    <button class="btn-action btn-toggle" onclick="togglePromo({{ $promo->id }})">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                    <button class="btn-action btn-delete" onclick="deletePromo({{ $promo->id }})">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px; color: #9ca3af;">
                    No promo codes yet. Create your first promo code!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Promo Code Modal -->
<div id="promoModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Create Promo Code</h2>
            <button class="btn-close" onclick="closeModal()">&times;</button>
        </div>

        <form id="promoForm" onsubmit="savePromo(event)">
            <input type="hidden" id="promoId">

            <div class="form-group">
                <label class="form-label">Promo Code *</label>
                <input type="text" id="code" class="form-control" placeholder="e.g., SAVE20" required>
            </div>

            <div class="form-group">
                <label class="form-label">Discount Type *</label>
                <select id="discountType" class="form-select" required>
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount ($)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Discount Value *</label>
                <input type="number" id="discountValue" class="form-control" step="0.01" min="0" placeholder="e.g., 20" required>
            </div>

            <div class="form-group">
                <label class="form-label">Expire Date *</label>
                <input type="date" id="expireDate" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label">Max Uses (Optional)</label>
                <input type="number" id="maxUses" class="form-control" min="1" placeholder="Leave empty for unlimited">
            </div>

            <div class="form-group">
                <label class="form-label">Applicable Domain Extensions *</label>
                <p style="color: #9ca3af; font-size: 13px; margin-bottom: 8px;">
                    Enter extensions separated by commas (e.g., .com, .net, .org) or click "Select All"
                </p>
                <button type="button" class="select-all-btn" onclick="selectAllExtensions()">Select All Extensions</button>
                <textarea id="extensions" class="form-control" rows="4" placeholder="e.g., .com, .net, .org" style="margin-top: 10px; resize: vertical;"></textarea>
                <p style="color: #9ca3af; font-size: 12px; margin-top: 4px;">
                    Separate multiple extensions with commas
                </p>
            </div>

            <button type="submit" class="btn-submit">Save Promo Code</button>
        </form>
    </div>
</div>

<script>
    let editingId = null;

    // Common extensions list for "Select All"
    const commonExtensions = [
        '.com', '.net', '.org', '.info', '.biz', '.co', '.us', '.uk', '.ca', '.au',
        '.de', '.fr', '.it', '.es', '.nl', '.be', '.ch', '.at', '.se', '.no',
        '.dk', '.fi', '.pl', '.cz', '.ru', '.in', '.cn', '.jp', '.kr', '.sg',
        '.hk', '.tw', '.nz', '.mx', '.br', '.ar', '.cl', '.co.uk', '.co.nz',
        '.com.au', '.co.za', '.io', '.ai', '.app', '.dev', '.tech', '.online'
    ];

    function selectAllExtensions() {
        document.getElementById('extensions').value = commonExtensions.join(', ');
    }

    function openModal() {
        editingId = null;
        document.getElementById('modalTitle').textContent = 'Create Promo Code';
        document.getElementById('promoForm').reset();
        document.getElementById('promoId').value = '';
        document.getElementById('extensions').value = '';
        document.getElementById('promoModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('promoModal').classList.remove('show');
    }

    function editPromo(promo) {
        editingId = promo.id;
        document.getElementById('modalTitle').textContent = 'Edit Promo Code';
        document.getElementById('promoId').value = promo.id;
        document.getElementById('code').value = promo.code;
        document.getElementById('discountType').value = promo.discount_type;
        document.getElementById('discountValue').value = promo.discount_value;
        document.getElementById('expireDate').value = promo.expire_date;
        document.getElementById('maxUses').value = promo.max_uses || '';
        
        // Set extensions
        const extensionsList = promo.extensions.map(ext => ext.extension).join(', ');
        document.getElementById('extensions').value = extensionsList;
        
        document.getElementById('promoModal').classList.add('show');
    }

    function savePromo(event) {
        event.preventDefault();
        
        // Parse extensions from textarea
        const extensionsText = document.getElementById('extensions').value.trim();
        if (!extensionsText) {
            showMessage('Please enter at least one domain extension', 'error');
            return;
        }
        
        // Split by comma and clean up
        const selectedExtensions = extensionsText
            .split(',')
            .map(ext => ext.trim())
            .filter(ext => ext.length > 0)
            .map(ext => ext.startsWith('.') ? ext : '.' + ext); // Ensure dot prefix
        
        if (selectedExtensions.length === 0) {
            showMessage('Please enter at least one domain extension', 'error');
            return;
        }
        
        const data = {
            code: document.getElementById('code').value,
            discount_type: document.getElementById('discountType').value,
            discount_value: document.getElementById('discountValue').value,
            expire_date: document.getElementById('expireDate').value,
            max_uses: document.getElementById('maxUses').value || null,
            extensions: selectedExtensions,
            is_active: true
        };
        
        const url = editingId 
            ? `{{ url('/admin/promo-codes') }}/${editingId}`
            : '{{ url('/admin/promo-codes') }}';
        
        const method = editingId ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Promo code saved successfully!', 'success');
                closeModal();
                setTimeout(() => location.reload(), 1500);
            } else {
                showMessage(result.message || 'Failed to save promo code', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Failed to save promo code', 'error');
        });
    }

    function togglePromo(id) {
        fetch(`{{ url('/admin/promo-codes') }}/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Promo code status updated', 'success');
                setTimeout(() => location.reload(), 1000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Failed to update status', 'error');
        });
    }

    function deletePromo(id) {
        if (!confirm('Are you sure you want to delete this promo code?')) return;
        
        fetch(`{{ url('/admin/promo-codes') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Promo code deleted successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Failed to delete promo code', 'error');
        });
    }

    function showMessage(text, type) {
        const messageEl = document.getElementById('message');
        messageEl.textContent = text;
        messageEl.className = `message ${type}`;
        
        setTimeout(() => {
            messageEl.style.display = 'none';
        }, 3000);
    }
</script>
@endsection
