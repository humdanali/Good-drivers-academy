/**
 * GDA Plugin JavaScript
 */

// Ensure jQuery is available
if (typeof jQuery === 'undefined') {
    console.error('GDA Plugin: jQuery is not loaded. Please ensure jQuery is enqueued before this script.');
    return;
}

(function($) {
    'use strict';
    
    // Initialize when document is ready
    $(document).ready(function() {
        initCopyButtons();
        initFormValidation();
        initSignatureUploads();
        initConfirmDialogs();
        initTooltips();
    });
    
    /**
     * Initialize copy to clipboard buttons
     */
    function initCopyButtons() {
        $('.gda-copy-btn').on('click', function(e) {
            e.preventDefault();
            
            const $btn = $(this);
            const text = $btn.data('copy-text') || $btn.text();
            
            if (navigator.clipboard && window.isSecureContext) {
                // Use modern clipboard API
                navigator.clipboard.writeText(text).then(function() {
                    showCopySuccess($btn);
                }).catch(function() {
                    fallbackCopyText(text, $btn);
                });
            } else {
                // Fallback for older browsers
                fallbackCopyText(text, $btn);
            }
        });
    }
    
    /**
     * Fallback copy method
     */
    function fallbackCopyText(text, $btn) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        textArea.style.top = '-999999px';
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showCopySuccess($btn);
        } catch (err) {
            showCopyError($btn);
        }
        
        document.body.removeChild(textArea);
    }
    
    /**
     * Show copy success
     */
    function showCopySuccess($btn) {
        const originalText = $btn.html();
        $btn.html('<i class="bi bi-check"></i> ' + gda_ajax.strings.copy_success);
        $btn.removeClass('btn-outline-secondary').addClass('btn-success');
        
        setTimeout(function() {
            $btn.html(originalText);
            $btn.removeClass('btn-success').addClass('btn-outline-secondary');
        }, 2000);
    }
    
    /**
     * Show copy error
     */
    function showCopyError($btn) {
        const originalText = $btn.html();
        $btn.html('<i class="bi bi-x"></i> ' + gda_ajax.strings.copy_error);
        $btn.removeClass('btn-outline-secondary').addClass('btn-danger');
        
        setTimeout(function() {
            $btn.html(originalText);
            $btn.removeClass('btn-danger').addClass('btn-outline-secondary');
        }, 2000);
    }
    
    /**
     * Initialize form validation
     */
    function initFormValidation() {
        $('.gda-form').on('submit', function(e) {
            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            
            // Basic validation
            let isValid = true;
            $form.find('input[required], select[required], textarea[required]').each(function() {
                const $field = $(this);
                if (!$field.val().trim()) {
                    $field.addClass('is-invalid');
                    isValid = false;
                } else {
                    $field.removeClass('is-invalid');
                }
            });
            
            // Email validation
            $form.find('input[type="email"]').each(function() {
                const $field = $(this);
                const email = $field.val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                
                if (email && !emailRegex.test(email)) {
                    $field.addClass('is-invalid');
                    isValid = false;
                } else {
                    $field.removeClass('is-invalid');
                }
            });
            
            // Date validation (MM/DD/YYYY)
            $form.find('input[data-date-format="mm/dd/yyyy"]').each(function() {
                const $field = $(this);
                const date = $field.val();
                const dateRegex = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
                
                if (date && !dateRegex.test(date)) {
                    $field.addClass('is-invalid');
                    isValid = false;
                } else {
                    $field.removeClass('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showAlert('Please correct the errors above.', 'danger');
                return false;
            }
            
            // Show loading state
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<span class="gda-spinner"></span> ' + gda_ajax.strings.loading);
        });
    }
    
    /**
     * Initialize signature uploads
     */
    function initSignatureUploads() {
        $('.gda-signature-upload').on('change', function() {
            const $input = $(this);
            const $preview = $input.siblings('.gda-signature-preview');
            const $area = $input.closest('.gda-signature-area');
            const file = this.files[0];
            
            if (file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    showAlert('Please select a valid image file (JPG, PNG, GIF).', 'danger');
                    $input.val('');
                    return;
                }
                
                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showAlert('File size must be less than 5MB.', 'danger');
                    $input.val('');
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    $preview.attr('src', e.target.result).show();
                    $area.addClass('has-signature');
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    /**
     * Initialize confirmation dialogs
     */
    function initConfirmDialogs() {
        $('.gda-confirm-delete').on('click', function(e) {
            e.preventDefault();
            
            const $link = $(this);
            const message = $link.data('confirm-message') || gda_ajax.strings.confirm_delete;
            
            if (confirm(message)) {
                window.location.href = $link.attr('href');
            }
        });
    }
    
    /**
     * Initialize tooltips
     */
    function initTooltips() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    }
    
    /**
     * Show alert message
     */
    function showAlert(message, type) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Remove existing alerts
        $('.alert').remove();
        
        // Add new alert at top of content
        $('.gda-content').prepend(alertHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
    
    /**
     * Format currency
     */
    function formatCurrency(cents) {
        return '$' + (cents / 100).toFixed(2);
    }
    
    /**
     * Format date
     */
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
    
    /**
     * AJAX helper
     */
    function gdaAjax(action, data, callback) {
        $.ajax({
            url: gda_ajax.ajax_url,
            type: 'POST',
            data: {
                action: action,
                nonce: gda_ajax.nonce,
                ...data
            },
            success: function(response) {
                if (response.success) {
                    if (callback) callback(response.data);
                } else {
                    showAlert(response.data || 'An error occurred.', 'danger');
                }
            },
            error: function() {
                showAlert('An error occurred. Please try again.', 'danger');
            }
        });
    }
    
    // Expose functions globally
    window.gdaUtils = {
        showAlert: showAlert,
        formatCurrency: formatCurrency,
        formatDate: formatDate,
        ajax: gdaAjax
    };
    
})(jQuery);
