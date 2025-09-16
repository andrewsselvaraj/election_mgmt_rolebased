// Election Management System JavaScript

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showAlert('Please fill in all required fields.', 'warning');
            }
        });
    }
}

// Show alert message
function showAlert(message, type = 'info') {
    const alertContainer = document.createElement('div');
    alertContainer.className = `alert alert-${type} alert-dismissible fade show`;
    alertContainer.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alertContainer, container.firstChild);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alertContainer);
            bsAlert.close();
        }, 5000);
    }
}

// Confirm delete action
function confirmDelete(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Search functionality
function initializeSearch() {
    const searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const table = this.closest('.card').querySelector('table');
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(function(row) {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        });
    });
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Status badge colors
function getStatusBadgeClass(status, type = 'status') {
    const statusMap = {
        'status': {
            'active': 'status-active',
            'inactive': 'status-inactive',
            'pending': 'status-pending',
            'suspended': 'status-inactive'
        },
        'election': {
            'elected': 'election-elected',
            'contesting': 'election-contesting',
            'defeated': 'election-defeated',
            'withdrawn': 'election-withdrawn'
        },
        'verification': {
            'verified': 'status-verified',
            'pending': 'status-pending',
            'rejected': 'status-rejected'
        }
    };
    
    return statusMap[type] && statusMap[type][status] ? statusMap[type][status] : 'status-pending';
}

// Mobile tab functionality
function initializeMobileTabs() {
    const mobileTabNavs = document.querySelectorAll('.mobile-tab-nav .nav-link');
    mobileTabNavs.forEach(function(navLink) {
        navLink.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all nav links
            mobileTabNavs.forEach(function(nav) {
                nav.classList.remove('active');
            });
            
            // Add active class to clicked nav link
            this.classList.add('active');
            
            // Hide all tab content
            const allTabContent = document.querySelectorAll('.mobile-tab-content');
            allTabContent.forEach(function(content) {
                content.classList.remove('active', 'show');
            });
            
            // Show target tab content
            const targetId = this.getAttribute('data-bs-target');
            const targetContent = document.querySelector(targetId);
            if (targetContent) {
                targetContent.classList.add('active', 'show');
            }
        });
    });
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeSearch();
    initializeTooltips();
    initializeMobileTabs();
    
    // Add search inputs to tables
    const tables = document.querySelectorAll('.table');
    tables.forEach(function(table) {
        const card = table.closest('.card');
        if (card && !card.querySelector('.search-input')) {
            const searchContainer = document.createElement('div');
            searchContainer.className = 'mb-3';
            searchContainer.innerHTML = `
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control search-input" placeholder="Search...">
                </div>
            `;
            card.querySelector('.card-body').insertBefore(searchContainer, table);
        }
    });
});

// Export functions for global use
window.ElectionManagement = {
    showAlert: showAlert,
    confirmDelete: confirmDelete,
    getStatusBadgeClass: getStatusBadgeClass
};
