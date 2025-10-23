import './bootstrap';

// Import Alpine.js
import Alpine from 'alpinejs';

// Import pentest components
import { listFetcher, requestDetail, toastManager } from './pentest/listFetcher.js';

// Form Handler Component
function pentestForm() {
    return {
        // Form data
        form: {
            target_ip: '',
            target_hostname: '',
            scan_types: [],
            scope: '',
            start_at: '',
            end_at: '',
            consent_signed: false
        },

        // State management
        isSubmitting: false,
        selectedFile: null,
        uploadProgress: null,
        fileDragover: false,
        errors: {},
        serverErrors: {},

        // API configuration
        get apiBase() {
            return document.querySelector('meta[name="pentest-api-base"]')?.getAttribute('content') || '/api';
        },

        get csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        },

        // Initialize component
        init() {
            this.setupDefaultDateTime();
            this.bindFormEvents();
        },

        // Set default start time to now, end time to +2 hours
        setupDefaultDateTime() {
            const now = new Date();
            const twoHoursLater = new Date(now.getTime() + (2 * 60 * 60 * 1000));
            
            this.form.start_at = this.formatDateTimeForInput(now);
            this.form.end_at = this.formatDateTimeForInput(twoHoursLater);
        },

        // Format date for datetime-local input
        formatDateTimeForInput(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        },

        // Bind additional form events
        bindFormEvents() {
            // Prevent default form submission
            const form = this.$root;
            if (form) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.submitForm();
                });
            }
        },

        // Validate individual field
        validateField(fieldName) {
            this.errors[fieldName] = '';
            
            switch (fieldName) {
                case 'target_ip':
                    if (this.form.target_ip) {
                        if (!this.isValidIPOrCIDR(this.form.target_ip)) {
                            this.errors[fieldName] = 'Please enter a valid IP address or CIDR range (e.g., 192.168.1.1 or 192.168.1.0/24)';
                        }
                    }
                    break;
                
                case 'target_hostname':
                    if (this.form.target_hostname) {
                        if (!this.isValidHostname(this.form.target_hostname)) {
                            this.errors[fieldName] = 'Please enter a valid hostname (e.g., example.com)';
                        }
                    }
                    break;
                
                case 'scan_types':
                    if (!this.form.scan_types || this.form.scan_types.length === 0) {
                        this.errors[fieldName] = 'Please select at least one scan type';
                    }
                    break;
                
                case 'start_at':
                    if (this.form.start_at) {
                        const startDate = new Date(this.form.start_at);
                        const now = new Date();
                        if (startDate < now) {
                            this.errors[fieldName] = 'Start date must be in the future';
                        }
                        this.validateDateRange();
                    }
                    break;
                
                case 'end_at':
                    if (this.form.end_at) {
                        this.validateDateRange();
                    }
                    break;
                
                case 'consent_signed':
                    if (!this.form.consent_signed) {
                        this.errors[fieldName] = 'You must provide legal consent to proceed';
                    }
                    break;
            }
        },

        // Validate date range
        validateDateRange() {
            if (this.form.start_at && this.form.end_at) {
                const startDate = new Date(this.form.start_at);
                const endDate = new Date(this.form.end_at);
                
                if (endDate <= startDate) {
                    this.errors['end_at'] = 'End date must be after start date';
                } else {
                    // Clear the error if it was previously set
                    if (this.errors['end_at'] === 'End date must be after start date') {
                        this.errors['end_at'] = '';
                    }
                }
            }
        },

        // Validate IP address or CIDR
        isValidIPOrCIDR(value) {
            // IPv4 address pattern
            const ipv4Pattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            
            // IPv4 CIDR pattern
            const cidrPattern = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\/(?:[0-2]?[0-9]|3[0-2])$/;
            
            return ipv4Pattern.test(value) || cidrPattern.test(value);
        },

        // Validate hostname
        isValidHostname(value) {
            const hostnamePattern = /^(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)*[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?$/;
            return hostnamePattern.test(value) && value.length <= 253;
        },

        // Validate entire form
        validateForm() {
            this.errors = {};
            
            // Required field validations
            if (!this.form.target_ip && !this.form.target_hostname) {
                this.errors['target_ip'] = 'Either target IP or hostname is required';
            }
            
            if (!this.form.scan_types || this.form.scan_types.length === 0) {
                this.errors['scan_types'] = 'Please select at least one scan type';
            }
            
            if (!this.form.start_at) {
                this.errors['start_at'] = 'Start date and time is required';
            }
            
            if (!this.form.end_at) {
                this.errors['end_at'] = 'End date and time is required';
            }
            
            if (!this.selectedFile) {
                this.errors['owner_authorization_file'] = 'Authorization document is required';
            }
            
            if (!this.form.consent_signed) {
                this.errors['consent_signed'] = 'Legal consent is required';
            }
            
            // Run individual field validations
            Object.keys(this.form).forEach(field => {
                this.validateField(field);
            });
            
            return Object.keys(this.errors).filter(key => this.errors[key]).length === 0;
        },

        // Handle file selection
        handleFileSelect(event) {
            const file = event.target.files[0];
            this.processSelectedFile(file);
        },

        // Handle file drop
        handleFileDrop(event) {
            this.fileDragover = false;
            const file = event.dataTransfer.files[0];
            this.processSelectedFile(file);
        },

        // Process selected file
        processSelectedFile(file) {
            if (!file) return;
            
            // Validate file type
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'];
            if (!allowedTypes.includes(file.type)) {
                this.errors['owner_authorization_file'] = 'Please select a PDF, DOC, DOCX, or TXT file';
                return;
            }
            
            // Validate file size (10MB)
            const maxSize = 10 * 1024 * 1024;
            if (file.size > maxSize) {
                this.errors['owner_authorization_file'] = 'File size must be less than 10MB';
                return;
            }
            
            this.selectedFile = file;
            this.errors['owner_authorization_file'] = '';
        },

        // Submit form
        async submitForm() {
            if (this.isSubmitting) return;
            
            // Validate form
            if (!this.validateForm()) {
                this.showToast('Please fix the form errors before submitting', 'error');
                return;
            }
            
            this.isSubmitting = true;
            this.serverErrors = {};
            
            try {
                // Prepare form data
                const formData = new FormData();
                
                // Add form fields
                Object.keys(this.form).forEach(key => {
                    if (key === 'scan_types') {
                        // Handle array field
                        this.form[key].forEach(value => {
                            formData.append('scan_types[]', value);
                        });
                    } else {
                        formData.append(key, this.form[key]);
                    }
                });
                
                // Add file if selected
                if (this.selectedFile) {
                    formData.append('owner_authorization_file', this.selectedFile);
                }
                
                // Add CSRF token
                formData.append('_token', this.csrfToken);
                
                // Submit with progress tracking
                const response = await this.submitWithProgress(formData);
                
                if (response.ok) {
                    const data = await response.json();
                    this.showToast('Request submitted successfully!', 'success');
                    
                    // Redirect to show page or index
                    setTimeout(() => {
                        if (data.id) {
                            window.location.href = `/pentest/${data.id}`;
                        } else {
                            window.location.href = '/pentest';
                        }
                    }, 1000);
                } else {
                    const errorData = await response.json();
                    
                    if (response.status === 422) {
                        // Handle validation errors
                        this.handleServerErrors(errorData.errors || {});
                        this.showToast('Please fix the form errors', 'error');
                    } else {
                        this.showToast(errorData.message || 'An error occurred while submitting the request', 'error');
                    }
                }
            } catch (error) {
                console.error('Submit error:', error);
                this.showToast('A network error occurred. Please try again.', 'error');
            } finally {
                this.isSubmitting = false;
                this.uploadProgress = null;
            }
        },

        // Submit with progress tracking
        submitWithProgress(formData) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                
                // Track upload progress
                xhr.upload.addEventListener('progress', (event) => {
                    if (event.lengthComputable) {
                        this.uploadProgress = Math.round((event.loaded / event.total) * 100);
                    }
                });
                
                // Handle completion
                xhr.addEventListener('load', () => {
                    this.uploadProgress = 100;
                    resolve(xhr);
                });
                
                // Handle errors
                xhr.addEventListener('error', () => {
                    reject(new Error('Network error'));
                });
                
                // Setup request
                xhr.open('POST', `${this.apiBase}/pentest`);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                
                // Send request
                xhr.send(formData);
            });
        },

        // Handle server validation errors
        handleServerErrors(errors) {
            this.serverErrors = errors;
            
            // Merge server errors with client errors
            Object.keys(errors).forEach(field => {
                if (Array.isArray(errors[field])) {
                    this.errors[field] = errors[field][0];
                } else {
                    this.errors[field] = errors[field];
                }
            });
        },

        // Reset form errors
        resetErrors() {
            this.errors = {};
            this.serverErrors = {};
        },

        // Show toast notification
        showToast(message, type = 'info') {
            const event = new CustomEvent('show-toast', {
                detail: { message, type }
            });
            window.dispatchEvent(event);
        }
    };
}

// Register Alpine components globally
window.pentestForm = pentestForm;
window.listFetcher = listFetcher;
window.requestDetail = requestDetail;
window.toastManager = toastManager;

// Start Alpine
window.Alpine = Alpine;
Alpine.start();
