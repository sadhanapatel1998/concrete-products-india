# Concrete Products India (CPI) — Corporate Website

Multi-page engineering consultancy website built with **HTML5, CSS3, Bootstrap 5.3.x, Vanilla JavaScript, PHP, GSAP + ScrollTrigger, Swiper.js, GLightbox, and custom SVG graphics**. No Node.js build step or MySQL database is required.

---

## 1. Running Locally on XAMPP

1. Ensure this folder is placed at `C:\xampp\htdocs\dashboard\concrete-products-india`.
2. Open the **XAMPP Control Panel** and start **Apache**.
3. Open your browser and visit:
   `http://localhost/dashboard/concrete-products-india/`

---

## 2. Updating Company Information

All global configuration is centralised in `includes/data.php` (`$siteConfig`):

- Company name, tagline, founder name, and configurable experience claim (`34+` / `experience_verified`)
- Phone number, mobile number, WhatsApp number, email, office address, and Google Maps embed URL
- Primary CPI logo (`primary_logo`) and optional ASSET logo (`asset_logo` + `show_asset_logo`)
- Company profile PDF download path (`company_profile_url`)
- Social links (`social`) and `site_url` for canonical URLs

---

## 3. Adding or Updating Content

- **Consultancy Services (10 items):** Edit `includes/services-data.php` (`$servicesList`). New entries automatically appear in the mega menu, `services.php`, `service-details.php?slug=...`, footer, and consultation form dropdown.
- **Technical Expertise Systems (9 items):** Edit `includes/systems-data.php` (`$systemsList`).
- **Projects & Case Studies:** Edit `includes/projects-data.php` (`$projectsList`). Change `'approval_status' => 'draft'` to `'approved'` once CPI's role, technical details, and photography are verified.
- **Knowledge Centre Articles (10 items):** Edit `includes/blogs-data.php` (`$blogsList`). Update `'review_status' => 'pending_review'` to `'published'` once approved.

---

## 4. Changing Images & Brand Assets

All images are stored locally inside `assets/images/`:

- `assets/images/logo/` — Replace `cpi-logo.png` (and `asset-logo.svg` if enabled) with official client-supplied logos.
- `assets/images/banner/` — Hero (`1920x900`) and inner banners (`1920x550`).
- `assets/images/about/` — About & inspection visuals (`800x600`).
- `assets/images/founder/` — Replace `founder-placeholder.svg` with the official portrait of Mr. R. Pankaj Mathur (`800x1000`).
- `assets/images/services/`, `expertise/`, `industries/`, `projects/`, `blogs/` — Replace placeholder SVGs with approved WebP/AVIF photography.

---

## 5. Configuring the Consultation Enquiry Form

The form (`includes/enquiry-form.php` -> `send-enquiry.php`) includes client & server validation, CSRF tokens, and a honeypot spam field.

To enable live email delivery:

1. Install PHPMailer via Composer in the project root:
   ```bash
   composer require phpmailer/phpmailer
   ```
2. Set environment variables (`CPI_SMTP_HOST`, `CPI_SMTP_PORT`, `CPI_SMTP_USER`, `CPI_SMTP_PASS`, `CPI_FROM_EMAIL`, `CPI_TO_EMAIL`) and set `'enabled' => true` inside `$siteConfig['mail']` in `includes/data.php`.
3. Never commit SMTP passwords to public files or JavaScript. Until SMTP is configured, `send-enquiry.php` intentionally returns an honest configuration warning instead of a fake success message.

---

## 6. Content Requiring Client Approval & Missing Assets

During build, the `reference/` directory and supplied assets (`company-content.docx`, `website-requirements.docx`, `cpi-logo.jpeg`, `asset-logo.jpeg`, founder photo, project photos) were not present in the workspace. Accordingly, the following items are flagged for client review/supply before production launch:

1. **Missing Brand & Visual Assets:**
   - Official `cpi-logo.jpeg` (or vector SVG)
   - Official `asset-logo.jpeg` and confirmation on whether/where ASSET should appear (`show_asset_logo` in `includes/data.php`)
   - Official photograph of **Mr. R. Pankaj Mathur**
   - Approved architectural/site photography for Hero, Services, Industries, Projects, and Knowledge Centre
   - Official PDF Company Profile (`assets/documents/`)

2. **Content & Claims Requiring Verification:**
   - Verified New Delhi office street address, telephone, mobile/WhatsApp numbers, email address, and Google Maps embed URL (`includes/data.php`)
   - Confirmation of the `34+ years` experience figure (`experience_verified` in `includes/data.php`)
   - Formal client approval of CPI's exact role, technical challenge, system used, and outcomes for the 7 referenced projects in `includes/projects-data.php` (currently in `draft` status)
   - Technical sign-off on the 9 system profiles (`includes/systems-data.php`) and 10 Knowledge Centre articles (`includes/blogs-data.php`)
