// ==================== Form Validation ==================== 

class FormValidator {
    constructor(formId) {
        this.form = document.getElementById(formId);
        this.errors = {};
        
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        }
    }
    
    handleSubmit(e) {
        if (!this.validate()) {
            e.preventDefault();
        }
    }
    
    validate() {
        this.errors = {};
        
        // Validate each input
        const inputs = this.form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            const rules = input.getAttribute('data-rules');
            if (rules) {
                this.validateField(input, rules.split('|'));
            }
        });
        
        this.displayErrors();
        return Object.keys(this.errors).length === 0;
    }
    
    validateField(input, rules) {
        const value = input.value.trim();
        const fieldName = input.getAttribute('data-name') || input.name;
        
        rules.forEach(rule => {
            if (rule === 'required' && !value) {
                this.errors[input.name] = `${fieldName} is required`;
            } else if (rule === 'email' && value && !this.isValidEmail(value)) {
                this.errors[input.name] = 'Please enter a valid email';
            } else if (rule.startsWith('min:')) {
                const min = parseInt(rule.split(':')[1]);
                if (value && value.length < min) {
                    this.errors[input.name] = `${fieldName} must be at least ${min} characters`;
                }
            } else if (rule.startsWith('max:')) {
                const max = parseInt(rule.split(':')[1]);
                if (value && value.length > max) {
                    this.errors[input.name] = `${fieldName} must not exceed ${max} characters`;
                }
            } else if (rule.startsWith('minNum:')) {
                const min = parseInt(rule.split(':')[1]);
                if (value && parseInt(value) < min) {
                    this.errors[input.name] = `${fieldName} must be at least ${min}`;
                }
            } else if (rule.startsWith('maxNum:')) {
                const max = parseInt(rule.split(':')[1]);
                if (value && parseInt(value) > max) {
                    this.errors[input.name] = `${fieldName} must not exceed ${max}`;
                }
            } else if (rule === 'date' && value && !this.isValidDate(value)) {
                this.errors[input.name] = 'Please enter a valid date';
            } else if (rule === 'phone' && value && !this.isValidPhone(value)) {
                this.errors[input.name] = 'Please enter a valid phone number';
            } else if (rule === 'number' && value && isNaN(value)) {
                this.errors[input.name] = `${fieldName} must be a number`;
            }
        });
    }
    
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    isValidDate(dateString) {
        const date = new Date(dateString);
        return date instanceof Date && !isNaN(date);
    }
    
    isValidPhone(phone) {
        const phoneRegex = /^[0-9]{10}$/;
        return phoneRegex.test(phone.replace(/\D/g, ''));
    }
    
    displayErrors() {
        // Clear previous errors
        this.form.querySelectorAll('.form-error').forEach(el => {
            el.classList.remove('show');
        });
        this.form.querySelectorAll('.error').forEach(el => {
            el.classList.remove('error');
        });
        
        // Display new errors
        Object.keys(this.errors).forEach(fieldName => {
            const input = this.form.querySelector(`[name="${fieldName}"]`);
            if (input) {
                input.classList.add('error');
                
                let errorEl = input.nextElementSibling;
                if (!errorEl || !errorEl.classList.contains('form-error')) {
                    errorEl = document.createElement('div');
                    errorEl.className = 'form-error';
                    input.parentNode.insertBefore(errorEl, input.nextSibling);
                }
                
                errorEl.textContent = this.errors[fieldName];
                errorEl.classList.add('show');
            }
        });
    }
}

// ==================== Login Form Validation ==================== 
function validateLoginForm() {
    const form = document.getElementById('loginForm');
    if (!form) return true;
    
    const errors = {};
    
    const email = form.querySelector('[name="email"]')?.value.trim() || '';
    const password = form.querySelector('[name="password"]')?.value.trim() || '';
    
    if (!email) {
        errors.email = 'Email is required';
    } else if (!isValidEmail(email)) {
        errors.email = 'Please enter a valid email';
    }
    
    if (!password) {
        errors.password = 'Password is required';
    } else if (password.length < 6) {
        errors.password = 'Password must be at least 6 characters';
    }
    
    return displayErrors(form, errors);
}

