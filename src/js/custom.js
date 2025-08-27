/**
 * Custom JavaScript for MSP Preventivi
 */

// Global functions
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    initTooltips();

    // Initialize form validation
    initFormValidation();

    // Initialize responsive navigation
    initResponsiveNav();

    // Auto-hide alerts after 5 seconds
    autoHideAlerts();
});

function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });
}

function initResponsiveNav() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const sidebar = document.querySelector('.sidebar');

    if (navbarToggler && sidebar) {
        navbarToggler.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (!sidebar.contains(event.target) && !navbarToggler.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
}

function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

// Utility functions for forms
function showLoading(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Caricamento...';
    button.disabled = true;

    // Store original text for later restoration
    button.setAttribute('data-original-text', originalText);
}

function hideLoading(button) {
    const originalText = button.getAttribute('data-original-text');
    if (originalText) {
        button.innerHTML = originalText;
    }
    button.disabled = false;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('it-IT', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
}

function calculateTotal(inputs, target) {
    let total = 0;
    inputs.forEach(function(input) {
        const value = parseFloat(input.value) || 0;
        total += value;
    });

    if (target) {
        target.value = formatCurrency(total);
    }

    return total;
}

// Wizard specific functions
function nextStep(currentStep, nextStepId) {
    // Validate current step
    if (!validateStep(currentStep)) {
        return false;
    }

    // Hide current step
    document.getElementById('step-' + currentStep).style.display = 'none';

    // Show next step
    document.getElementById('step-' + nextStepId).style.display = 'block';

    // Update progress
    updateWizardProgress(currentStep, nextStepId);

    return true;
}

function previousStep(currentStep, prevStepId) {
    // Hide current step
    document.getElementById('step-' + currentStep).style.display = 'none';

    // Show previous step
    document.getElementById('step-' + prevStepId).style.display = 'block';

    // Update progress
    updateWizardProgress(currentStep, prevStepId);
}

function validateStep(stepNumber) {
    const step = document.getElementById('step-' + stepNumber);
    const requiredFields = step.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });

    return isValid;
}

function updateWizardProgress(currentStep, newStep) {
    // Update step indicators
    const currentIndicator = document.querySelector('.wizard-step[data-step="' + currentStep + '"]');
    const newIndicator = document.querySelector('.wizard-step[data-step="' + newStep + '"]');

    if (currentIndicator) {
        currentIndicator.classList.remove('active');
        if (newStep > currentStep) {
            currentIndicator.classList.add('completed');
        }
    }

    if (newIndicator) {
        newIndicator.classList.add('active');
    }
}

// AJAX helper functions
function makeRequest(url, method = 'GET', data = null) {
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url);

        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                resolve(JSON.parse(xhr.responseText));
            } else {
                reject(new Error(xhr.statusText));
            }
        };

        xhr.onerror = function() {
            reject(new Error('Network error'));
        };

        if (data) {
            xhr.send(JSON.stringify(data));
        } else {
            xhr.send();
        }
    });
}

// Device points calculator
function calculateDevicePoints() {
    const deviceInputs = document.querySelectorAll('.device-input');
    let totalPoints = 0;

    deviceInputs.forEach(function(input) {
        const quantity = parseInt(input.value) || 0;
        const points = parseInt(input.getAttribute('data-points')) || 0;
        totalPoints += quantity * points;
    });

    // Update total points display
    const totalDisplay = document.getElementById('total-points');
    if (totalDisplay) {
        totalDisplay.textContent = totalPoints;
    }

    return totalPoints;
}

// Real-time form updates
function initRealTimeUpdates() {
    // Device quantity changes
    document.addEventListener('input', function(event) {
        if (event.target.classList.contains('device-input')) {
            calculateDevicePoints();
        }
    });

    // Contract selection changes
    document.addEventListener('change', function(event) {
        if (event.target.name === 'msp_contract') {
            updateContractDetails(event.target.value);
        }
    });
}

function updateContractDetails(contractId) {
    // This would make an AJAX call to get contract details
    // For now, just show/hide relevant sections
    const rmmSection = document.getElementById('rmm-section');

    if (contractId >= 2 && rmmSection) { // Medium and Premium contracts
        rmmSection.style.display = 'block';
    } else if (rmmSection) {
        rmmSection.style.display = 'none';
    }
}

// Initialize real-time updates when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initRealTimeUpdates();
});