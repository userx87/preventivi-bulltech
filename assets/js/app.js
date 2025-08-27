/**
 * Bulltech MSP Quote System - Main JavaScript File
 * Modular functions for frontend functionality
 */

// Main Application Object
const BulltechApp = {
  // Configuration
  config: {
    apiBaseUrl: '/api',
    currency: 'EUR',
    dateFormat: 'DD/MM/YYYY'
  },

  // Initialize application
  init() {
    this.setupEventListeners();
    this.initializeComponents();
    this.loadUserData();
  },

  // Setup global event listeners
  setupEventListeners() {
    // User menu toggle
    const userMenuToggle = document.querySelector('.user-menu-toggle');
    const userMenuDropdown = document.querySelector('.user-menu-dropdown');
    
    if (userMenuToggle && userMenuDropdown) {
      userMenuToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        userMenuDropdown.classList.toggle('active');
      });

      // Close menu when clicking outside
      document.addEventListener('click', () => {
        userMenuDropdown.classList.remove('active');
      });
    }

    // Form validation on submit
    const forms = document.querySelectorAll('form[data-validate="true"]');
    forms.forEach(form => {
      form.addEventListener('submit', (e) => {
        if (!this.validateForm(form)) {
          e.preventDefault();
        }
      });
    });

    // Modal functionality
    this.initModals();
  },

  // Initialize components
  initializeComponents() {
    // Initialize tooltips
    this.initTooltips();
    
    // Initialize date pickers
    this.initDatePickers();
    
    // Initialize select components
    this.initSelectComponents();
  },

  // Load user data - Demo mode for GitHub Pages
  async loadUserData() {
    try {
      // Load from localStorage instead of API
      const userData = localStorage.getItem('user_data');
      if (userData) {
        const parsedData = JSON.parse(userData);
        this.updateUserInterface(parsedData);
      } else {
        // Create default demo user data
        const defaultUserData = {
          name: 'Demo User',
          email: 'demo@bulltech.com',
          role: 'demo_user'
        };
        localStorage.setItem('user_data', JSON.stringify(defaultUserData));
        this.updateUserInterface(defaultUserData);
      }
    } catch (error) {
      console.error('Failed to load user data:', error);
    }
  },

  // Update user interface with user data
  updateUserInterface(userData) {
    const userNameElements = document.querySelectorAll('[data-user-name]');
    userNameElements.forEach(el => {
      el.textContent = userData.name;
    });

    const userEmailElements = document.querySelectorAll('[data-user-email]');
    userEmailElements.forEach(el => {
      el.textContent = userData.email;
    });
  }
};

// Authentication Module
BulltechApp.auth = {
  // Login function - Demo mode for GitHub Pages
  async login(email, password, rememberMe = false) {
    try {
      this.showLoader();

      // Demo authentication - accept any credentials
      if (email && password && password.length >= 6) {
        // Generate demo token
        const demoToken = 'demo_token_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        const userData = {
          name: email.includes('@') ? email.split('@')[0] : email,
          email: email,
          role: 'demo_user',
          login_time: new Date().toISOString()
        };

        // Store authentication data
        localStorage.setItem('auth_token', demoToken);
        localStorage.setItem('user_data', JSON.stringify(userData));
        if (rememberMe) {
          localStorage.setItem('remember_login', 'true');
        }

        this.showSuccess('Login successful! Redirecting...');

        setTimeout(() => {
          window.location.href = 'quotes.html';
        }, 1000);
      } else {
        this.showError('Please enter valid credentials (password must be at least 6 characters)');
      }
    } catch (error) {
      this.showError('Login error. Please try again.');
      console.error('Login error:', error);
    } finally {
      this.hideLoader();
    }
  },

  // Logout function - Demo mode for GitHub Pages
  async logout() {
    try {
      // Demo logout - just clear local storage
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user_data');
      localStorage.removeItem('remember_login');

      // Clear any quote data
      localStorage.removeItem('current_quote');
      localStorage.removeItem('quote_wizard_data');

      this.showSuccess('Logged out successfully');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      // Redirect to login page
      setTimeout(() => {
        window.location.href = 'index.html';
      }, 500);
    }
  },

  // Check if user is authenticated
  isAuthenticated() {
    const token = localStorage.getItem('auth_token');

    // For GitHub Pages and localhost, enable demo mode
    const isDemoMode = window.location.hostname === 'localhost' ||
                      window.location.hostname === '127.0.0.1' ||
                      window.location.hostname.includes('github.io') ||
                      window.location.hostname.includes('github.com');

    // Allow demo mode for testing - create demo token if none exists
    if (isDemoMode && !token) {
      // Set up demo auth
      localStorage.setItem('auth_token', 'demo_token_' + Date.now());
      localStorage.setItem('user_data', JSON.stringify({
        name: 'Demo User',
        email: 'demo@bulltech.com',
        role: 'demo_user',
        login_time: new Date().toISOString()
      }));
      return true;
    }

    return !!token;
  },

  // Show loader
  showLoader() {
    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner"></span> Logging in...';
    }
  },

  // Hide loader
  hideLoader() {
    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Sign In';
    }
  },

  // Show success message
  showSuccess(message) {
    BulltechApp.notifications.show(message, 'success');
  },

  // Show error message
  showError(message) {
    BulltechApp.notifications.show(message, 'error');
  }
};

// API Module
BulltechApp.api = {
  // GET request
  async get(endpoint) {
    return this.request('GET', endpoint);
  },

  // POST request
  async post(endpoint, data = {}) {
    return this.request('POST', endpoint, data);
  },

  // PUT request
  async put(endpoint, data = {}) {
    return this.request('PUT', endpoint, data);
  },

  // DELETE request
  async delete(endpoint) {
    return this.request('DELETE', endpoint);
  },

  // Generic request method
  async request(method, endpoint, data = null) {
    const url = BulltechApp.config.apiBaseUrl + endpoint;
    const token = localStorage.getItem('auth_token');
    
    const options = {
      method,
      headers: {
        'Content-Type': 'application/json',
        ...(token && { 'Authorization': `Bearer ${token}` })
      }
    };

    if (data && (method === 'POST' || method === 'PUT')) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(url, options);
      const result = await response.json();
      
      if (!response.ok) {
        if (response.status === 401) {
          BulltechApp.auth.logout();
          return;
        }
        throw new Error(result.message || 'API request failed');
      }
      
      return result;
    } catch (error) {
      console.error('API Error:', error);
      throw error;
    }
  }
};

