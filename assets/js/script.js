// Library Management System - JavaScript

// Show confirmation before delete
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete this ${itemName}?`);
}

// Format date to YYYY-MM-DD
function formatDate(date) {
    const d = new Date(date);
    let month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [year, month, day].join('-');
}

// Get today's date
function getTodayDate() {
    return formatDate(new Date());
}

// Display toast notification
function showNotification(message, type = 'success') {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    const container = document.querySelector('.container-fluid');
    if (container) {
        const alertDiv = document.createElement('div');
        alertDiv.innerHTML = alertHTML;
        container.insertBefore(alertDiv.firstElementChild, container.firstChild);
    }
}

// Highlight active nav link
function highlightActiveNav() {
    const currentPage = window.location.pathname.split('/').pop() || 'dashboard.php';
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href').split('/').pop();
        if (href === currentPage || (currentPage === '' && href === 'dashboard.php')) {
            link.classList.add('active');
        }
    });
}

// Add smooth transitions
function addSmoothTransitions() {
    const links = document.querySelectorAll('a, button');
    links.forEach(link => {
        if (!link.hasAttribute('data-no-transition')) {
            link.style.transition = 'all 0.3s ease';
        }
    });
}

// Initialize tooltips (Bootstrap)
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    highlightActiveNav();
    addSmoothTransitions();
    initializeTooltips();
    
    // Add fade-in animation to main content
    const mainContent = document.querySelector('.main-content');
    if (mainContent) {
        mainContent.classList.add('fade-in');
    }
    
    // Handle sidebar active link with query params
    const urlParams = new URLSearchParams(window.location.search);
    const type = urlParams.get('type');
    if (type) {
        const reportLink = document.querySelector(`a[href*="reports.php?type=${type}"]`);
        if (reportLink) {
            reportLink.classList.add('active');
        }
    }
});

// Close all open modals when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        const modal = bootstrap.Modal.getInstance(event.target);
        if (modal) {
            modal.hide();
        }
    }
});