// ==================== Member Form Validation ==================== 
function validateMemberForm() {
    const form = document.getElementById('memberForm');
    if (!form) return true;
    
    const errors = {};
    
    const name = form.querySelector('[name="name"]')?.value.trim() || '';
    const email = form.querySelector('[name="email"]')?.value.trim() || '';
    const phone = form.querySelector('[name="phone"]')?.value.trim() || '';
    const password = form.querySelector('[name="password"]');
    
    if (!name || name.length < 3) {
        errors.name = 'Name must be at least 3 characters';
    }
    
    if (!email) {
        errors.email = 'Email is required';
    } else if (!isValidEmail(email)) {
        errors.email = 'Please enter a valid email';
    }
    
    if (!phone || !isValidPhone(phone)) {
        errors.phone = 'Please enter a valid 10-digit phone number';
    }
    
    if (password && password.value.length > 0 && password.value.length < 6) {
        errors.password = 'Password must be at least 6 characters';
    }
    
    return displayErrors(form, errors);
}

// ==================== Meal Form Validation ==================== 
function validateMealForm() {
    const form = document.getElementById('mealForm');
    if (!form) return true;
    
    const errors = {};
    
    const date = form.querySelector('[name="date"]')?.value.trim() || '';
    const mealCount = form.querySelector('[name="meal_count"]')?.value.trim() || '';
    
    if (!date) {
        errors.date = 'Date is required';
    }
    
    if (!mealCount) {
        errors.meal_count = 'Meal count is required';
    } else if (parseInt(mealCount) <= 0) {
        errors.meal_count = 'Meal count must be greater than 0';
    }
    
    return displayErrors(form, errors);
}

// ==================== Expense Form Validation ==================== 
function validateExpenseForm() {
    const form = document.getElementById('expenseForm');
    if (!form) return true;
    
    const errors = {};
    
    const date = form.querySelector('[name="date"]')?.value.trim() || '';
    const amount = form.querySelector('[name="amount"]')?.value.trim() || '';
    const description = form.querySelector('[name="description"]')?.value.trim() || '';
    const category = form.querySelector('[name="category_id"]')?.value.trim() || '';
    
    if (!date) {
        errors.date = 'Date is required';
    }
    
    if (!amount) {
        errors.amount = 'Amount is required';
    } else if (parseFloat(amount) <= 0) {
        errors.amount = 'Amount must be greater than 0';
    }
    
    if (!description) {
        errors.description = 'Description is required';
    }
    
    if (!category) {
        errors.category_id = 'Category is required';
    }
    
    return displayErrors(form, errors);
}

// ==================== Seat Assignment Form Validation ==================== 
function validateSeatAssignmentForm() {
    const form = document.getElementById('seatAssignmentForm');
    if (!form) return true;
    
    const errors = {};
    
    const member = form.querySelector('[name="member_id"]')?.value.trim() || '';
    const seat = form.querySelector('[name="seat_id"]')?.value.trim() || '';
    const startDate = form.querySelector('[name="start_date"]')?.value.trim() || '';
    const endDate = form.querySelector('[name="end_date"]')?.value.trim() || '';
    
    if (!member) {
        errors.member_id = 'Member is required';
    }
    
    if (!seat) {
        errors.seat_id = 'Seat is required';
    }
    
    if (!startDate) {
        errors.start_date = 'Start date is required';
    }
    
    if (!endDate) {
        errors.end_date = 'End date is required';
    } else if (endDate < startDate) {
        errors.end_date = 'End date must be after start date';
    }
    
    return displayErrors(form, errors);
}

// ==================== Helper Functions ==================== 
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[0-9]{10}$/;
    return phoneRegex.test(phone.replace(/\D/g, ''));
}

function displayErrors(form, errors) {
    // Clear previous errors
    form.querySelectorAll('.form-error').forEach(el => {
        el.classList.remove('show');
    });
    form.querySelectorAll('.error').forEach(el => {
        el.classList.remove('error');
    });
    
    // Display new errors
    Object.keys(errors).forEach(fieldName => {
        const input = form.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.classList.add('error');
            
            let errorEl = input.nextElementSibling;
            if (!errorEl || !errorEl.classList.contains('form-error')) {
                errorEl = document.createElement('div');
                errorEl.className = 'form-error';
                input.parentNode.insertBefore(errorEl, input.nextSibling);
            }
            
            errorEl.textContent = errors[fieldName];
            errorEl.classList.add('show');
        }
    });
    
    return Object.keys(errors).length === 0;
}

// ==================== Auto-validate on input ==================== 
document.addEventListener('DOMContentLoaded', function() {
    // Real-time validation
    const inputs = document.querySelectorAll('[data-rules]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            const rules = this.getAttribute('data-rules');
            if (rules) {
                // Clear error for this field
                this.classList.remove('error');
                const errorEl = this.nextElementSibling;
                if (errorEl && errorEl.classList.contains('form-error')) {
                    errorEl.classList.remove('show');
                }
            }
        });
    });
});