// Form Validation Module
BulltechApp.validation = {
  // Validate entire form
  validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
      if (!this.validateField(input)) {
        isValid = false;
      }
    });

    return isValid;
  },

  // Validate individual field
  validateField(field) {
    const value = field.value.trim();
    const type = field.type;
    const required = field.hasAttribute('required');
    let isValid = true;
    let errorMessage = '';

    // Clear previous errors
    this.clearFieldError(field);

    // Required validation
    if (required && !value) {
      isValid = false;
      errorMessage = 'This field is required';
    }

    // Email validation
    else if (type === 'email' && value) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
      }
    }

    // Password validation
    else if (type === 'password' && value) {
      if (value.length < 6) {
        isValid = false;
        errorMessage = 'Password must be at least 6 characters long';
      }
    }

    // Number validation
    else if (type === 'number' && value) {
      const min = field.getAttribute('min');
      const max = field.getAttribute('max');
      
      if (min && parseFloat(value) < parseFloat(min)) {
        isValid = false;
        errorMessage = `Value must be at least ${min}`;
      }
      
      if (max && parseFloat(value) > parseFloat(max)) {
        isValid = false;
        errorMessage = `Value must not exceed ${max}`;
      }
    }

    if (!isValid) {
      this.showFieldError(field, errorMessage);
    }

    return isValid;
  },

  // Show field error
  showFieldError(field, message) {
    field.classList.add('error');
    
    let errorElement = field.parentNode.querySelector('.form-error');
    if (!errorElement) {
      errorElement = document.createElement('div');
      errorElement.className = 'form-error';
      field.parentNode.appendChild(errorElement);
    }
    
    errorElement.textContent = message;
  },

  // Clear field error
  clearFieldError(field) {
    field.classList.remove('error');
    const errorElement = field.parentNode.querySelector('.form-error');
    if (errorElement) {
      errorElement.remove();
    }
  }
};

// Add validateForm method to main app
BulltechApp.validateForm = BulltechApp.validation.validateForm.bind(BulltechApp.validation);

