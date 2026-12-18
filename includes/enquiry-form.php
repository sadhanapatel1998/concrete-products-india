<?php
/**
 * Concrete Products India (CPI) — Reusable Consultation & Enquiry Form
 *
 * Includes CSRF protection, honeypot spam trap, client & server validation,
 * and AJAX submission to send-enquiry.php.
 */
global $servicesList, $siteConfig;
$csrfToken = getCsrfToken();
$preselectedService = $preselectedService ?? '';
$waNumber = preg_replace('/\D/', '', (string) ($siteConfig['whatsapp_number'] ?? '9195600808087'));
?>
<form id="cpiEnquiryForm" action="send-enquiry.php" method="POST" class="cpi-enquiry-form" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
    <!-- Honeypot spam trap -->
    <div class="cpi-hp-field" aria-hidden="true">
        <label for="website_url">Leave this field blank</label>
        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="cpi-field">
                <label for="full_name" class="cpi-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control cpi-input" id="full_name" name="full_name" required minlength="2" maxlength="80" placeholder="e.g., Rajesh Sharma" autocomplete="name">
                <div class="invalid-feedback">Please enter your full name (at least 2 letters).</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="organisation_name" class="cpi-label">Organisation Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control cpi-input" id="organisation_name" name="organisation_name" required minlength="2" maxlength="120" placeholder="Company / Department / Institution" autocomplete="organization">
                <div class="invalid-feedback">Please enter your organisation name (at least 2 characters).</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="mobile_number" class="cpi-label">Mobile Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control cpi-input" id="mobile_number" name="mobile_number" required placeholder="+91 98XXX XXXXX" autocomplete="tel">
                <div class="invalid-feedback">Please enter a valid 10–15 digit mobile number.</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="email_address" class="cpi-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control cpi-input" id="email_address" name="email_address" required placeholder="name@organisation.com" autocomplete="email">
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="project_location" class="cpi-label">Project Location <span class="text-danger">*</span></label>
                <input type="text" class="form-control cpi-input" id="project_location" name="project_location" required minlength="2" maxlength="100" placeholder="City / State">
                <div class="invalid-feedback">Please specify the project city or state.</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="enquiry_category" class="cpi-label">Enquiry Category <span class="text-danger">*</span></label>
                <select class="form-select cpi-select" id="enquiry_category" name="enquiry_category" required>
                    <option value="">Select Category</option>
                    <option value="Builders and Developers">Builders and Developers</option>
                    <option value="Government and Institutional Projects">Government and Institutional Projects</option>
                    <option value="Existing Building Owners">Existing Building Owners</option>
                </select>
                <div class="invalid-feedback">Please select an enquiry category.</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="building_type" class="cpi-label">Building Type <span class="text-danger">*</span></label>
                <select class="form-select cpi-select" id="building_type" name="building_type" required>
                    <option value="">Select Building Type</option>
                    <option value="High-Rise Residential">High-Rise Residential</option>
                    <option value="Commercial / IT Park">Commercial / IT Park</option>
                    <option value="Government / PSU Building">Government / PSU Building</option>
                    <option value="Hospital / Healthcare">Hospital / Healthcare</option>
                    <option value="Educational Campus">Educational Campus</option>
                    <option value="Industrial / Warehouse">Industrial / Warehouse</option>
                    <option value="Independent Residence / Heritage">Independent Residence / Heritage</option>
                    <option value="Other Infrastructure">Other Infrastructure</option>
                </select>
                <div class="invalid-feedback">Please select the building type.</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cpi-field">
                <label for="required_service" class="cpi-label">Required Consultancy Service <span class="text-danger">*</span></label>
                <select class="form-select cpi-select" id="required_service" name="required_service" required>
                    <option value="">Select Service</option>
                    <?php foreach ($servicesList as $svc): ?>
                        <option value="<?= e($svc['title']) ?>" <?= ($preselectedService === $svc['slug'] || $preselectedService === $svc['title']) ? 'selected' : '' ?>>
                            <?= e($svc['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select a consultancy service.</div>
            </div>
        </div>

        <div class="col-12">
            <div class="cpi-field">
                <label for="project_stage" class="cpi-label">Project Stage <span class="text-danger">*</span></label>
                <select class="form-select cpi-select" id="project_stage" name="project_stage" required>
                    <option value="">Select Project Stage</option>
                    <option value="Planning Stage">Planning Stage (Design / Tender)</option>
                    <option value="Under Construction">Under Construction</option>
                    <option value="Existing Building">Existing Building (Audit / Leakage Investigation)</option>
                </select>
                <div class="invalid-feedback">Please select the current project stage.</div>
            </div>
        </div>

        <div class="col-12">
            <div class="cpi-field">
                <label for="project_description" class="cpi-label">Project Description &amp; Technical Requirements <span class="text-danger">*</span></label>
                <textarea class="form-control cpi-textarea" id="project_description" name="project_description" rows="4" required minlength="15" maxlength="1500" placeholder="Briefly describe the structure, affected zones (basement, podium, terrace, water tanks), approximate area, or specific leakage concerns..."></textarea>
                <div class="invalid-feedback">Please provide at least 15 characters describing your project requirements.</div>
            </div>
        </div>

        <div class="col-12">
            <div id="cpiFormAlert" class="cpi-form-alert d-none" role="alert" aria-live="polite"></div>
        </div>

        <div class="col-12">
            <button type="submit"
                    class="cpi-btn cpi-btn-whatsapp w-100 justify-content-center"
                    id="cpiWhatsappBtn"
                    data-wa-number="<?= e($waNumber) ?>">
                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                <span>Send on WhatsApp</span>
                <span class="cpi-btn-arrow" aria-hidden="true">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </button>
        </div>
    </div>
</form>
