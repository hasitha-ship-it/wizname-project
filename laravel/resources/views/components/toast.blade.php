<!-- Toast Container -->
<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<style>
    /* Toast Notification Styles */
    .toast {
        min-width: 300px;
        max-width: 400px;
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: start;
        gap: 12px;
        animation: slideIn 0.3s ease-out;
        position: relative;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .toast.hiding {
        animation: slideOut 0.3s ease-out forwards;
    }
    
    .toast-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 14px;
    }
    
    .toast-content {
        flex: 1;
    }
    
    .toast-title {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 4px;
    }
    
    .toast-message {
        font-size: 13px;
        color: #9ca3af;
        line-height: 1.4;
    }
    
    .toast-close {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        padding: 0;
        font-size: 18px;
        line-height: 1;
        flex-shrink: 0;
    }
    
    .toast-close:hover {
        color: #ffffff;
    }
    
    /* Toast Types */
    .toast.success {
        border-left: 4px solid #10b981;
    }
    
    .toast.success .toast-icon {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .toast.success .toast-title {
        color: #10b981;
    }
    
    .toast.error {
        border-left: 4px solid #ef4444;
    }
    
    .toast.error .toast-icon {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .toast.error .toast-title {
        color: #ef4444;
    }
    
    .toast.warning {
        border-left: 4px solid #fbbf24;
    }
    
    .toast.warning .toast-icon {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .toast.warning .toast-title {
        color: #fbbf24;
    }
    
    .toast.info {
        border-left: 4px solid #3b82f6;
    }
    
    .toast.info .toast-icon {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .toast.info .toast-title {
        color: #3b82f6;
    }
</style>

<script>
    // Toast Notification System
    function showToast(message, type = 'success', title = '', duration = 5000) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        
        const toastId = 'toast-' + Date.now();
        
        // Define icons for each type
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-times-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        
        // Default titles
        const titles = {
            success: title || 'Success',
            error: title || 'Error',
            warning: title || 'Warning',
            info: title || 'Info'
        };
        
        // Create toast element
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fa-solid ${icons[type]}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">${titles[type]}</div>
                <div class="toast-message">${message}</div>
            </div>
            <button class="toast-close" onclick="hideToast('${toastId}')">
                <i class="fa-solid fa-times"></i>
            </button>
        `;
        
        container.appendChild(toast);
        
        // Auto dismiss
        if (duration > 0) {
            setTimeout(() => hideToast(toastId), duration);
        }
        
        return toastId;
    }
    
    function hideToast(toastId) {
        const toast = document.getElementById(toastId);
        if (!toast) return;
        
        toast.classList.add('hiding');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }
    
    // Show toast from session flash message (for Laravel redirects)
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('toast'))
            showToast(
                '{{ session('toast.message') }}',
                '{{ session('toast.type', 'success') }}',
                '{{ session('toast.title', '') }}'
            );
        @endif
    });
</script>