// Quote Wizard Module
BulltechApp.quoteWizard = {
  currentStep: 1,
  totalSteps: 6,
  isInitialized: false,
  data: {
    client: null,
    contract: null,
    devices: {},
    services: [],
    hourPackage: null
  },

  // Initialize wizard
  init() {
    this.updateProgressBar();
    this.updateStepDisplay();
    this.setupStepNavigation();
    this.setupFormHandlers();
    this.initializeFormData();
  },

  // Update progress bar
  updateProgressBar() {
    const progressBar = document.querySelector('.progress-bar');
    const percentage = (this.currentStep / this.totalSteps) * 100;
    
    if (progressBar) {
      progressBar.style.width = `${percentage}%`;
    }
  },

  // Update step display
  updateStepDisplay() {
    // Save current form data before switching (but only if we've actually initialized)
    if (this.isInitialized) {
      this.saveCurrentStepData();
    }

    // Hide all steps
    const steps = document.querySelectorAll('.wizard-step');
    steps.forEach(step => {
      step.style.display = 'none';
    });

    // Show current step
    const currentStepElement = document.querySelector(`[data-step="${this.currentStep}"]`);
    if (currentStepElement) {
      currentStepElement.style.display = 'block';
    }

    // Restore form data for current step (but only if we have data to restore)
    if (this.isInitialized) {
      this.restoreCurrentStepData();
    }

    // Update step indicators
    const stepIndicators = document.querySelectorAll('.step');
    stepIndicators.forEach((indicator, index) => {
      indicator.classList.remove('active', 'completed');
      
      if (index + 1 < this.currentStep) {
        indicator.classList.add('completed');
      } else if (index + 1 === this.currentStep) {
        indicator.classList.add('active');
      }
    });

    // Update navigation buttons
    this.updateNavigationButtons();
    
    // Mark as initialized after first display update
    this.isInitialized = true;
  },

  // Update navigation buttons
  updateNavigationButtons() {
    const prevBtn = document.querySelector('#prevStep');
    const nextBtn = document.querySelector('#nextStep');
    
    if (prevBtn) {
      prevBtn.style.display = this.currentStep === 1 ? 'none' : 'inline-flex';
    }
    
    if (nextBtn) {
      nextBtn.textContent = this.currentStep === this.totalSteps ? 'Genera Preventivo' : 'Passo Successivo';
    }
  },

  // Setup step navigation
  setupStepNavigation() {
    const prevBtn = document.querySelector('#prevStep');
    const nextBtn = document.querySelector('#nextStep');
    
    if (prevBtn) {
      prevBtn.addEventListener('click', () => this.previousStep());
    }
    
    if (nextBtn) {
      nextBtn.addEventListener('click', () => this.nextStep());
    }
  },

  // Setup form handlers
  setupFormHandlers() {
    // Client selection
    const clientSelect = document.querySelector('#clientSelect');
    if (clientSelect) {
      clientSelect.addEventListener('change', (e) => {
        this.data.client = e.target.value;
      });
    }

    // Contract selection
    const contractInputs = document.querySelectorAll('input[name="contract"]');
    contractInputs.forEach(input => {
      input.addEventListener('change', (e) => {
        this.data.contract = e.target.value;
        this.updateDeviceOptions();
      });
    });

    // Device quantities
    const deviceInputs = document.querySelectorAll('input[name^="device_"]');
    deviceInputs.forEach(input => {
      input.addEventListener('change', async (e) => {
        const deviceId = e.target.name.replace('device_', '');
        this.data.devices[deviceId] = parseInt(e.target.value) || 0;
        await this.updatePricing();
      });
    });

    // Additional services
    const serviceCheckboxes = document.querySelectorAll('input[name="services[]"]');
    serviceCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', async (e) => {
        if (e.target.checked) {
          this.data.services.push(e.target.value);
        } else {
          const index = this.data.services.indexOf(e.target.value);
          if (index > -1) {
            this.data.services.splice(index, 1);
          }
        }
        await this.updatePricing();
      });
    });
  },

  // Go to next step
  async nextStep() {
    if (!this.validateCurrentStep()) {
      return;
    }

    if (this.currentStep === this.totalSteps) {
      await this.generateQuote();
    } else {
      this.currentStep++;
      this.updateProgressBar();
      this.updateStepDisplay();
    }
  },

  // Go to previous step
  previousStep() {
    if (this.currentStep > 1) {
      this.currentStep--;
      this.updateProgressBar();
      this.updateStepDisplay();
    }
  },

  // Validate current step
  validateCurrentStep() {
    const currentStepElement = document.querySelector(`[data-step="${this.currentStep}"]`);
    if (!currentStepElement) return true;

    let isValid = true;

    // Step-specific validation
    switch (this.currentStep) {
      case 1:
        // Client selection validation
        const clientSelect = currentStepElement.querySelector('#clientSelect');
        if (clientSelect && !clientSelect.value) {
          BulltechApp.notifications.show('Please select a client before proceeding.', 'error');
          isValid = false;
        }
        break;
        
      case 2:
        // Contract selection validation
        const contractInputs = currentStepElement.querySelectorAll('input[name="contract"]');
        const contractSelected = Array.from(contractInputs).some(input => input.checked);
        if (!contractSelected) {
          BulltechApp.notifications.show('Please select an MSP contract before proceeding.', 'error');
          isValid = false;
        }
        break;
        
      case 3:
        // Device configuration validation
        const deviceInputs = currentStepElement.querySelectorAll('input[name^="device_"]');
        const totalDevices = Array.from(deviceInputs).reduce((sum, input) => {
          return sum + (parseInt(input.value) || 0);
        }, 0);
        if (totalDevices === 0) {
          BulltechApp.notifications.show('Please specify at least one device before proceeding.', 'error');
          isValid = false;
        }
        break;
        
      case 4:
        // Additional services validation - Step 4 is optional, always allow progression
        // Services are optional, so no validation required
        isValid = true;
        break;
        
      case 5:
        // Monte Ore step - validation is optional, allow progression without selection
        isValid = true;
        break;
        
      case 6:
        // Final summary step - no specific validation needed
        isValid = true;
        break;
        
      default:
        // Generic validation for other steps
        const requiredFields = currentStepElement.querySelectorAll('[required]');
        requiredFields.forEach(field => {
          if (!BulltechApp.validation.validateField(field)) {
            isValid = false;
          }
        });
        break;
    }

    return isValid;
  },

  // Update device options based on contract
  updateDeviceOptions() {
    // This would be implemented based on the specific contract requirements
    console.log('Updating device options for contract:', this.data.contract);
  },

  // Update pricing calculations
  async updatePricing() {
    try {
      // Prepare data for points calculator
      const devices = [];
      Object.entries(this.data.devices).forEach(([deviceId, quantity]) => {
        if (quantity > 0) {
          devices.push({
            id: parseInt(deviceId),
            quantity: quantity
          });
        }
      });

      // Only calculate if we have devices and a contract
      if (devices.length === 0 || !this.data.contract) {
        return;
      }

      const calculationData = {
        devices: devices,
        services: this.data.services,
        contract_id: parseInt(this.data.contract),
        hour_package_id: this.data.hourPackage ? parseInt(this.data.hourPackage) : 0
      };

      // Demo calculation - simulate points calculator
      const demoResponse = {
        success: true,
        calculation: {
          devices: {
            total_points: Math.floor(Math.random() * 100) + 50,
            extra_points_cost: Math.floor(Math.random() * 5000) + 1000
          },
          services: {
            total: Math.floor(Math.random() * 3000) + 500
          },
          contract: {
            base_price: 15000
          },
          summary: {
            monthly_total: Math.floor(Math.random() * 20000) + 10000,
            annual_total: Math.floor(Math.random() * 200000) + 100000
          }
        }
      };

      this.displayCalculationResults(demoResponse.calculation);
    } catch (error) {
      console.error('Pricing calculation error:', error);
    }
  },

  // Display calculation results
  displayCalculationResults(calculation) {
    // Update total points display
    const totalPointsElement = document.querySelector('#totalPoints');
    if (totalPointsElement) {
      totalPointsElement.textContent = calculation.devices.total_points;
    }

    // Update monthly total display
    const monthlyTotalElement = document.querySelector('#monthlyTotal');
    if (monthlyTotalElement) {
      monthlyTotalElement.textContent = this.formatCurrency(calculation.summary.monthly_total);
    }

    // Update annual total display
    const annualTotalElement = document.querySelector('#annualTotal');
    if (annualTotalElement) {
      annualTotalElement.textContent = this.formatCurrency(calculation.summary.annual_total);
    }

    // Update contract base price
    const contractBaseElement = document.querySelector('#contractBase');
    if (contractBaseElement) {
      contractBaseElement.textContent = this.formatCurrency(calculation.contract.base_price);
    }

    // Update extra points cost
    const extraPointsElement = document.querySelector('#extraPointsCost');
    if (extraPointsElement) {
      extraPointsElement.textContent = this.formatCurrency(calculation.devices.extra_points_cost);
    }

    // Update services cost
    const servicesCostElement = document.querySelector('#servicesCost');
    if (servicesCostElement) {
      servicesCostElement.textContent = this.formatCurrency(calculation.services.total);
    }

    // Store calculation for quote generation
    this.calculationResult = calculation;
  },

  // Generate quote
  async generateQuote() {
    try {
      BulltechApp.notifications.show('Generazione preventivo in corso...', 'info');

      // Collect all wizard data
      const quoteData = {
        id: 'Q' + String(Date.now()).slice(-6),
        client: this.data.client,
        clientDetails: this.getClientDetails(this.data.client),
        contract: this.data.contract,
        devices: this.data.devices || {},
        services: this.data.services || [],
        hourPackage: this.data.hourPackage,
        notes: document.getElementById('quoteNotes')?.value || '',
        created_at: new Date().toISOString().split('T')[0],
        status: 'draft'
      };

      // Store quote data for preview page
      localStorage.setItem('current_quote', JSON.stringify(quoteData));
      
      BulltechApp.notifications.show('Preventivo generato con successo!', 'success');
      
      // Redirect to quote preview
      setTimeout(() => {
        window.location.href = '/quote-preview.html';
      }, 1000);
    } catch (error) {
      BulltechApp.notifications.show('Errore nella generazione del preventivo', 'error');
      console.error('Quote generation error:', error);
    }
  },

  // Get client details from stored data or defaults
  getClientDetails(clientId) {
    const clientData = {
      '1': {
        company: 'TechCorp Solutions S.r.l.',
        contact: 'Mario Rossi',
        email: 'mario.rossi@techcorp.com',
        phone: '+39 02 1234567',
        address: 'Via Milano, 456\n20135 Milano, Italy'
      },
      '2': {
        company: 'DataFlow Inc. S.r.l.',
        contact: 'Luigi Bianchi',
        email: 'luigi.bianchi@dataflow.com',
        phone: '+39 02 2345678',
        address: 'Via Roma, 123\n20121 Milano, Italy'
      },
      '3': {
        company: 'CloudTech Ltd',
        contact: 'Anna Verdi',
        email: 'anna.verdi@cloudtech.com',
        phone: '+39 02 3456789',
        address: 'Via Venezia, 789\n20131 Milano, Italy'
      },
      '4': {
        company: 'NetSecure Pro S.r.l.',
        contact: 'Giuseppe Neri',
        email: 'giuseppe.neri@netsecure.com',
        phone: '+39 02 4567890',
        address: 'Via Torino, 456\n20124 Milano, Italy'
      },
      '5': {
        company: 'InfoSystems Plus S.r.l.',
        contact: 'Maria Gialli',
        email: 'maria.gialli@infosystems.com',
        phone: '+39 02 5678901',
        address: 'Via Napoli, 321\n20129 Milano, Italy'
      }
    };

    return clientData[clientId] || {
      company: 'Cliente Personalizzato',
      contact: 'Contatto Cliente',
      email: 'cliente@example.com',
      phone: '+39 000 000000',
      address: 'Indirizzo Cliente\n00000 Città, Italy'
    };
  },

  // Format currency
  formatCurrency(amount) {
    return new Intl.NumberFormat('it-IT', {
      style: 'currency',
      currency: BulltechApp.config.currency
    }).format(amount);
  },

  // Save current step data
  saveCurrentStepData() {
    const currentStepElement = document.querySelector(`[data-step="${this.currentStep}"]`);
    if (!currentStepElement) return;

    // Save form inputs
    const inputs = currentStepElement.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
      if (input.type === 'checkbox') {
        if (input.name === 'services[]') {
          if (!this.data.services) this.data.services = [];
          if (input.checked && !this.data.services.includes(input.value)) {
            this.data.services.push(input.value);
          } else if (!input.checked) {
            const index = this.data.services.indexOf(input.value);
            if (index > -1) this.data.services.splice(index, 1);
          }
        } else {
          this.data[input.name] = input.checked;
        }
      } else if (input.type === 'radio') {
        if (input.checked) {
          if (input.name === 'contract') {
            this.data.contract = input.value;
          } else if (input.name === 'hour_package') {
            this.data.hourPackage = input.value;
          } else {
            this.data[input.name] = input.value;
          }
        }
      } else if (input.name && input.name.startsWith('device_')) {
        // Handle device quantities
        const deviceType = input.name.replace('device_', '');
        if (!this.data.devices) this.data.devices = {};
        this.data.devices[deviceType] = parseInt(input.value) || 0;
      } else if (input.name === 'client') {
        this.data.client = input.value;
      } else if (input.name) {
        this.data[input.name] = input.value;
      }
    });
  },

  // Restore current step data
  restoreCurrentStepData() {
    const currentStepElement = document.querySelector(`[data-step="${this.currentStep}"]`);
    if (!currentStepElement) return;

    // Restore form inputs
    const inputs = currentStepElement.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
      const savedValue = this.data[input.name];
      if (savedValue !== undefined && savedValue !== null) {
        if (input.type === 'checkbox') {
          input.checked = savedValue;
        } else if (input.type === 'radio') {
          input.checked = (input.value === savedValue);
        } else {
          input.value = savedValue;
        }
      }
    });

    // Trigger change events to update dependent calculations
    inputs.forEach(input => {
      if (input.type !== 'radio' || input.checked) {
        input.dispatchEvent(new Event('change'));
      }
    });
  },

  // Initialize form data from HTML elements
  initializeFormData() {
    // Initialize empty data structure if needed
    if (!this.data.devices) this.data.devices = {};
    if (!this.data.services) this.data.services = [];
    
    // Get initial values from all form elements
    const allInputs = document.querySelectorAll('input, select, textarea');
    allInputs.forEach(input => {
      if (input.name) {
        if (input.type === 'checkbox') {
          this.data[input.name] = input.checked;
        } else if (input.type === 'radio' && input.checked) {
          this.data[input.name] = input.value;
        } else if (input.type !== 'radio') {
          this.data[input.name] = input.value;
        }
      }
    });
  }
};

