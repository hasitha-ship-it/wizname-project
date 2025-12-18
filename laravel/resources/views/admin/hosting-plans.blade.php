@extends('layouts.admin')

@section('title', 'Hosting Plans Management')
@section('page-title', 'Hosting Plans')

@section('content')
<style>
    .toggle-container {
        display: flex;
        gap: 0;
        background: #2a2a2a;
        border-radius: 8px;
        padding: 4px;
        margin-bottom: 30px;
        width: fit-content;
    }

    .toggle-btn {
        padding: 12px 40px;
        background: transparent;
        color: #888;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .toggle-btn.active {
        background: #ffa41f;
        color: #1a1a1a;
    }

    .table-container {
        background: #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        overflow-x: auto;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    thead {
        background: #333;
    }

    th {
        padding: 15px 10px;
        text-align: left;
        color: #ffa41f;
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #444;
    }

    td {
        padding: 12px 10px;
        border-bottom: 1px solid #333;
    }

    tbody tr:hover {
        background: #333;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 8px;
        background: #1a1a1a;
        border: 1px solid #444;
        border-radius: 4px;
        color: #e0e0e0;
        font-size: 14px;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
        outline: none;
        border-color: #ffa41f;
    }

    input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #ffa41f;
    }

    .btn-delete {
        padding: 6px 12px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.3s;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .actions-bar {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .btn-add {
        padding: 12px 30px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-add:hover {
        background: #218838;
    }

    .btn-save {
        padding: 12px 30px;
        background: #ffa41f;
        color: #1a1a1a;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-save:hover {
        background: #e69619;
    }

    .hidden {
        display: none;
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

    @media (max-width: 768px) {
        .table-container {
            padding: 10px;
        }

        th, td {
            padding: 8px 5px;
            font-size: 12px;
        }

        input[type="text"],
        input[type="number"] {
            padding: 6px;
            font-size: 12px;
        }
    }
</style>

<div id="message" class="message"></div>

<div class="toggle-container">
    <button class="toggle-btn active" onclick="switchType('shared')">Shared Hosting</button>
    <button class="toggle-btn" onclick="switchType('dedicated')">Dedicated Hosting</button>
</div>

<!-- Shared Hosting Table -->
<div id="shared-table" class="table-container">
    <table>
        <thead>
            <tr>
                <th>Plan Name</th>
                <th>SSD Storage</th>
                <th>Bandwidth</th>
                <th>Websites</th>
                <th>Free SSL</th>
                <th>Daily Backup</th>
                <th>Priority Support</th>
                <th>Monthly Price</th>
                <th>Yearly Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="shared-tbody">
            <!-- Rows will be added dynamically -->
        </tbody>
    </table>
</div>

<!-- Dedicated Hosting Table -->
<div id="dedicated-table" class="table-container hidden">
    <table>
        <thead>
            <tr>
                <th>Server Name</th>
                <th>RAM</th>
                <th>Storage</th>
                <th>Bandwidth</th>
                <th>Monthly Price</th>
                <th>Yearly Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="dedicated-tbody">
            <!-- Rows will be added dynamically -->
        </tbody>
    </table>
</div>

<div class="actions-bar">
    <button class="btn-add" onclick="addRow()">+ Add New Plan</button>
    <button class="btn-save" onclick="saveAll()">Save All Changes</button>
</div>

<script>
    let currentType = 'shared';
    let plans = { shared: [], dedicated: [] };

    // Load plans on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadPlans('shared');
        loadPlans('dedicated');
    });

    function switchType(type) {
        currentType = type;
        
        // Update toggle buttons
        document.querySelectorAll('.toggle-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
        
        // Show/hide tables
        if (type === 'shared') {
            document.getElementById('shared-table').classList.remove('hidden');
            document.getElementById('dedicated-table').classList.add('hidden');
        } else {
            document.getElementById('shared-table').classList.add('hidden');
            document.getElementById('dedicated-table').classList.remove('hidden');
        }
    }

    function loadPlans(type) {
        fetch(`{{ url('/admin/hosting/plans/get') }}/${type}`)
            .then(response => response.json())
            .then(data => {
                plans[type] = data;
                renderTable(type);
            })
            .catch(error => {
                console.error('Error loading plans:', error);
            });
    }

    function renderTable(type) {
        const tbody = document.getElementById(`${type}-tbody`);
        tbody.innerHTML = '';
        
        plans[type].forEach((plan, index) => {
            const row = createRow(type, plan, index);
            tbody.appendChild(row);
        });
    }

    function createRow(type, plan = {}, index = null) {
        const row = document.createElement('tr');
        row.dataset.id = plan.id || '';
        row.dataset.index = index !== null ? index : plans[type].length;
        
        if (type === 'shared') {
            row.innerHTML = `
                <td><input type="text" name="name" value="${plan.name || ''}" placeholder="e.g., Basic Shared"></td>
                <td><input type="text" name="ssd_storage" value="${plan.ssd_storage || ''}" placeholder="e.g., 10 GB SSD"></td>
                <td><input type="text" name="bandwidth" value="${plan.bandwidth || ''}" placeholder="e.g., 100 GB"></td>
                <td><input type="text" name="websites" value="${plan.websites || ''}" placeholder="e.g., 1 Website"></td>
                <td><input type="checkbox" name="free_ssl" ${plan.free_ssl ? 'checked' : ''}></td>
                <td><input type="checkbox" name="daily_backup" ${plan.daily_backup ? 'checked' : ''}></td>
                <td><input type="checkbox" name="priority_support" ${plan.priority_support ? 'checked' : ''}></td>
                <td><input type="number" name="monthly_price" value="${plan.monthly_price || ''}" placeholder="0.00" step="0.01"></td>
                <td><input type="number" name="yearly_price" value="${plan.yearly_price || ''}" placeholder="0.00" step="0.01"></td>
                <td><button class="btn-delete" onclick="deleteRow(this, '${plan.id || ''}')">Delete</button></td>
            `;
        } else {
            row.innerHTML = `
                <td><input type="text" name="name" value="${plan.name || ''}" placeholder="e.g., Dual Xeon 5150"></td>
                <td><input type="text" name="ram" value="${plan.ram || ''}" placeholder="e.g., 16GB DDR2 ECC"></td>
                <td><input type="text" name="storage" value="${plan.storage || ''}" placeholder="e.g., 1TB HDD"></td>
                <td><input type="text" name="bandwidth" value="${plan.bandwidth || ''}" placeholder="e.g., 1Gbit unmetered"></td>
                <td><input type="number" name="monthly_price" value="${plan.monthly_price || ''}" placeholder="0.00" step="0.01"></td>
                <td><input type="number" name="yearly_price" value="${plan.yearly_price || ''}" placeholder="0.00" step="0.01"></td>
                <td><button class="btn-delete" onclick="deleteRow(this, '${plan.id || ''}')">Delete</button></td>
            `;
        }
        
        return row;
    }

    function addRow() {
        const tbody = document.getElementById(`${currentType}-tbody`);
        const row = createRow(currentType);
        tbody.appendChild(row);
    }

    function deleteRow(button, id) {
        if (id) {
            // Delete from database
            if (confirm('Are you sure you want to delete this plan?')) {
                fetch(`{{ url('/admin/hosting/plans') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.closest('tr').remove();
                        showMessage('Plan deleted successfully', 'success');
                        loadPlans(currentType);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showMessage('Failed to delete plan', 'error');
                });
            }
        } else {
            // Just remove the row (not saved yet)
            button.closest('tr').remove();
        }
    }

    function saveAll() {
        const tbody = document.getElementById(`${currentType}-tbody`);
        const rows = tbody.querySelectorAll('tr');
        const promises = [];
        
        rows.forEach(row => {
            const data = getRowData(row);
            const id = row.dataset.id;
            
            console.log('Saving row data:', data);
            
            if (id) {
                // Update existing
                promises.push(
                    fetch(`{{ url('/admin/hosting/plans') }}/${id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(data)
                    })
                );
            } else {
                // Create new
                data.type = currentType;
                promises.push(
                    fetch('{{ url('/admin/hosting/plans') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(data)
                    })
                );
            }
        });
        
        Promise.all(promises)
            .then(responses => {
                // Check if any response is not ok
                const errorResponse = responses.find(r => !r.ok);
                if (errorResponse) {
                    return errorResponse.text().then(text => {
                        console.error('Error response:', text);
                        try {
                            const json = JSON.parse(text);
                            throw new Error(json.message || 'Failed to save');
                        } catch (e) {
                            throw new Error('Server error: ' + errorResponse.status + ' - Check if you are logged in');
                        }
                    });
                }
                return Promise.all(responses.map(r => r.json()));
            })
            .then(results => {
                showMessage('All changes saved successfully!', 'success');
                loadPlans(currentType);
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Failed to save changes: ' + error.message, 'error');
            });
    }

    function getRowData(row) {
        const data = {};
        const inputs = row.querySelectorAll('input');
        
        inputs.forEach(input => {
            if (input.type === 'checkbox') {
                data[input.name] = input.checked;
            } else {
                data[input.name] = input.value;
            }
        });
        
        return data;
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
