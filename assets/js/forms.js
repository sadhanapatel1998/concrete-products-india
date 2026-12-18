/**
 * Concrete Products India (CPI) — Consultation Form Strong Validation & WhatsApp Dispatch
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('cpiEnquiryForm');
    if (!form) return;

    const alertBox = document.getElementById('cpiFormAlert');
    const whatsappBtn = document.getElementById('cpiWhatsappBtn');

    const showAlert = (type, message) => {
        if (!alertBox) return;
        alertBox.className = `cpi-form-alert is-${type}`;
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
    };

    const clearAlert = () => {
        if (!alertBox) return;
        alertBox.classList.add('d-none');
    };

    const validateField = (field) => {
        if (!field || field.name === 'website_url' || field.type === 'hidden') return true;
        const val = (field.value || '').trim();
        let errorMsg = '';

        if (field.hasAttribute('required') && val === '') {
            errorMsg = 'This field is required.';
        } else if (field.id === 'full_name') {
            if (val.length < 2 || !/^[A-Za-z.\s']{2,80}$/.test(val)) {
                errorMsg = 'Enter a valid full name (at least 2 letters, no numbers).';
            }
        } else if (field.id === 'organisation_name') {
            if (val.length < 2) {
                errorMsg = 'Enter a valid organisation name (at least 2 characters).';
            }
        } else if (field.id === 'mobile_number') {
            const digits = val.replace(/\D/g, '');
            const isRepeated = /^(\d)\1+$/.test(digits);
            if (!/^[+\d\s\-()]{10,20}$/.test(val) || digits.length < 10 || digits.length > 15 || isRepeated) {
                errorMsg = 'Enter a valid 10–15 digit mobile number.';
            }
        } else if (field.id === 'email_address') {
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                errorMsg = 'Enter a valid email address (e.g., name@company.com).';
            }
        } else if (field.id === 'project_location') {
            if (val.length < 2) {
                errorMsg = 'Specify a valid city or state.';
            }
        } else if (field.id === 'project_description') {
            if (val.length < 15) {
                errorMsg = 'Please describe your project requirements in at least 15 characters.';
            }
        }

        field.setCustomValidity(errorMsg);
        const feedbackEl = field.parentElement?.querySelector('.invalid-feedback');
        if (feedbackEl && errorMsg) {
            feedbackEl.textContent = errorMsg;
        }
        return errorMsg === '';
    };

    const formFields = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea'));
    formFields.forEach((field) => {
        field.addEventListener('input', () => {
            if (form.classList.contains('was-validated')) {
                validateField(field);
            }
        });
        field.addEventListener('blur', () => {
            if ((field.value || '').trim() !== '' || form.classList.contains('was-validated')) {
                validateField(field);
            }
        });
    });

    const validateAll = () => {
        const hp = form.querySelector('#website_url');
        if (hp && hp.value.trim() !== '') {
            showAlert('error', 'Invalid submission detected.');
            return false;
        }

        let allValid = true;
        let firstInvalid = null;

        formFields.forEach((field) => {
            const ok = validateField(field);
            if (!ok) {
                allValid = false;
                if (!firstInvalid) firstInvalid = field;
            }
        });

        form.classList.add('was-validated');
        if (!allValid || !form.checkValidity()) {
            showAlert('error', 'Please correct the highlighted fields before sending on WhatsApp.');
            if (firstInvalid) firstInvalid.focus();
            return false;
        }

        clearAlert();
        return true;
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateAll()) return;

        const waNumber = (whatsappBtn?.dataset.waNumber || '').replace(/\D/g, '');
        if (!waNumber) {
            showAlert('error', 'WhatsApp contact number is not configured.');
            return;
        }

        const getVal = (id) => (document.getElementById(id)?.value || '').trim();
        const message = [
            '*New Technical Consultation Enquiry — Concrete Products India (CPI)*',
            '',
            `*Full Name:* ${getVal('full_name')}`,
            `*Organisation:* ${getVal('organisation_name')}`,
            `*Mobile:* ${getVal('mobile_number')}`,
            `*Email:* ${getVal('email_address')}`,
            `*Project Location:* ${getVal('project_location')}`,
            `*Category:* ${getVal('enquiry_category')}`,
            `*Building Type:* ${getVal('building_type')}`,
            `*Required Service:* ${getVal('required_service')}`,
            `*Project Stage:* ${getVal('project_stage')}`,
            `*Requirements:* ${getVal('project_description')}`,
        ].join('\n');

        const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(message)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
        showAlert('success', 'Your details are validated and opened in WhatsApp. Please tap Send in WhatsApp to complete your enquiry.');
    });
});