// Notifications Module
BulltechApp.notifications = {
  // Show notification
  show(message, type = 'info', duration = 5000) {
    const notification = this.create(message, type);
    document.body.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Auto-hide
    setTimeout(() => this.hide(notification), duration);
  },

  // Create notification element
  create(message, type) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} notification`;
    notification.innerHTML = `
      <span>${message}</span>
      <button type="button" class="notification-close" onclick="BulltechApp.notifications.hide(this.parentElement)">&times;</button>
    `;
    
    // Add CSS for positioning
    notification.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1000;
      max-width: 400px;
      opacity: 0;
      transform: translateX(100%);
      transition: all 0.3s ease;
    `;
    
    return notification;
  },

  // Hide notification
  hide(notification) {
    notification.style.opacity = '0';
    notification.style.transform = 'translateX(100%)';
    
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }
};

// Dashboard Module
BulltechApp.dashboard = {
  // Initialize dashboard
  async init() {
    await this.loadStatistics();
    await this.loadRecentQuotes();
    this.setupRefreshButton();
  },

  // Load statistics - Demo mode for GitHub Pages
  async loadStatistics() {
    try {
      // Generate demo statistics
      const demoStats = {
        totalQuotes: Math.floor(Math.random() * 50) + 10,
        monthlyRevenue: Math.floor(Math.random() * 50000) + 10000,
        activeClients: Math.floor(Math.random() * 20) + 5,
        pendingQuotes: Math.floor(Math.random() * 10) + 1
      };

      this.updateStatistics(demoStats);
    } catch (error) {
      console.error('Failed to load statistics:', error);
    }
  },

  // Update statistics display
  updateStatistics(data) {
    const statElements = {
      totalQuotes: document.querySelector('[data-stat="total-quotes"]'),
      monthlyRevenue: document.querySelector('[data-stat="monthly-revenue"]'),
      activeClients: document.querySelector('[data-stat="active-clients"]'),
      pendingQuotes: document.querySelector('[data-stat="pending-quotes"]')
    };

    Object.entries(statElements).forEach(([key, element]) => {
      if (element && data[key] !== undefined) {
        element.textContent = key === 'monthlyRevenue' 
          ? BulltechApp.quoteWizard.formatCurrency(data[key])
          : data[key];
      }
    });
  },

  // Load recent quotes - Demo mode for GitHub Pages
  async loadRecentQuotes() {
    try {
      // Generate demo recent quotes
      const demoQuotes = [
        {
          client_name: 'TechCorp Solutions',
          created_at: new Date(Date.now() - 86400000 * 2).toLocaleDateString('it-IT'),
          total: 25000,
          status: 'approved'
        },
        {
          client_name: 'DataFlow Inc.',
          created_at: new Date(Date.now() - 86400000 * 5).toLocaleDateString('it-IT'),
          total: 18000,
          status: 'pending'
        },
        {
          client_name: 'CloudTech Ltd',
          created_at: new Date(Date.now() - 86400000 * 7).toLocaleDateString('it-IT'),
          total: 32000,
          status: 'approved'
        },
        {
          client_name: 'NetSecure Pro',
          created_at: new Date(Date.now() - 86400000 * 10).toLocaleDateString('it-IT'),
          total: 15000,
          status: 'pending'
        }
      ];

      this.updateRecentQuotes(demoQuotes);
    } catch (error) {
      console.error('Failed to load recent quotes:', error);
    }
  },

  // Update recent quotes display
  updateRecentQuotes(quotes) {
    const container = document.querySelector('#recentQuotes');
    if (!container) return;

    container.innerHTML = quotes.map(quote => `
      <div class="d-flex justify-between align-center p-3" style="border-bottom: 1px solid var(--border-color);">
        <div>
          <div class="font-weight-500">${quote.client_name}</div>
          <div class="text-secondary small">${quote.created_at}</div>
        </div>
        <div class="text-right">
          <div class="font-weight-600">${BulltechApp.quoteWizard.formatCurrency(quote.total)}</div>
          <span class="badge badge-${quote.status === 'approved' ? 'success' : quote.status === 'pending' ? 'warning' : 'secondary'}">
            ${quote.status}
          </span>
        </div>
      </div>
    `).join('');
  },

  // Setup refresh button
  setupRefreshButton() {
    const refreshBtn = document.querySelector('#refreshDashboard');
    if (refreshBtn) {
      refreshBtn.addEventListener('click', async () => {
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '<span class="spinner"></span> Refreshing...';
        
        await this.loadStatistics();
        await this.loadRecentQuotes();
        
        refreshBtn.disabled = false;
        refreshBtn.innerHTML = 'Refresh';
      });
    }
  }
};

// Modal functionality
BulltechApp.initModals = function() {
  const modalTriggers = document.querySelectorAll('[data-modal-target]');
  const modalCloses = document.querySelectorAll('[data-modal-close]');
  const modalOverlays = document.querySelectorAll('.modal-overlay');

  modalTriggers.forEach(trigger => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = trigger.getAttribute('data-modal-target');
      const modal = document.querySelector(targetId);
      if (modal) {
        modal.classList.add('active');
      }
    });
  });

  modalCloses.forEach(close => {
    close.addEventListener('click', () => {
      const modal = close.closest('.modal-overlay');
      if (modal) {
        modal.classList.remove('active');
      }
    });
  });

  modalOverlays.forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) {
        overlay.classList.remove('active');
      }
    });
  });
};

// Initialize tooltips
BulltechApp.initTooltips = function() {
  // Basic tooltip implementation
  const tooltipElements = document.querySelectorAll('[data-tooltip]');
  
  tooltipElements.forEach(element => {
    element.addEventListener('mouseenter', (e) => {
      const text = e.target.getAttribute('data-tooltip');
      // Create and show tooltip
      console.log('Show tooltip:', text);
    });
  });
};

