/**
 * Concrete Products India (CPI) — Consultation Form Validation & AJAX Handler
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('cpiEnquiryForm');
    if (!form) return;

    const alertBox = document.getElementById('cpiFormAlert');
    const submitBtn = document.getElementById('cpiSubmitBtn');
    const btnLabel = submitBtn?.querySelector('.cpi-btn-label');
    const btnSpinner = submitBtn?.querySelector('.cpi-btn-spinner');

    const showAlert = (type, message) => {
        if (!alertBox) return;
        alertBox.className = `cpi-form-alert is-${type}`;
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        form.classList.add('was-validated');

        if (!form.checkValidity()) {
            showAlert('error', 'Please complete all highlighted required fields before submitting.');
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        if (btnLabel) btnLabel.textContent = 'Submitting...';
        if (btnSpinner) btnSpinner.classList.remove('d-none');

        try {
            const response = await fetch(form.getAttribute('action') || 'send-enquiry.php', {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();

            if (data.ok) {
                showAlert('success', data.message);
                form.reset();
                form.classList.remove('was-validated');
            } else {
                showAlert(data.status === 'warning' ? 'warning' : 'error', data.message || 'Unable to submit enquiry.');
            }
        } catch {
            showAlert('error', 'Network or server error occurred. Please try again or contact CPI directly.');
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (btnLabel) btnLabel.textContent = 'Submit Technical Enquiry';
            if (btnSpinner) btnSpinner.classList.add('d-none');
        }
    });
});
