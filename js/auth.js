// Auth page functionality with device optimization
document.addEventListener('DOMContentLoaded', function() {
    console.log('Netflix Clone Auth - Device optimized');
    
    // Detect device type
    const deviceInfo = {
        isMobile: /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent),
        isIOS: /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream,
        isAndroid: /Android/.test(navigator.userAgent),
        isWindows: /Windows/.test(navigator.userAgent),
        isMac: /Macintosh|MacIntel|MacPPC|Mac68K/.test(navigator.userAgent),
        isTouch: 'ontouchstart' in window || navigator.maxTouchPoints > 0,
        isHighDPI: window.devicePixelRatio > 1
    };
    
    // Add device class to body for CSS targeting
    Object.entries(deviceInfo).forEach(([key, value]) => {
        if (value) {
            document.body.classList.add(key.toLowerCase());
        }
    });
    
    // Toggle between login and registration forms
    const loginForm = document.querySelector('form[method="POST"]');
    const registrationForm = document.querySelector('.registration-form');
    const signupToggle = document.querySelector('.signup-toggle');
    const loginToggle = document.querySelector('.login-toggle');
    
    if (signupToggle) {
        signupToggle.addEventListener('click', function(e) {
            e.preventDefault();
            if (loginForm) loginForm.style.display = 'none';
            if (registrationForm) {
                registrationForm.style.display = 'block';
                registrationForm.classList.add('fade-in');
                
                // Focus first input on registration form
                const firstInput = registrationForm.querySelector('input');
                if (firstInput && deviceInfo.isTouch) {
                    setTimeout(() => firstInput.focus(), 300);
                }
            }
            
            // Update URL without reload
            history.pushState({}, '', '?action=signup');
        });
    }
    
    if (loginToggle) {
        loginToggle.addEventListener('click', function(e) {
            e.preventDefault();
            if (registrationForm) registrationForm.style.display = 'none';
            if (loginForm) {
                loginForm.style.display = 'block';
                loginForm.classList.add('fade-in');
                
                // Focus email input on login form
                const emailInput = loginForm.querySelector('input[name="email"]');
                if (emailInput && deviceInfo.isTouch) {
                    setTimeout(() => emailInput.focus(), 300);
                }
            }
            
            // Update URL without reload
            history.pushState({}, '', '?action=login');
        });
    }
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const action = urlParams.get('action');
        
        if (action === 'signup') {
            if (loginForm) loginForm.style.display = 'none';
            if (registrationForm) registrationForm.style.display = 'block';
        } else {
            if (registrationForm) registrationForm.style.display = 'none';
            if (loginForm) loginForm.style.display = 'block';
        }
    });
    
    // Check URL on load
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'signup' && signupToggle) {
        signupToggle.click();
    }
    
    // Enhanced form validation
    const forms = document.querySelectorAll('form[method="POST"]');
    forms.forEach(form => {
        // Add floating labels
        const inputs = form.querySelectorAll('input[required]');
        inputs.forEach(input => {
            // Create label if doesn't exist
            if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('floating-label')) {
                const label = document.createElement('label');
                label.className = 'floating-label';
                label.textContent = input.getAttribute('placeholder') || '';
                label.style.cssText = `
                    position: absolute;
                    left: 20px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #8c8c8c;
                    font-size: 16px;
                    transition: all 0.2s ease;
                    pointer-events: none;
                `;
                input.parentNode.appendChild(label);
                
                // Handle label animation
                input.addEventListener('focus', () => {
                    label.style.top = '8px';
                    label.style.transform = 'translateY(0)';
                    label.style.fontSize = '11px';
                });
                
                input.addEventListener('blur', () => {
                    if (!input.value) {
                        label.style.top = '50%';
                        label.style.transform = 'translateY(-50%)';
                        label.style.fontSize = '16px';
                    }
                });
                
                // Initialize based on current value
                if (input.value) {
                    label.style.top = '8px';
                    label.style.transform = 'translateY(0)';
                    label.style.fontSize = '11px';
                }
            }
            
            // Input validation
            input.addEventListener('input', function() {
                validateInput(this);
            });
            
            input.addEventListener('blur', function() {
                validateInput(this);
            });
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const inputs = this.querySelectorAll('input[required]');
            
            inputs.forEach(input => {
                if (!validateInput(input)) {
                    isValid = false;
                }
            });
            
            // Special validation for registration form
            if (form.querySelector('input[name="confirm_password"]')) {
                const password = form.querySelector('input[name="password"]');
                const confirmPassword = form.querySelector('input[name="confirm_password"]');
                
                if (password && confirmPassword && password.value !== confirmPassword.value) {
                    showInputError(confirmPassword, 'Passwords do not match');
                    isValid = false;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                
                // Scroll to first error on mobile
                if (deviceInfo.isMobile) {
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            } else {
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="loading-spinner"></span> Processing...';
                    submitBtn.disabled = true;
                    
                    // Add loading spinner style
                    if (!document.querySelector('#loading-spinner-style')) {
                        const style = document.createElement('style');
                        style.id = 'loading-spinner-style';
                        style.textContent = `
                            .loading-spinner {
                                display: inline-block;
                                width: 12px;
                                height: 12px;
                                border: 2px solid rgba(255,255,255,.3);
                                border-radius: 50%;
                                border-top-color: #fff;
                                animation: spin 1s ease-in-out infinite;
                                margin-right: 8px;
                            }
                            @keyframes spin {
                                to { transform: rotate(360deg); }
                            }
                        `;
                        document.head.appendChild(style);
                    }
                }
            }
        });
    });
    
    // Input validation function
    function validateInput(input) {
        const value = input.value.trim();
        const parent = input.parentNode;
        let errorElement = parent.querySelector('.input-error');
        
        // Remove existing error
        if (errorElement) {
            errorElement.remove();
        }
        
        input.classList.remove('error');
        
        // Required field validation
        if (input.hasAttribute('required') && !value) {
            showInputError(input, 'This field is required');
            return false;
        }
        
        // Email validation
        if (input.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                showInputError(input, 'Please enter a valid email address');
                return false;
            }
        }
        
        // Password validation for registration
        if (input.name === 'password' && value) {
            if (value.length < 6) {
                showInputError(input, 'Password must be at least 6 characters');
                return false;
            }
        }
        
        return true;
    }
    
    function showInputError(input, message) {
        const parent = input.parentNode;
        input.classList.add('error');
        
        const errorElement = document.createElement('span');
        errorElement.className = 'input-error';
        errorElement.textContent = message;
        errorElement.style.cssText = `
            display: block;
            color: #e87c03;
            font-size: 13px;
            margin-top: 5px;
            animation: fadeIn 0.3s ease;
        `;
        
        parent.appendChild(errorElement);
        
        // Add error border to input
        input.style.border = '1px solid #e87c03';
    }
    
    // Real-time password match validation
    const passwordInput = document.querySelector('input[name="password"]');
    const confirmPasswordInput = document.querySelector('input[name="confirm_password"]');
    
    if (passwordInput && confirmPasswordInput) {
        function validatePasswordMatch() {
            if (passwordInput.value && confirmPasswordInput.value) {
                if (passwordInput.value !== confirmPasswordInput.value) {
                    showInputError(confirmPasswordInput, 'Passwords do not match');
                    return false;
                }
            }
            return true;
        }
        
        passwordInput.addEventListener('input', validatePasswordMatch);
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
    }
    
    // Remember me functionality with localStorage
    const rememberCheckbox = document.getElementById('remember');
    if (rememberCheckbox) {
        // Load remembered email
        const rememberedEmail = localStorage.getItem('netflix_remembered_email');
        const rememberedPassword = localStorage.getItem('netflix_remembered_password');
        
        if (rememberedEmail) {
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput) {
                emailInput.value = rememberedEmail;
                rememberCheckbox.checked = true;
                
                // Trigger label animation
                emailInput.dispatchEvent(new Event('input'));
            }
        }
        
        // Save credentials when checkbox is checked
        rememberCheckbox.addEventListener('change', function() {
            const emailInput = document.querySelector('input[name="email"]');
            const passwordInput = document.querySelector('input[name="password"]');
            
            if (this.checked && emailInput && emailInput.value) {
                localStorage.setItem('netflix_remembered_email', emailInput.value);
                // Note: In production, NEVER store passwords in localStorage
                // This is just for demonstration
                if (passwordInput) {
                    localStorage.setItem('netflix_remembered_password', 'true');
                }
            } else {
                localStorage.removeItem('netflix_remembered_email');
                localStorage.removeItem('netflix_remembered_password');
            }
        });
    }
    
    // Auto-fill optimization for iOS/Android
    if (deviceInfo.isIOS || deviceInfo.isAndroid) {
        // Add meta tag for viewport optimization
        if (!document.querySelector('meta[name="viewport"]')) {
            const viewport = document.createElement('meta');
            viewport.name = 'viewport';
            viewport.content = 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no';
            document.head.appendChild(viewport);
        }
        
        // Prevent zoom on focus for iOS
        if (deviceInfo.isIOS) {
            document.querySelectorAll('input, select, textarea').forEach(el => {
                el.addEventListener('focus', () => {
                    document.body.style.fontSize = '16px';
                });
                el.addEventListener('blur', () => {
                    document.body.style.fontSize = '';
                });
            });
        }
    }
    
    // Windows optimization
    if (deviceInfo.isWindows) {
        // Improve font rendering on Windows
        document.body.style.fontFeatureSettings = '"kern" 1, "liga" 1, "calt" 1';
        
        // Better scrollbar styling
        const style = document.createElement('style');
        style.textContent = `
            ::-webkit-scrollbar {
                width: 10px;
                height: 10px;
            }
            ::-webkit-scrollbar-track {
                background: #333;
            }
            ::-webkit-scrollbar-thumb {
                background: #666;
                border-radius: 5px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #888;
            }
        `;
        document.head.appendChild(style);
    }
    
    // High DPI optimization
    if (deviceInfo.isHighDPI) {
        // Use higher quality background if available
        const bgElement = document.querySelector('.auth-page');
        if (bgElement) {
            bgElement.style.backgroundImage = 
                'linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), ' +
                'url("https://assets.nflxext.com/ffe/siteui/vlv3/9c5457b8-9ab0-4a04-9fc1-e608d5670f1a/710b74e0-7158-408e-8d9b-23c219dee5df/IN-en-20210719-popsignuptwoweeks-perspective_alpha_website_large.jpg")';
        }
    }
    
    // Add background image if not present
    if (!document.querySelector('.auth-page').style.backgroundImage.includes('url')) {
        document.querySelector('.auth-page').style.backgroundImage = 
            'linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), ' +
            'url("https://assets.nflxext.com/ffe/siteui/vlv3/9c5457b8-9ab0-4a04-9fc1-e608d5670f1a/710b74e0-7158-408e-8d9b-23c219dee5df/IN-en-20210719-popsignuptwoweeks-perspective_alpha_website_large.jpg")';
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        // Tab navigation within forms
        if (e.key === 'Tab') {
            const activeForm = document.querySelector('form:not([style*="display: none"])');
            if (activeForm) {
                const focusable = activeForm.querySelectorAll('input, button, [tabindex]:not([tabindex="-1"])');
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                
                if (e.shiftKey && document.activeElement === first) {
                    last.focus();
                    e.preventDefault();
                } else if (!e.shiftKey && document.activeElement === last) {
                    first.focus();
                    e.preventDefault();
                }
            }
        }
        
        // Escape to close forms (if we had modals)
        if (e.key === 'Escape') {
            const registrationForm = document.querySelector('.registration-form');
            if (registrationForm && registrationForm.style.display === 'block') {
                const loginToggle = document.querySelector('.login-toggle');
                if (loginToggle) loginToggle.click();
            }
        }
    });
    
    // Performance optimization
    window.addEventListener('load', function() {
        // Remove loading class if any
        document.body.classList.remove('loading');
        
        // Log performance
        if ('performance' in window) {
            const perfData = window.performance.timing;
            const loadTime = perfData.loadEventEnd - perfData.navigationStart;
            console.log(`Page loaded in ${loadTime}ms`);
        }
    });
});