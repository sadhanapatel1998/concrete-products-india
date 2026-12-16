<?php
/**
 * Concrete Products India (CPI) — Central Site Configuration & Shared Data
 *
 * Manage company details, contact info, configurable claims, navigation,
 * industries, process steps, and SEO defaults from this single file.
 *
 * NOTE: Items marked [PLACEHOLDER - VERIFY] require client confirmation
 * before production launch.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$siteConfig = [
    // Brand Identity
    'company_name'       => 'Concrete Products India',
    'company_short'      => 'CPI',
    'tagline'            => 'Right Guidance. Right System. Lasting Protection.',
    'industry'           => 'Waterproofing Consultancy, Civil Engineering, Structural Rehabilitation & Technical Advisory',
    'founder_name'       => 'Mr. R. Pankaj Mathur',
    'founder_title'      => 'Founder, Waterproofing Consultant & Technical Advisor',

    // Configurable Experience Claim (Flagged for Client Verification)
    'experience_years'   => '34+',
    'experience_numeric' => 34,
    'experience_verified'=> true, // Set false to hide animated counter if unverified
    'experience_note'    => '34+ years of professional experience as stated in supplied requirements (flag for final verification).',

    // Logos (Replace placeholder SVGs with approved cpi-logo.jpeg / asset-logo.jpeg or vectorised versions)
    'primary_logo'       => 'assets/images/logo/cpi-logo.png',
    'primary_logo_alt'   => 'Concrete Products India (CPI) Logo',
    'asset_logo'         => 'assets/images/logo/asset-logo.png',
    'asset_logo_alt'     => 'ASSET Brand Logo',
    'show_asset_logo'    => false, // Configurable: enable only after client confirms placement & relationship

    // Contact Details [PLACEHOLDER - VERIFY WITH CLIENT]
    'phone_display'      => '+91 11 0000 0000 [Placeholder]',
    'phone_href'         => '+911100000000',
    'mobile_display'     => '+ 91 95600 808087',
    'mobile_href'        => '+9195600808087',
    'whatsapp_number'    => '9195600808087', // Digits only for wa.me; leave '' to hide WhatsApp button
    'email'              => 'concreteproductsindia@gmail.com',
    'address_short'      => 'New Delhi, India',
    'address_full'       => 'Registered Office – C 140, Maharana Pratap Enclave, Rani Bagh Road, Pitampura, New   
                                       Delhi – 110034',
    'office_hours'       => 'Monday – Saturday: 9:30 AM – 6:30 PM IST',
    'google_maps_embed'  => '', // Add verified Google Maps embed URL when available

    // Company Profile Document
    'company_profile_url'   => 'assets/documents/CPI-Company-Profile-Placeholder.txt',
    'company_profile_label' => 'Download Company Profile',

    // Social Links (Leave empty string '' to hide unverified links)
    'social' => [
        'linkedin' => '',
        'youtube'  => '',
        'twitter'  => '',
    ],

    // Site URL & SEO
    'site_url'           => '', // e.g. 'https://www.concreteproductsindia.com' — set for canonical URLs
    'default_og_image'   => 'assets/images/banner/hero-1.jpg',
    'developed_by_text'  => 'Concrete Products India Technical Web Team',
    'developed_by_url'   => '#',

    // SMTP / Enquiry Form Configuration (Use environment variables in production; never expose in JS)
    'mail' => [
        'enabled'    => false, // Set true once SMTP credentials are configured in environment
        'smtp_host'  => getenv('CPI_SMTP_HOST') ?: '',
        'smtp_port'  => (int)(getenv('CPI_SMTP_PORT') ?: 587),
        'smtp_user'  => getenv('CPI_SMTP_USER') ?: '',
        'smtp_pass'  => getenv('CPI_SMTP_PASS') ?: '',
        'from_email' => getenv('CPI_FROM_EMAIL') ?: 'noreply@concreteproductsindia.example',
        'from_name'  => 'CPI Website Enquiry',
        'to_email'   => getenv('CPI_TO_EMAIL') ?: '',
    ],
];

// Primary Navigation
$mainNav = [
    ['id' => 'home',       'label' => 'Home',                  'url' => 'index.php'],
    ['id' => 'about',      'label' => 'About Us',              'url' => 'about.php'],
    ['id' => 'services',   'label' => 'Consultancy Services',  'url' => 'services.php', 'mega' => 'services'],
    ['id' => 'expertise',  'label' => 'Technical Expertise',   'url' => 'technical-expertise.php', 'mega' => 'expertise'],
    ['id' => 'industries', 'label' => 'Industries',            'url' => 'industries.php'],
    ['id' => 'projects',   'label' => 'Projects',              'url' => 'projects.php'],
    ['id' => 'blogs',      'label' => 'Knowledge Centre',      'url' => 'blogs.php'],
    ['id' => 'contact',    'label' => 'Contact Us',            'url' => 'contact.php'],
];

// Three Core Business Pillars
$corePillars = [
    [
        'number' => '01',
        'title'  => 'Technical Consultancy',
        'subtitle' => 'Design-Stage Specifications & System Engineering',
        'description' => 'Independent waterproofing design, material selection advisory, BOQ preparation, and tender specifications tailored to structural geometry and site exposure.',
        'points' => [
            'Structural drawing review & detailing',
            'Unbiased system & material selection',
            'Tender & BOQ specification drafting',
        ],
        'link'   => 'services.php',
        'cta'    => 'Explore Consultancy',
        'image'  => 'assets/images/banner/hero-2.jpg',
    ],
    [
        'number' => '02',
        'title'  => 'Project Advisory',
        'subtitle' => 'On-Site Quality Assurance & Supervision',
        'description' => 'Structured project evaluation, applicator methodology review, stage-wise quality inspections, and technical supervision during execution.',
        'points' => [
            'Pre-application substrate readiness checks',
            'Stage-wise quality assessment audits',
            'Method statement & mock-up verification',
        ],
        'link'   => 'service-details.php?slug=project-supervision',
        'cta'    => 'View Advisory Scope',
        'image'  => 'assets/images/about/about-inspect.jpg',
    ],
    [
        'number' => '03',
        'title'  => 'Problem Resolution',
        'subtitle' => 'Root-Cause Investigation & Rehabilitation',
        'description' => 'Forensic leakage investigation, moisture diagnostics, failure analysis, and engineering-led remedial consultancy for distressed or leaking structures.',
        'points' => [
            'Non-destructive leakage diagnostics',
            'Waterproofing failure root-cause analysis',
            'Practical remedial rehabilitation schemes',
        ],
        'link'   => 'service-details.php?slug=leakage-investigation',
        'cta'    => 'Request Assessment',
        'image'  => 'assets/images/banner/hero-3.jpg',
    ],
];

// Interactive Building Hotspots (Conceptual Architectural Cross-Section)
$buildingHotspots = [
    [
        'id'      => 'terrace',
        'label'   => 'Terrace & Roof',
        'code'    => 'EL +42.0M',
        'x'       => 50,
        'y'       => 16,
        'summary' => 'Exposed to thermal cycling, UV radiation, ponding water, and structural movement at parapets and expansion joints.',
        'risks'   => 'Slope deficiencies, parapet flashing failure, UV degradation, and solar/MEP penetration leaks.',
        'systems' => 'Polyurethane (PU) membranes, acrylic elastomeric systems, or protected inverted roof assemblies.',
        'service_slug' => 'waterproofing-system-selection',
        'service_cta'  => 'Explore Roof System Selection',
    ],
    [
        'id'      => 'water-tank',
        'label'   => 'Overhead & Underground Water Tanks',
        'code'    => 'EL +45.5M',
        'x'       => 68,
        'y'       => 11,
        'summary' => 'Constant hydrostatic pressure requiring food-grade, non-toxic, crack-bridging internal linings and watertight pipe sleeves.',
        'risks'   => 'Chlorine/chemical attack, tie-rod seepage, honeycomb leakage, and potable water contamination.',
        'systems' => 'Food-grade epoxy/PU linings, crystalline admixtures, and polymer-modified cementitious coatings.',
        'service_slug' => 'material-selection-advisory',
        'service_cta'  => 'View Material Advisory',
    ],
    [
        'id'      => 'swimming-pool',
        'label'   => 'Swimming Pool & Water Bodies',
        'code'    => 'EL +12.0M',
        'x'       => 78,
        'y'       => 44,
        'summary' => 'Dynamic water loads, chemical treatment exposure, and tile-bed saturation on elevated slabs or podium decks.',
        'risks'   => 'Debonding of tiles, efflorescence, skimmer/light niche seepage, and structural slab corrosion.',
        'systems' => 'Flexible two-component cementitious or PU membranes beneath compatible tile adhesives and epoxy grouts.',
        'service_slug' => 'technical-specifications',
        'service_cta'  => 'Review Technical Specifications',
    ],
    [
        'id'      => 'podium',
        'label'   => 'Landscaped Podium',
        'code'    => 'EL +09.5M',
        'x'       => 26,
        'y'       => 48,
        'summary' => 'Heavy overburden from soil, planters, driveways, and drainage layers where post-construction repairs are highly disruptive.',
        'risks'   => 'Root penetration, trapped sub-surface water, construction joint leakage into basements below.',
        'systems' => 'Root-resistant dual-layer membranes, dimpled drainage boards, geotextiles, and protection screeds.',
        'service_slug' => 'waterproofing-consultancy',
        'service_cta'  => 'Consult on Podium Design',
    ],
    [
        'id'      => 'parking-deck',
        'label'   => 'Parking Deck & Ramps',
        'code'    => 'EL +04.0M',
        'x'       => 62,
        'y'       => 56,
        'summary' => 'Vehicular abrasion, dynamic braking shear, oil/fuel spills, and thermal movement across wide-span decks.',
        'risks'   => 'Delamination of wearing course, crack propagation, and chloride/water ingress into reinforcement.',
        'systems' => 'Trafficable polyurethane deck coatings with quartz broadcast and heavy-duty joint sealants.',
        'service_slug' => 'quality-assessment',
        'service_cta'  => 'Explore Quality Assessment',
    ],
    [
        'id'      => 'structural-joints',
        'label'   => 'Expansion & Construction Joints',
        'code'    => 'JNT-04',
        'x'       => 46,
        'y'       => 42,
        'summary' => 'Critical movement planes where most building leakages originate if detailing and termination are neglected.',
        'risks'   => 'Waterstop displacement during concreting, sealant adhesion failure, and differential settlement.',
        'systems' => 'Hydrophilic waterbars, PVC/TPE waterstops, preformed elastomeric joint tapes, and PU/polysulphide sealants.',
        'service_slug' => 'waterproofing-audits',
        'service_cta'  => 'Book a Joint & Design Audit',
    ],
    [
        'id'      => 'retaining-wall',
        'label'   => 'Retaining Walls',
        'code'    => 'EL -06.5M',
        'x'       => 18,
        'y'       => 72,
        'summary' => 'Sub-surface earth-retaining elements subjected to lateral groundwater head, backfill pressure, and tie-hole vulnerabilities.',
        'risks'   => 'Tie-rod hole seepage, cold joint honeycombing, and membrane puncture during backfilling.',
        'systems' => 'Pre-applied or post-applied sheet membranes, crystalline concrete, and protective drainage boards.',
        'service_slug' => 'project-supervision',
        'service_cta'  => 'Explore Site Supervision',
    ],
    [
        'id'      => 'basement',
        'label'   => 'Basement Raft & Substructure',
        'code'    => 'EL -10.0M',
        'x'       => 50,
        'y'       => 82,
        'summary' => 'Below-water-table foundation slabs facing continuous upward hydrostatic uplift and aggressive soil chemistry.',
        'risks'   => 'Active groundwater ingress, pile-cap detailing gaps, lift-pit flooding, and rebar corrosion.',
        'systems' => 'Fully bonded pre-applied HDPE/TPO membranes, integral crystalline waterproofing, and targeted PU/acrylic grouting.',
        'service_slug' => 'leakage-investigation',
        'service_cta'  => 'Investigate Basement Leakage',
    ],
];

// Why Choose Us (6 Core Differentiators)
$whyChooseUs = [
    [
        'number' => '01',
        'title'  => 'Independent & Unbiased Recommendations',
        'description' => 'CPI operates strictly as an independent technical consultancy — never tied to a single chemical manufacturer or applicator. Every system recommendation is driven purely by structural suitability and engineering merit.',
        'image'  => 'assets/images/banner/hero-1.jpg',
    ],
    [
        'number' => '02',
        'title'  => 'Design-Stage Risk Elimination',
        'description' => 'Over 70% of waterproofing failures trace back to detailing gaps at the drawing board. We review structural and architectural drawings early to resolve junctions, slopes, and terminations before concreting begins.',
        'image'  => 'assets/images/banner/hero-2.jpg',
    ],
    [
        'number' => '03',
        'title'  => 'Long-Term Cost Optimisation',
        'description' => 'Avoiding over-specification and preventing premature rework saves developers and institutions multiples of the initial consultancy fee across the lifecycle of the asset.',
        'image'  => 'assets/images/about/about-main.jpg',
    ],
    [
        'number' => '04',
        'title'  => 'On-Site Quality Assurance',
        'description' => 'Even the best specification fails without disciplined execution. Our structured site audits verify substrate preparation, mixing ratios, dry film thickness, and flood testing.',
        'image'  => 'assets/images/about/about-inspect.jpg',
    ],
    [
        'number' => '05',
        'title'  => 'Structural Lifespan & Asset Protection',
        'description' => 'Moisture ingress accelerates reinforcement corrosion and concrete spalling. Proper waterproofing protects the structural frame, interior finishes, and long-term asset value.',
        'image'  => 'assets/images/banner/hero-3.jpg',
    ],
    [
        'number' => '06',
        'title'  => 'Specialised Technical Expertise',
        'description' => 'Led by Mr. R. Pankaj Mathur with 34+ years of industry experience (flagged for verification), CPI bridges polymer chemistry with practical civil engineering.',
        'image'  => 'assets/images/founder/founder-placeholder.svg',
    ],
];

// 7-Step Consultancy Process
$processSteps = [
    ['step' => '01', 'title' => 'Initial Consultation',       'desc' => 'Understanding project scope, structural drawings, site conditions, and performance expectations.'],
    ['step' => '02', 'title' => 'Site Inspection',            'desc' => 'Physical walkthrough, moisture mapping, substrate evaluation, and exposure assessment.'],
    ['step' => '03', 'title' => 'Technical Investigation',    'desc' => 'Root-cause diagnostics for existing leakages or geotechnical/hydrostatic review for new builds.'],
    ['step' => '04', 'title' => 'System Selection',           'desc' => 'Unbiased comparative evaluation of waterproofing technologies suited to each structural zone.'],
    ['step' => '05', 'title' => 'Design & Recommendations',   'desc' => 'Detailed technical specifications, junction details, BOQ inputs, and method statements.'],
    ['step' => '06', 'title' => 'Quality Supervision',        'desc' => 'Stage-wise site inspections, mock-up approvals, and execution compliance verification.'],
    ['step' => '07', 'title' => 'Final Assessment',           'desc' => 'Ponding/flood testing review, snag closure, and handover technical documentation.'],
];

// Industries Served
$industriesList = [
    [
        'id'          => 'real-estate',
        'title'       => 'Real Estate Developers & Builders',
        'short'       => 'High-rise residential towers, townships, basements, podiums, and clubhouses.',
        'challenges'  => 'Tight construction schedules, multi-level basements, landscaped podiums, and post-handover defect liability.',
        'value'       => 'Standardised specifications across towers, vendor-neutral BOQs, and stage-wise quality sign-offs.',
        'image'       => 'assets/images/industries/industry-commercial.jpg',
    ],
    [
        'id'          => 'government-psu',
        'title'       => 'Government Departments & PSUs',
        'short'       => 'Public buildings, secretariats, judicial complexes, and institutional estates.',
        'challenges'  => 'Compliance with CPWD/IS standards, transparent tender specifications, and long-term asset durability.',
        'value'       => 'Vendor-neutral technical specifications, audit-ready documentation, and independent quality verification.',
        'image'       => 'assets/images/banner/hero-1.jpg',
    ],
    [
        'id'          => 'architects-structural',
        'title'       => 'Architects & Structural Consultants',
        'short'       => 'Specialist waterproofing detailing integrated seamlessly into architectural & structural packages.',
        'challenges'  => 'Complex geometries, green roofs, expansion joints, and facade-to-slab interfaces.',
        'value'       => 'CAD-ready junction details, compatibility checks, and collaborative design-stage advisory.',
        'image'       => 'assets/images/banner/hero-2.jpg',
    ],
    [
        'id'          => 'industrial-infra',
        'title'       => 'Industrial & Infrastructure Projects',
        'short'       => 'Manufacturing plants, warehouses, water retaining structures, and utility corridors.',
        'challenges'  => 'Chemical exposure, heavy floor loads, thermal shock, and continuous operational uptime.',
        'value'       => 'Protective coating systems, chemical-resistant linings, and minimal-downtime rehabilitation.',
        'image'       => 'assets/images/industries/industry-commercial.jpg',
    ],
    [
        'id'          => 'healthcare',
        'title'       => 'Healthcare Institutions',
        'short'       => 'Multi-specialty hospitals, diagnostic centres, and sterile clinical facilities.',
        'challenges'  => 'Zero tolerance for dampness, fungal growth, or operational disruption during remedial works.',
        'value'       => 'Hygienic, low-VOC system selection and non-intrusive diagnostic & rehabilitation planning.',
        'image'       => 'assets/images/about/about-main.jpg',
    ],
    [
        'id'          => 'education',
        'title'       => 'Educational Institutions',
        'short'       => 'Universities, campuses, laboratories, hostels, and auditoriums.',
        'challenges'  => 'Large exposed roof spans, wet areas, and multi-building campus maintenance.',
        'value'       => 'Lifecycle-cost optimised waterproofing strategies and preventive maintenance audits.',
        'image'       => 'assets/images/banner/hero-3.jpg',
    ],
    [
        'id'          => 'facility-management',
        'title'       => 'Facility Management Companies',
        'short'       => 'Commercial IT parks, corporate campuses, and operational retail malls.',
        'challenges'  => 'Recurring terrace or basement seepage, expansion joint wear, and tenant disruption.',
        'value'       => 'Pinpoint leakage diagnostics and targeted, cost-effective remedial scopes.',
        'image'       => 'assets/images/about/about-inspect.jpg',
    ],
    [
        'id'          => 'existing-buildings',
        'title'       => 'Existing Building Owners',
        'short'       => 'Independent residences, heritage properties, housing societies, and commercial buildings.',
        'challenges'  => 'Chronic dampness, ceiling spalling, bathroom/terrace leaks, and conflicting contractor quotes.',
        'value'       => 'Honest, independent root-cause diagnosis before spending on expensive treatments.',
        'image'       => 'assets/images/industries/industry-commercial.jpg',
    ],
];
