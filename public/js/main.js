// Main JavaScript file for the reservation system

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Form validation enhancement
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Dynamic form interactions
    setupDynamicForms();
    
    // Search functionality
    setupSearchFilters();
    
    // Date picker enhancements
    setupDatePickers();
    
    // AJAX loading indicators
    setupAjaxIndicators();
});

// Setup dynamic form interactions
function setupDynamicForms() {
    // Room and date selection for reservation forms
    const roomSelect = document.getElementById('salle_id');
    const dateInput = document.getElementById('date_reservation');
    const slotSelect = document.getElementById('creneau_id');
    
    if (roomSelect && dateInput && slotSelect) {
        function loadAvailableSlots() {
            const roomId = roomSelect.value;
            const date = dateInput.value;
            
            if (roomId && date) {
                showLoading(slotSelect);
                
                // Determine the correct URL based on current page
                const currentPath = window.location.pathname;
                let url = '';
                
                if (currentPath.includes('employe')) {
                    url = `index.php?url=employe/getAvailableSlots&salle_id=${roomId}&date=${date}`;
                } else if (currentPath.includes('membre')) {
                    url = `index.php?url=membre/getAvailableSlots&salle_id=${roomId}&date=${date}`;
                }
                
                if (url) {
                    fetch(url)
                        .then(response => response.json())
                        .then(data => {
                            updateSlotSelect(slotSelect, data);
                        })
                        .catch(error => {
                            console.error('Error loading slots:', error);
                            showError(slotSelect, 'Erreur lors du chargement des créneaux');
                        });
                }
            } else {
                resetSlotSelect(slotSelect);
            }
        }
        
        roomSelect.addEventListener('change', loadAvailableSlots);
        dateInput.addEventListener('change', loadAvailableSlots);
    }
}

// Update slot select with available options
function updateSlotSelect(selectElement, slots) {
    selectElement.innerHTML = '<option value="">Sélectionner un créneau...</option>';
    selectElement.disabled = false;
    
    if (slots.length === 0) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'Aucun créneau disponible';
        option.disabled = true;
        selectElement.appendChild(option);
    } else {
        slots.forEach(slot => {
            const option = document.createElement('option');
            option.value = slot.id;
            option.textContent = `${slot.libelle} (${slot.heure_debut} - ${slot.heure_fin})`;
            selectElement.appendChild(option);
        });
    }
}

// Reset slot select to default state
function resetSlotSelect(selectElement) {
    selectElement.innerHTML = '<option value="">Sélectionner d\'abord une salle et une date...</option>';
    selectElement.disabled = true;
}

// Show loading state in select
function showLoading(selectElement) {
    selectElement.innerHTML = '<option value="">Chargement...</option>';
    selectElement.disabled = true;
}

// Show error state in select
function showError(selectElement, message) {
    selectElement.innerHTML = `<option value="">${message}</option>`;
    selectElement.disabled = true;
}

// Setup search filters
function setupSearchFilters() {
    const searchInputs = document.querySelectorAll('input[name="search"], select[name="type"]');
    
    searchInputs.forEach(input => {
        // Add debounced search for text inputs
        if (input.type === 'text' && input.name === 'search') {
            let timeout;
            input.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    // Trigger form submission
                    const form = input.closest('form');
                    if (form) {
                        form.submit();
                    }
                }, 500);
            });
        }
        
        // Immediate search for select inputs
        if (input.tagName === 'SELECT') {
            input.addEventListener('change', function() {
                const form = input.closest('form');
                if (form) {
                    form.submit();
                }
            });
        }
    });
}

// Setup date pickers
function setupDatePickers() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        input.setAttribute('min', today);
        
        // Add date change handlers
        input.addEventListener('change', function() {
            // Trigger related form updates
            const event = new Event('dateChange');
            input.dispatchEvent(event);
        });
    });
}

// Setup AJAX loading indicators
function setupAjaxIndicators() {
    // Add loading state to buttons during AJAX requests
    const buttons = document.querySelectorAll('.btn[data-ajax="true"]');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const originalText = button.innerHTML;
            button.innerHTML = '<span class="spinner"></span> Chargement...';
            button.disabled = true;
            
            // Simulate AJAX completion (replace with actual AJAX logic)
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        });
    });
}

// Utility functions
function showLoadingSpinner(element) {
    element.innerHTML = '<div class="spinner"></div>';
}

function hideLoadingSpinner(element, content) {
    element.innerHTML = content;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}

function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// CSRF token handling
function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
           document.querySelector('input[name="csrf_token"]')?.value;
}

// Form validation helpers
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone);
}

// Toast notification system
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast, {
        autohide: true,
        delay: 5000
    });
    
    bsToast.show();
    
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '1050';
    document.body.appendChild(container);
    return container;
}

// Export functions for global use
window.ReservationSystem = {
    showToast,
    confirmAction,
    formatDate,
    formatTime,
    validateEmail,
    validatePhone,
    getCSRFToken
};