// Initialize date pickers
BulltechApp.initDatePickers = function() {
  const dateInputs = document.querySelectorAll('input[type="date"]');
  
  dateInputs.forEach(input => {
    // Add any date picker enhancements here
    input.addEventListener('change', (e) => {
      console.log('Date changed:', e.target.value);
    });
  });
};

// Initialize select components
BulltechApp.initSelectComponents = function() {
  const selectElements = document.querySelectorAll('select[data-enhanced="true"]');
  
  selectElements.forEach(select => {
    // Add any select enhancements here
    select.addEventListener('change', (e) => {
      console.log('Select changed:', e.target.value);
    });
  });
};

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
  BulltechApp.init();
  
  // Initialize page-specific modules
  const currentPage = document.body.getAttribute('data-page');
  
  switch (currentPage) {
    case 'dashboard':
      BulltechApp.dashboard.init();
      break;
    case 'quote-wizard':
      BulltechApp.quoteWizard.init();
      break;
    // Add more page-specific initializations as needed
  }
});

// Resource Monitor Module - Diagnosi approfondita risorse esterne
BulltechApp.resourceMonitor = {
  // Configurazione risorse esterne da monitorare
  externalResources: {
    googleFonts: {
      url: 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
      name: 'Google Fonts (Inter)',
      type: 'stylesheet',
      fallback: 'font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;'
    },
    fontAwesome: {
      url: 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
      name: 'Font Awesome 6.4.0',
      type: 'stylesheet',
      fallback: '/* Fallback icons using Unicode */ .fas:before { content: "●"; } .far:before { content: "○"; }'
    }
  },

  // Stato delle risorse
  resourceStatus: {},

  // Statistiche di caricamento
  loadStats: {
    startTime: null,
    endTime: null,
    totalResources: 0,
    loadedResources: 0,
    failedResources: 0,
    slowResources: 0,
    networkLatency: 0
  },

  // Inizializza il monitoraggio risorse
  init() {
    console.log('[ResourceMonitor] 🔍 Inizializzazione sistema diagnosi risorse...');
    this.loadStats.startTime = performance.now();
    this.loadStats.totalResources = Object.keys(this.externalResources).length;

    // Crea pannello debug se non esiste
    this.createDebugPanel();

    // Inizia monitoraggio risorse
    this.monitorExternalResources();

    // Test connettività CDN
    this.testCDNConnectivity();

    // Monitora prestazioni generali
    this.monitorPerformance();

    // Setup fallback automatici
    this.setupFallbacks();
  },

  // Monitora risorse esterne
  monitorExternalResources() {
    console.log('[ResourceMonitor] 📊 Monitoraggio risorse esterne avviato...');

    Object.entries(this.externalResources).forEach(([key, resource]) => {
      this.monitorResource(key, resource);
    });
  },

  // Monitora singola risorsa
  monitorResource(key, resource) {
    const startTime = performance.now();

    console.log(`[ResourceMonitor] ⏳ Monitoraggio ${resource.name}...`);

    // Crea elemento link per monitorare il caricamento
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = resource.url;
    link.dataset.resourceKey = key;
    link.dataset.resourceName = resource.name;

    // Event listener per caricamento riuscito
    link.onload = () => {
      const loadTime = performance.now() - startTime;
      this.handleResourceSuccess(key, resource, loadTime);
    };

    // Event listener per errore
    link.onerror = (error) => {
      const loadTime = performance.now() - startTime;
      this.handleResourceError(key, resource, error, loadTime);
    };

    // Timeout per risorse lente
    setTimeout(() => {
      if (!this.resourceStatus[key]) {
        this.handleResourceTimeout(key, resource);
      }
    }, 10000); // 10 secondi timeout

    // Aggiungi alla pagina
    document.head.appendChild(link);
  },

  // Gestisce caricamento riuscito
  handleResourceSuccess(key, resource, loadTime) {
    this.resourceStatus[key] = {
      status: 'loaded',
      loadTime: loadTime,
      timestamp: Date.now(),
      url: resource.url
    };

    this.loadStats.loadedResources++;

    console.log(`[ResourceMonitor] ✅ ${resource.name} caricata in ${loadTime.toFixed(2)}ms`);
    console.log(`[ResourceMonitor] 📍 URL: ${resource.url}`);

    // Aggiorna pannello debug
    this.updateDebugPanel();

    // Verifica se tutte le risorse sono caricate
    this.checkAllResourcesLoaded();
  },

  // Gestisce errore caricamento
  handleResourceError(key, resource, error, loadTime) {
    this.resourceStatus[key] = {
      status: 'failed',
      loadTime: loadTime,
      error: error,
      timestamp: Date.now(),
      url: resource.url
    };

    this.loadStats.failedResources++;

    console.error(`[ResourceMonitor] ❌ ${resource.name} FALLITA dopo ${loadTime.toFixed(2)}ms`);
    console.error(`[ResourceMonitor] 🚨 Errore:`, error);
    console.error(`[ResourceMonitor] 📍 URL: ${resource.url}`);

    // Applica fallback
    this.applyFallback(key, resource);

    // Aggiorna pannello debug
    this.updateDebugPanel();

    // Segnala problema critico
    this.reportCriticalIssue(key, resource, error);
  },

  // Gestisce timeout risorse
  handleResourceTimeout(key, resource) {
    this.resourceStatus[key] = {
      status: 'timeout',
      loadTime: 10000,
      timestamp: Date.now(),
      url: resource.url
    };

    this.loadStats.slowResources++;

    console.warn(`[ResourceMonitor] ⏰ ${resource.name} TIMEOUT dopo 10s`);
    console.warn(`[ResourceMonitor] 📍 URL: ${resource.url}`);

    // Applica fallback
    this.applyFallback(key, resource);

    // Aggiorna pannello debug
    this.updateDebugPanel();
  },

  // Test connettività CDN
  async testCDNConnectivity() {
    console.log('[ResourceMonitor] 🌐 Test connettività CDN...');

    const cdnTests = [
      { name: 'Google Fonts CDN', url: 'https://fonts.googleapis.com' },
      { name: 'Cloudflare CDN', url: 'https://cdnjs.cloudflare.com' }
    ];

    for (const test of cdnTests) {
      try {
        const startTime = performance.now();
        const response = await fetch(test.url, {
          method: 'HEAD',
          mode: 'no-cors',
          cache: 'no-cache'
        });
        const latency = performance.now() - startTime;

        console.log(`[ResourceMonitor] 🌍 ${test.name}: ${latency.toFixed(2)}ms`);

        this.loadStats.networkLatency = Math.max(this.loadStats.networkLatency, latency);

        if (latency > 1000) {
          console.warn(`[ResourceMonitor] 🐌 Connessione lenta rilevata: ${test.name} (${latency.toFixed(2)}ms)`);
        }
      } catch (error) {
        console.error(`[ResourceMonitor] 🚫 Errore connessione ${test.name}:`, error);

        // Analizza tipo di errore
        this.analyzeConnectivityIssue(test, error);
      }
    }
  },

  // Analizza problemi di connettività
  analyzeConnectivityIssue(test, error) {
    const errorMessage = error.message || error.toString();

    if (errorMessage.includes('CORS')) {
      console.error(`[ResourceMonitor] 🚧 Blocco CORS rilevato per ${test.name}`);
    } else if (errorMessage.includes('network') || errorMessage.includes('fetch')) {
      console.error(`[ResourceMonitor] 🌐 Errore di rete rilevato per ${test.name} - possibile firewall/proxy`);
    } else if (errorMessage.includes('timeout')) {
      console.error(`[ResourceMonitor] ⏰ Timeout connessione per ${test.name}`);
    } else {
      console.error(`[ResourceMonitor] ❓ Errore sconosciuto per ${test.name}:`, errorMessage);
    }
  },

  // Monitora prestazioni generali
  monitorPerformance() {
    // Monitora navigation timing
    window.addEventListener('load', () => {
      const perfData = performance.getEntriesByType('navigation')[0];
      console.log('[ResourceMonitor] 📈 Performance Navigation:');
      console.log(`  - DOM Content Loaded: ${perfData.domContentLoadedEventEnd - perfData.domContentLoadedEventStart}ms`);
      console.log(`  - Page Load Complete: ${perfData.loadEventEnd - perfData.loadEventStart}ms`);
      console.log(`  - First Paint: ${performance.getEntriesByName('first-paint')[0]?.startTime || 'N/A'}ms`);

      this.loadStats.endTime = performance.now();
      const totalLoadTime = this.loadStats.endTime - this.loadStats.startTime;

      console.log(`[ResourceMonitor] ⏱️ Tempo totale caricamento: ${totalLoadTime.toFixed(2)}ms`);
    });

    // Monitora errori JavaScript
    window.addEventListener('error', (event) => {
      console.error('[ResourceMonitor] 💥 Errore JavaScript rilevato:');
      console.error(`  - Messaggio: ${event.message}`);
      console.error(`  - File: ${event.filename}:${event.lineno}:${event.colno}`);
      console.error(`  - Errore:`, event.error);
    });

    // Monitora errori risorse
    window.addEventListener('error', (event) => {
      if (event.target !== window && event.target.tagName) {
        console.error('[ResourceMonitor] 📁 Errore caricamento risorsa:');
        console.error(`  - Elemento: ${event.target.tagName}`);
        console.error(`  - URL: ${event.target.src || event.target.href}`);
        console.error(`  - Errore:`, event.error);
      }
    }, true);
  },

  // Setup fallback automatici
  setupFallbacks() {
    console.log('[ResourceMonitor] 🔄 Setup fallback automatici...');

    // Fallback per Google Fonts
    if (!document.fonts) {
      console.warn('[ResourceMonitor] ⚠️ Browser non supporta Font Loading API');
      return;
    }

    // Monitora caricamento font
    document.fonts.ready.then(() => {
      console.log('[ResourceMonitor] 🔤 Tutti i font caricati correttamente');
    }).catch((error) => {
      console.error('[ResourceMonitor] 🔤 Errore caricamento font:', error);
      this.applyFontFallback();
    });
  },

  // Applica fallback per risorsa specifica
  applyFallback(key, resource) {
    console.log(`[ResourceMonitor] 🔄 Applicazione fallback per ${resource.name}...`);

    if (resource.fallback) {
      const style = document.createElement('style');
      style.textContent = resource.fallback;
      style.dataset.fallbackFor = key;
      document.head.appendChild(style);

      console.log(`[ResourceMonitor] ✅ Fallback applicato per ${resource.name}`);
    }
  },

  // Applica fallback font generale
  applyFontFallback() {
    console.log('[ResourceMonitor] 🔤 Applicazione fallback font generale...');

    const fontFallback = `
      * {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
      }
    `;

    const style = document.createElement('style');
    style.textContent = fontFallback;
    style.dataset.fontFallback = 'true';
    document.head.appendChild(style);
  },

  // Crea pannello debug
  createDebugPanel() {
    if (document.querySelector('#resource-debug-panel')) {
      return; // Pannello già esistente
    }

    const panel = document.createElement('div');
    panel.id = 'resource-debug-panel';
    panel.innerHTML = `
      <div class="debug-panel-header">
        <h4>🔍 Diagnosi Risorse</h4>
        <button class="debug-panel-toggle">Espandi</button>
      </div>
      <div class="debug-panel-content">
        <div class="debug-status-summary">
          <div class="status-item">
            <span class="status-label">Risorse Totali:</span>
            <span class="status-value" id="debug-total-resources">0</span>
          </div>
          <div class="status-item">
            <span class="status-label">Caricate:</span>
            <span class="status-value status-loaded" id="debug-loaded-resources">0</span>
          </div>
          <div class="status-item">
            <span class="status-label">Fallite:</span>
            <span class="status-value status-failed" id="debug-failed-resources">0</span>
          </div>
          <div class="status-item">
            <span class="status-label">Timeout:</span>
            <span class="status-value status-timeout" id="debug-timeout-resources">0</span>
          </div>
        </div>
        <div class="debug-resource-details" id="debug-resource-details">
          <!-- Dettagli risorse verranno aggiunti qui -->
        </div>
        <div class="debug-connectivity-info" id="debug-connectivity-info">
          <!-- Info connettività verranno aggiunte qui -->
        </div>
        <div class="debug-recommendations" id="debug-recommendations">
          <h5>💡 Raccomandazioni</h5>
          <ul id="debug-recommendations-list">
            <!-- Raccomandazioni verranno aggiunte qui -->
          </ul>

          <div class="debug-actions" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #eee;">
            <button onclick="BulltechApp.resourceMonitor.showDetailedReport()" style="margin-right: 8px; padding: 4px 8px; font-size: 11px;">
              📋 Mostra Report Console
            </button>
            <button onclick="BulltechApp.resourceMonitor.exportReport()" style="margin-right: 8px; padding: 4px 8px; font-size: 11px;">
              📄 Esporta Report JSON
            </button>
            <button onclick="RM.testConnectivity()" style="margin-right: 8px; padding: 4px 8px; font-size: 11px;">
              🌐 Test Connettività
            </button>
            <button onclick="RM.simulateConnectionIssue()" style="padding: 4px 8px; font-size: 11px;">
              🧪 Simula Problema
            </button>
          </div>
          <div style="margin-top: 8px; font-size: 10px; color: #666;">
            💡 <strong>Funzioni console disponibili:</strong><br>
            • <code>RM.showReport()</code> - Report dettagliato<br>
            • <code>RM.exportReport()</code> - Esporta JSON<br>
            • <code>RM.getStatus()</code> - Stato attuale<br>
            • <code>RM.testConnectivity()</code> - Test CDN<br>
            • <code>RM.reloadResources()</code> - Ricarica risorse<br>
            • <code>RM.simulateConnectionIssue()</code> - Simula problemi
          </div>
        </div>
      </div>
    `;

    // CSS per il pannello
    const panelCSS = `
      <style>
        #resource-debug-panel {
          position: fixed;
          bottom: 20px;
          right: 20px;
          width: 350px;
          background: rgba(255, 255, 255, 0.95);
          border: 2px solid #e0e0e0;
          border-radius: 8px;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
          font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
          font-size: 12px;
          z-index: 10000;
          backdrop-filter: blur(10px);
        }

        .debug-panel-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 12px 16px;
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          color: white;
          border-radius: 6px 6px 0 0;
          cursor: pointer;
        }

        .debug-panel-header h4 {
          margin: 0;
          font-size: 14px;
          font-weight: 600;
        }

        .debug-panel-toggle {
          background: rgba(255, 255, 255, 0.2);
          border: none;
          color: white;
          padding: 4px 8px;
          border-radius: 4px;
          cursor: pointer;
          font-size: 11px;
        }

        .debug-panel-content {
          max-height: 0;
          overflow: hidden;
          transition: max-height 0.3s ease;
        }

        .debug-panel-content.expanded {
          max-height: 400px;
          overflow-y: auto;
        }

        .debug-status-summary {
          padding: 12px 16px;
          border-bottom: 1px solid #eee;
        }

        .status-item {
          display: flex;
          justify-content: space-between;
          margin-bottom: 4px;
        }

        .status-label {
          font-weight: 500;
          color: #666;
        }

        .status-value {
          font-weight: 600;
        }

        .status-loaded { color: #28a745; }
        .status-failed { color: #dc3545; }
        .status-timeout { color: #ffc107; }

        .debug-resource-details {
          padding: 12px 16px;
          border-bottom: 1px solid #eee;
        }

        .resource-item {
          margin-bottom: 8px;
          padding: 8px;
          background: #f8f9fa;
          border-radius: 4px;
          font-size: 11px;
        }

        .resource-name {
          font-weight: 600;
          margin-bottom: 4px;
        }

        .resource-status {
          display: flex;
          justify-content: space-between;
          align-items: center;
        }

        .resource-url {
          color: #666;
          word-break: break-all;
          margin-top: 4px;
        }

        .debug-recommendations {
          padding: 12px 16px;
        }

        .debug-recommendations h5 {
          margin: 0 0 8px 0;
          font-size: 12px;
          color: #666;
        }

        .debug-recommendations ul {
          margin: 0;
          padding-left: 16px;
        }

        .debug-recommendations li {
          margin-bottom: 4px;
          color: #555;
        }
      </style>
    `;

    document.head.insertAdjacentHTML('beforeend', panelCSS);
    document.body.appendChild(panel);

    // Toggle funzionalità
    const header = panel.querySelector('.debug-panel-header');
    const content = panel.querySelector('.debug-panel-content');
    const toggleBtn = panel.querySelector('.debug-panel-toggle');

    header.addEventListener('click', () => {
      content.classList.toggle('expanded');
      toggleBtn.textContent = content.classList.contains('expanded') ? 'Comprimi' : 'Espandi';
    });
  },

  // Aggiorna pannello debug
  updateDebugPanel() {
    const panel = document.querySelector('#resource-debug-panel');
    if (!panel) return;

    // Aggiorna statistiche
    document.getElementById('debug-total-resources').textContent = this.loadStats.totalResources;
    document.getElementById('debug-loaded-resources').textContent = this.loadStats.loadedResources;
    document.getElementById('debug-failed-resources').textContent = this.loadStats.failedResources;

    // Aggiorna dettagli risorse
    const detailsContainer = document.getElementById('debug-resource-details');
    if (detailsContainer) {
      detailsContainer.innerHTML = '';

      Object.entries(this.resourceStatus).forEach(([key, status]) => {
        const resource = this.externalResources[key];
        const item = document.createElement('div');
        item.className = 'resource-item';

        const statusClass = status.status === 'loaded' ? 'status-loaded' :
                           status.status === 'failed' ? 'status-failed' : 'status-timeout';
        const statusIcon = status.status === 'loaded' ? '✅' :
                          status.status === 'failed' ? '❌' : '⏰';

        item.innerHTML = `
          <div class="resource-name">${resource.name}</div>
          <div class="resource-status">
            <span class="${statusClass}">${statusIcon} ${status.status}</span>
            <span>${status.loadTime.toFixed(0)}ms</span>
          </div>
          <div class="resource-url">${status.url}</div>
        `;

        detailsContainer.appendChild(item);
      });
    }

    // Aggiorna raccomandazioni
    this.updateRecommendations();
  },

  // Aggiorna raccomandazioni
  updateRecommendations() {
    const recommendationsList = document.getElementById('debug-recommendations-list');
    if (!recommendationsList) return;

    const recommendations = [];

    if (this.loadStats.failedResources > 0) {
      recommendations.push('❌ Risorse esterne fallite - verificare connessione internet e firewall');
    }

    if (this.loadStats.slowResources > 0) {
      recommendations.push('🐌 Risorse lente - considerare utilizzo di CDN locali o cache');
    }

    if (this.loadStats.networkLatency > 1000) {
      recommendations.push('🌐 Alta latenza di rete - verificare connessione internet');
    }

    if (recommendations.length === 0) {
      recommendations.push('✅ Tutte le risorse caricate correttamente');
    }

    recommendationsList.innerHTML = recommendations.map(rec => `<li>${rec}</li>`).join('');
  },

  // Verifica se tutte le risorse sono caricate
  checkAllResourcesLoaded() {
    if (this.loadStats.loadedResources + this.loadStats.failedResources + this.loadStats.slowResources >= this.loadStats.totalResources) {
      console.log('[ResourceMonitor] 🎉 Monitoraggio risorse completato!');
      this.generateFinalReport();
    }
  },

  // Genera report finale
  generateFinalReport() {
    console.log('[ResourceMonitor] 📋 === REPORT FINALE DIAGNOSI RISORSE ===');
    console.log(`[ResourceMonitor] 📊 Risorse totali: ${this.loadStats.totalResources}`);
    console.log(`[ResourceMonitor] ✅ Risorse caricate: ${this.loadStats.loadedResources}`);
    console.log(`[ResourceMonitor] ❌ Risorse fallite: ${this.loadStats.failedResources}`);
    console.log(`[ResourceMonitor] ⏰ Risorse timeout: ${this.loadStats.slowResources}`);
    console.log(`[ResourceMonitor] 🌐 Latenza rete massima: ${this.loadStats.networkLatency.toFixed(2)}ms`);

    if (this.loadStats.failedResources > 0 || this.loadStats.slowResources > 0) {
      console.warn('[ResourceMonitor] ⚠️ Problemi rilevati - consultare pannello debug per dettagli');
    } else {
      console.log('[ResourceMonitor] 🎉 Nessun problema rilevato!');
    }

    console.log('[ResourceMonitor] 📋 =========================================');
  },

  // Segnala problemi critici
  reportCriticalIssue(key, resource, error) {
    console.error(`[ResourceMonitor] 🚨 PROBLEMA CRITICO RILEVATO:`);
    console.error(`[ResourceMonitor] 📁 Risorsa: ${resource.name}`);
    console.error(`[ResourceMonitor] 🔗 URL: ${resource.url}`);
    console.error(`[ResourceMonitor] 🚫 Errore:`, error);

    // Mostra notifica all'utente se è un problema critico
    if (BulltechApp.notifications) {
      BulltechApp.notifications.show(
        `Problema caricamento risorsa esterna rilevato. Controllare connessione.`,
        'error',
        8000
      );
    }
  },

  // Genera report dettagliato per export
  generateDetailedReport() {
    const report = {
      timestamp: new Date().toISOString(),
      summary: {
        totalResources: this.loadStats.totalResources,
        loadedResources: this.loadStats.loadedResources,
        failedResources: this.loadStats.failedResources,
        timeoutResources: this.loadStats.slowResources,
        networkLatency: this.loadStats.networkLatency,
        totalLoadTime: this.loadStats.endTime - this.loadStats.startTime
      },
      resources: {},
      connectivityTests: [],
      recommendations: [],
      systemInfo: {
        userAgent: navigator.userAgent,
        connection: this.getConnectionInfo(),
        timing: performance.timing ? {
          domContentLoaded: performance.timing.domContentLoadedEventEnd - performance.timing.domContentLoadedEventStart,
          pageLoad: performance.timing.loadEventEnd - performance.timing.loadEventStart
        } : null
      }
    };

    // Dettagli risorse
    Object.entries(this.resourceStatus).forEach(([key, status]) => {
      const resource = this.externalResources[key];
      report.resources[key] = {
        name: resource.name,
        url: resource.url,
        type: resource.type,
        status: status.status,
        loadTime: status.loadTime,
        timestamp: status.timestamp,
        error: status.error ? status.error.message || status.error.toString() : null
      };
    });

    // Genera raccomandazioni
    if (this.loadStats.failedResources > 0) {
      report.recommendations.push({
        type: 'critical',
        message: 'Risorse esterne fallite - verificare connessione internet e impostazioni firewall',
        action: 'Controllare connessione internet e disabilitare eventuali blocchi CDN'
      });
    }

    if (this.loadStats.slowResources > 0) {
      report.recommendations.push({
        type: 'warning',
        message: 'Alcune risorse impiegano molto tempo per caricarsi',
        action: 'Considerare utilizzo di CDN locali o implementare cache delle risorse'
      });
    }

    if (this.loadStats.networkLatency > 1000) {
      report.recommendations.push({
        type: 'info',
        message: 'Alta latenza di rete rilevata',
        action: 'Ottimizzare connessione internet o utilizzare risorse locali'
      });
    }

    if (report.recommendations.length === 0) {
      report.recommendations.push({
        type: 'success',
        message: 'Nessun problema rilevato - tutte le risorse caricate correttamente',
        action: 'Sistema funzionante correttamente'
      });
    }

    return report;
  },

  // Ottieni informazioni connessione
  getConnectionInfo() {
    if ('connection' in navigator) {
      const conn = navigator.connection;
      return {
        effectiveType: conn.effectiveType,
        downlink: conn.downlink,
        rtt: conn.rtt,
        saveData: conn.saveData
      };
    }
    return null;
  },

  // Esporta report come JSON
  exportReport() {
    const report = this.generateDetailedReport();
    const blob = new Blob([JSON.stringify(report, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);

    const a = document.createElement('a');
    a.href = url;
    a.download = `resource-monitor-report-${Date.now()}.json`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);

    console.log('[ResourceMonitor] 📄 Report esportato come JSON');
  },

  // Mostra report dettagliato nella console
  showDetailedReport() {
    const report = this.generateDetailedReport();

    console.group('[ResourceMonitor] 📋 REPORT DETTAGLIATO DIAGNOSI RISORSE');
    console.log('⏰ Timestamp:', report.timestamp);
    console.log('📊 Riepilogo:');
    console.table(report.summary);

    console.log('📁 Dettagli risorse:');
    Object.entries(report.resources).forEach(([key, resource]) => {
      console.group(`🔗 ${resource.name}`);
      console.log('Status:', resource.status);
      console.log('Load Time:', resource.loadTime + 'ms');
      console.log('URL:', resource.url);
      if (resource.error) {
        console.error('Error:', resource.error);
      }
      console.groupEnd();
    });

    console.log('💡 Raccomandazioni:');
    report.recommendations.forEach((rec, index) => {
      const emoji = rec.type === 'critical' ? '🚨' : rec.type === 'warning' ? '⚠️' : rec.type === 'success' ? '✅' : 'ℹ️';
      console.log(`${emoji} ${index + 1}. ${rec.message}`);
      console.log(`   💡 ${rec.action}`);
    });

    console.log('🔧 Informazioni sistema:');
    console.table(report.systemInfo);

    console.groupEnd();

    return report;
  }
};

// Export for global access
window.BulltechApp = BulltechApp;

// Funzioni globali per accesso facile al monitoraggio risorse
window.ResourceMonitor = {
  // Mostra report dettagliato
  showReport: () => {
    if (BulltechApp.resourceMonitor) {
      return BulltechApp.resourceMonitor.showDetailedReport();
    } else {
      console.error('ResourceMonitor non disponibile');
    }
  },

  // Esporta report
  exportReport: () => {
    if (BulltechApp.resourceMonitor) {
      BulltechApp.resourceMonitor.exportReport();
    } else {
      console.error('ResourceMonitor non disponibile');
    }
  },

  // Ottieni stato risorse
  getStatus: () => {
    if (BulltechApp.resourceMonitor) {
      return {
        stats: BulltechApp.resourceMonitor.loadStats,
        resources: BulltechApp.resourceMonitor.resourceStatus
      };
    } else {
      console.error('ResourceMonitor non disponibile');
      return null;
    }
  },

  // Test manuale connettività
  testConnectivity: () => {
    if (BulltechApp.resourceMonitor) {
      BulltechApp.resourceMonitor.testCDNConnectivity();
    } else {
      console.error('ResourceMonitor non disponibile');
    }
  },

  // Forza ricarica risorse
  reloadResources: () => {
    if (BulltechApp.resourceMonitor) {
      console.log('[ResourceMonitor] 🔄 Ricarica manuale risorse...');
      // Rimuovi risorse esistenti
      Object.keys(BulltechApp.resourceMonitor.externalResources).forEach(key => {
        const link = document.querySelector(`link[data-resource-key="${key}"]`);
        if (link) {
          link.remove();
        }
      });

      // Reset stato
      BulltechApp.resourceMonitor.resourceStatus = {};
      BulltechApp.resourceMonitor.loadStats = {
        startTime: performance.now(),
        endTime: null,
        totalResources: Object.keys(BulltechApp.resourceMonitor.externalResources).length,
        loadedResources: 0,
        failedResources: 0,
        slowResources: 0,
        networkLatency: 0
      };

      // Ricarica risorse
      BulltechApp.resourceMonitor.monitorExternalResources();
    } else {
      console.error('ResourceMonitor non disponibile');
    }
  },

  // Simula problemi di connessione per testing
  simulateConnectionIssue: (type = 'offline') => {
    if (!BulltechApp.resourceMonitor) {
      console.error('ResourceMonitor non disponibile');
      return;
    }

    console.log(`[ResourceMonitor] 🧪 Simulazione problema connessione: ${type}`);

    // Simula offline
    if (type === 'offline') {
      // Temporaneamente disabilita connessione
      const originalFetch = window.fetch;
      window.fetch = () => Promise.reject(new Error('Simulated offline'));

      setTimeout(() => {
        window.fetch = originalFetch;
        console.log('[ResourceMonitor] 🔄 Ripristino connessione simulata');
        RM.reloadResources();
      }, 5000);
    }

    // Simula timeout
    else if (type === 'timeout') {
      BulltechApp.resourceMonitor.externalResources.googleFonts.url += '?delay=15000';
      RM.reloadResources();
    }

    // Simula errore CORS
    else if (type === 'cors') {
      BulltechApp.resourceMonitor.externalResources.googleFonts.url = 'https://httpstat.us/200?sleep=3000';
      RM.reloadResources();
    }
  }
};

// Shortcut globale per accesso rapido
window.RM = window.ResourceMonitor;