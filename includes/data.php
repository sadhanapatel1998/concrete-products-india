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
        'subtitle' => 'Design & Tender Specifications',
        'description' => 'Independent waterproofing design, material selection, and tender BOQs tailored to structural exposure.',
        'points' => [
            'Drawing & junction detailing',
            'Vendor-neutral system selection',
            'Tender & BOQ specifications',
        ],
        'link'   => 'services.php',
        'cta'    => 'Explore Consultancy',
        'image'  => 'assets/images/pillars/cpi-pillar-img-1.jpg',
    ],
    [
        'number' => '02',
        'title'  => 'Project Advisory',
        'subtitle' => 'On-Site Quality & Supervision',
        'description' => 'Structured site evaluations, method statement reviews, and milestone quality inspections during execution.',
        'points' => [
            'Substrate readiness checks',
            'Stage-wise quality audits',
            'Mock-up & flood-test verification',
        ],
        'link'   => 'service-details.php?slug=project-supervision',
        'cta'    => 'View Advisory Scope',
        'image'  => 'assets/images/pillars/cpi-pillar-img-2.jpg',
    ],
    [
        'number' => '03',
        'title'  => 'Problem Resolution',
        'subtitle' => 'Diagnostics & Rehabilitation',
        'description' => 'Forensic leakage investigation and practical remedial engineering for distressed or leaking structures.',
        'points' => [
            'Non-destructive diagnostics',
            'Root-cause failure analysis',
            'Targeted remedial schemes',
        ],
        'link'   => 'service-details.php?slug=leakage-investigation',
        'cta'    => 'Request Assessment',
        'image'  => 'assets/images/pillars/cpi-pillar-img-3.jpg',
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
        'image'   => 'assets/images/blogs/blog-engineering.jpg',
        'summary' => 'Exposed to thermal cycling, UV radiation, ponding water, and structural movement at parapets and expansion joints.',
        'risks'   => 'Slope deficiencies, parapet flashing failure, UV degradation, and solar/MEP penetration leaks.',
        'systems' => 'Polyurethane (PU) membranes, acrylic elastomeric systems, or protected inverted roof assemblies.',
        'service_slug' => 'waterproofing-system-selection',
        'service_cta'  => 'Explore Roof System Selection',
        'project_name' => 'Delhi Secretariat (Level 9 Terrace) & Raj Bhawan, Patna',
        'project_slug' => 'delhi-secretariat',
        'system_label' => 'Polyurethane (PU) Membranes',
        'system_slug'  => 'polyurethane-waterproofing-membranes',
    ],
    [
        'id'      => 'water-tank',
        'label'   => 'Overhead & Underground Water Tanks',
        'code'    => 'EL +45.5M',
        'x'       => 68,
        'y'       => 11,
        'image'   => 'assets/images/building-hotspots/water-tank.jpg',
        'summary' => 'Constant hydrostatic pressure requiring food-grade, non-toxic, crack-bridging internal linings and watertight pipe sleeves.',
        'risks'   => 'Chlorine/chemical attack, tie-rod seepage, honeycomb leakage, and potable water contamination.',
        'systems' => 'Food-grade epoxy/PU linings, crystalline admixtures, and polymer-modified cementitious coatings.',
        'service_slug' => 'material-selection-advisory',
        'service_cta'  => 'View Material Advisory',
        'project_name' => 'GGSIPU East Campus STP & Potable Water Tanks',
        'project_slug' => 'guru-gobind-singh-indraprastha-university',
        'system_label' => 'Cementitious Waterproofing',
        'system_slug'  => 'cementitious-waterproofing',
    ],
    [
        'id'      => 'swimming-pool',
        'label'   => 'Swimming Pool & Water Bodies',
        'code'    => 'EL +12.0M',
        'x'       => 78,
        'y'       => 44,
        'image'   => 'assets/images/building-hotspots/swimming-pool.jpg',
        'summary' => 'Dynamic water loads, chemical treatment exposure, and tile-bed saturation on elevated slabs or podium decks.',
        'risks'   => 'Debonding of tiles, efflorescence, skimmer/light niche seepage, and structural slab corrosion.',
        'systems' => 'Flexible two-component cementitious or PU membranes beneath compatible tile adhesives and epoxy grouts.',
        'service_slug' => 'technical-specifications',
        'service_cta'  => 'Review Technical Specifications',
        'project_name' => 'Rashtrapati Bhawan (North Court Snake Fountain)',
        'project_slug' => 'rashtrapati-bhawan',
        'system_label' => 'Acrylic & Polymer-Modified Coatings',
        'system_slug'  => 'acrylic-and-polymer-modified-coatings',
    ],
    [
        'id'      => 'podium',
        'label'   => 'Landscaped Podium',
        'code'    => 'EL +09.5M',
        'x'       => 26,
        'y'       => 48,
        'image'   => 'assets/images/building-hotspots/podium.jpg',
        'summary' => 'Heavy overburden from soil, planters, driveways, and drainage layers where post-construction repairs are highly disruptive.',
        'risks'   => 'Root penetration, trapped sub-surface water, construction joint leakage into basements below.',
        'systems' => 'Root-resistant dual-layer membranes, dimpled drainage boards, geotextiles, and protection screeds.',
        'service_slug' => 'waterproofing-consultancy',
        'service_cta'  => 'Consult on Podium Design',
        'project_name' => 'Signature Global Deluxe DXP (Double Podium)',
        'project_slug' => 'signature-global-deluxe-dxp',
        'system_label' => 'Liquid-Applied Waterproofing',
        'system_slug'  => 'liquid-applied-waterproofing',
    ],
    [
        'id'      => 'parking-deck',
        'label'   => 'Parking Deck & Ramps',
        'code'    => 'EL +04.0M',
        'x'       => 62,
        'y'       => 56,
        'image'   => 'assets/images/building-hotspots/parking-deck.jpg',
        'summary' => 'Vehicular abrasion, dynamic braking shear, oil/fuel spills, and thermal movement across wide-span decks.',
        'risks'   => 'Delamination of wearing course, crack propagation, and chloride/water ingress into reinforcement.',
        'systems' => 'Trafficable polyurethane deck coatings with quartz broadcast and heavy-duty joint sealants.',
        'service_slug' => 'quality-assessment',
        'service_cta'  => 'Explore Quality Assessment',
        'project_name' => 'Signature Global Titanium SPR (Multi-Level Decks)',
        'project_slug' => 'signature-global-titanium-spr',
        'system_label' => 'Polyurethane (PU) Membranes',
        'system_slug'  => 'polyurethane-waterproofing-membranes',
    ],
    [
        'id'      => 'structural-joints',
        'label'   => 'Expansion & Construction Joints',
        'code'    => 'JNT-04',
        'x'       => 46,
        'y'       => 42,
        'image'   => 'assets/images/building-hotspots/structural-joints.jpg',
        'summary' => 'Critical movement planes where most building leakages originate if detailing and termination are neglected.',
        'risks'   => 'Waterstop displacement during concreting, sealant adhesion failure, and differential settlement.',
        'systems' => 'Hydrophilic waterbars, PVC/TPE waterstops, preformed elastomeric joint tapes, and PU/polysulphide sealants.',
        'service_slug' => 'waterproofing-audits',
        'service_cta'  => 'Book a Joint & Design Audit',
        'project_name' => 'GGSIPU Auditorium Dome Sloped Joints',
        'project_slug' => 'guru-gobind-singh-indraprastha-university',
        'system_label' => 'Hydrophobic Joint Sealing Systems',
        'system_slug'  => 'hydrophobic-joint-sealing-systems',
    ],
    [
        'id'      => 'retaining-wall',
        'label'   => 'Retaining Walls',
        'code'    => 'EL -06.5M',
        'x'       => 18,
        'y'       => 72,
        'image'   => 'assets/images/building-hotspots/retaining-wall.jpg',
        'summary' => 'Sub-surface earth-retaining elements subjected to lateral groundwater head, backfill pressure, and tie-hole vulnerabilities.',
        'risks'   => 'Tie-rod hole seepage, cold joint honeycombing, and membrane puncture during backfilling.',
        'systems' => 'Pre-applied or post-applied sheet membranes, crystalline concrete, and protective drainage boards.',
        'service_slug' => 'project-supervision',
        'service_cta'  => 'Explore Site Supervision',
        'project_name' => 'Delhi High Court "S" Block Retaining Walls',
        'project_slug' => 'delhi-high-court-s-block-zakir-hussain-marg',
        'system_label' => 'Sheet & Bituminous Membranes',
        'system_slug'  => 'sheet-and-bituminous-membranes',
    ],
    [
        'id'      => 'basement',
        'label'   => 'Basement Raft & Substructure',
        'code'    => 'EL -10.0M',
        'x'       => 50,
        'y'       => 82,
        'image'   => 'assets/images/building-hotspots/Basement-raft.jpg',
        'summary' => 'Below-water-table foundation slabs facing continuous upward hydrostatic uplift and aggressive soil chemistry.',
        'risks'   => 'Active groundwater ingress, pile-cap detailing gaps, lift-pit flooding, and rebar corrosion.',
        'systems' => 'Fully bonded pre-applied HDPE/TPO membranes, integral crystalline waterproofing, and targeted PU/acrylic grouting.',
        'service_slug' => 'leakage-investigation',
        'service_cta'  => 'Investigate Basement Leakage',
        'project_name' => 'Delhi High Court "S" Block (Triple Basement)',
        'project_slug' => 'delhi-high-court-s-block-zakir-hussain-marg',
        'system_label' => 'Crystalline Waterproofing',
        'system_slug'  => 'crystalline-waterproofing',
    ],
];

// Why Choose Us (6 Core Differentiators from Company Profile PDF — Icon-Driven)
$whyChooseUs = [
    [
        'number' => '01',
        'icon'   => 'bi-shield-check',
        'title'  => 'Unbiased, Product-Agnostic Solutions',
        'description' => 'Unlike contractors or chemical manufacturers who push specific brands, CPI has no product to sell. We evaluate soil, hydrostatic pressure, and weather cycles to specify the exact system your structure demands.',
    ],
    [
        'number' => '02',
        'icon'   => 'bi-compass',
        'title'  => 'Design-Stage Risk Elimination',
        'description' => 'Most leaks occur at structural junctions, expansion joints, and pipe penetrations. We integrate with your architects and structural engineers during the GFC stage to deliver custom CAD detailing, specifications, and accurate BOQs.',
    ],
    [
        'number' => '03',
        'icon'   => 'bi-graph-down-arrow',
        'title'  => 'Massive Long-Term Cost Savings',
        'description' => 'Waterproofing is less than 1–2% of total construction cost, yet accounts for over 80% of post-handover defects. Rectifying a failed system after occupancy costs 10 to 50 times more than getting it right the first time.',
    ],
    [
        'number' => '04',
        'icon'   => 'bi-clipboard2-check',
        'title'  => 'Strict On-Site Quality Assurance & Testing',
        'description' => 'Even the best material fails on a poorly prepared surface. We act as your technical watchdog on-site—verifying substrate preparation, Dry Film Thickness (DFT), flood tests, and milestone sign-offs before screeds cover the work.',
    ],
    [
        'number' => '05',
        'icon'   => 'bi-building-check',
        'title'  => 'Extended Structural Lifespan & Asset Value',
        'description' => 'Moisture intrusion silently corrodes steel reinforcement, weakens concrete, and fosters mould growth. A watertight building envelope safeguards structural integrity, thermal efficiency, and long-term property value.',
    ],
    [
        'number' => '06',
        'icon'   => 'bi-award',
        'title'  => 'Cost-Effective Engineering',
        'description' => 'Led by Mr. R. Pankaj Mathur (34+ years overall experience: 26 years in waterproofing, 6 years in cement, 2 years in construction), our consultancy ensures the right product at the right thickness—eliminating over-specification and wastage.',
    ],
];

// Consultant Responsibilities (from Page 2 of Company Content PDF)
$consultantResponsibilities = [
    'Manage waterproofing projects and technical teams from inception to completion across new and existing structures.',
    'Provide critical evaluation of building envelope performance.',
    'Deliver expert input to design and construction teams with strong emphasis on waterproofing systems.',
    'Provide detailed specifications for appropriate material selection and junction detailing.',
    'Conduct forensic investigations of existing failing waterproofing systems.',
    'Draft accurate design-stage waterproofing specifications and equivalent lists of makes for all building zones.',
    'Inspect and supervise ongoing waterproofing works on site.',
    'Prepare professional technical review and inspection reports.',
    'Manage progress reporting, technical findings discussions, recommendations, and project close-out.',
    'Coordinate project scheduling and implementation milestones.',
    'Conduct project meetings and technical training sessions for site teams when required.',
    'Coordinate periodically with civil contractors and authorised waterproofing applicators to review work progress.',
];

// Consultancy Divisions (from Page 2 of Company Content PDF)
$consultancyDivisions = [
    [
        'title' => 'Diagnostic & Investigation Services',
        'desc'  => 'Leak mapping, moisture/ingress assessment, concrete and joint condition evaluation, and root-cause failure analysis.',
    ],
    [
        'title' => 'Design & Specification Advisory',
        'desc'  => 'Compatible system selection (PU, crystalline, cementitious, injection grouting, hydrophobic joint tapes), critical junction detailing, and QA/QC protocols.',
    ],
    [
        'title' => 'Independent Governance & Assurance',
        'desc'  => 'Clear consultant boundaries offering objective technical audits, third-party reviews, and performance-based specifications.',
    ],
];

// 7-Step Consultancy Process
$processSteps = [
    ['step' => '01', 'phase' => 'DISCOVERY',    'icon' => 'bi-chat-square-text',   'title' => 'Initial Consultation',     'desc' => 'Understanding project scope, structural drawings, site conditions, and performance expectations.'],
    ['step' => '02', 'phase' => 'SITE AUDIT',   'icon' => 'bi-search',             'title' => 'Site Inspection',          'desc' => 'Physical walkthrough, moisture mapping, substrate evaluation, and exposure assessment.'],
    ['step' => '03', 'phase' => 'DIAGNOSTICS',  'icon' => 'bi-activity',           'title' => 'Technical Investigation',  'desc' => 'Root-cause diagnostics for existing leakages or hydrostatic review for new builds.'],
    ['step' => '04', 'phase' => 'EVALUATION',   'icon' => 'bi-layers',             'title' => 'System Selection',         'desc' => 'Unbiased comparative evaluation of waterproofing technologies suited to each structural zone.'],
    ['step' => '05', 'phase' => 'ENGINEERING',  'icon' => 'bi-file-earmark-ruled', 'title' => 'Design & Recommendations', 'desc' => 'Detailed technical specifications, junction details, BOQ inputs, and method statements.'],
    ['step' => '06', 'phase' => 'EXECUTION',    'icon' => 'bi-clipboard2-check',   'title' => 'Quality Supervision',      'desc' => 'Stage-wise site inspections, mock-up approvals, and execution compliance verification.'],
    ['step' => '07', 'phase' => 'HANDOVER',     'icon' => 'bi-award',              'title' => 'Final Assessment',         'desc' => 'Ponding/flood testing review, snag closure, and handover technical documentation.'],
];

// Industries Served
$industriesList = [
    [
        'id'          => 'real-estate',
        'title'       => 'Real Estate Developers & Builders',
        'short'       => 'High-rise residential towers, townships, basements, podiums, and clubhouses.',
        'challenges'  => 'Tight construction schedules, multi-level basements, landscaped podiums, and post-handover defect liability.',
        'value'       => 'Standardised specifications across towers, vendor-neutral BOQs, and stage-wise quality sign-offs.',
        'image'       => 'assets/images/industries/real-estate.jpg',
    ],
    [
        'id'          => 'government-psu',
        'title'       => 'Government Departments & PSUs',
        'short'       => 'Public buildings, secretariats, judicial complexes, and institutional estates.',
        'challenges'  => 'Compliance with CPWD/IS standards, transparent tender specifications, and long-term asset durability.',
        'value'       => 'Vendor-neutral technical specifications, audit-ready documentation, and independent quality verification.',
        'image'       => 'assets/images/projects/delhi-secretariat.jpg',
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
        'image'       => 'assets/images/industries/industrial-infra.jpg',
    ],
    [
        'id'          => 'healthcare',
        'title'       => 'Healthcare Institutions',
        'short'       => 'Multi-specialty hospitals, diagnostic centres, and sterile clinical facilities.',
        'challenges'  => 'Zero tolerance for dampness, fungal growth, or operational disruption during remedial works.',
        'value'       => 'Hygienic, low-VOC system selection and non-intrusive diagnostic & rehabilitation planning.',
        'image'       => 'assets/images/industries/healthcare.jpg',
    ],
    [
        'id'          => 'education',
        'title'       => 'Educational Institutions',
        'short'       => 'Universities, campuses, laboratories, hostels, and auditoriums.',
        'challenges'  => 'Large exposed roof spans, wet areas, and multi-building campus maintenance.',
        'value'       => 'Lifecycle-cost optimised waterproofing strategies and preventive maintenance audits.',
        'image'       => 'assets/images/industries/education.jpg',
    ],
    [
        'id'          => 'facility-management',
        'title'       => 'Facility Management Companies',
        'short'       => 'Commercial IT parks, corporate campuses, and operational retail malls.',
        'challenges'  => 'Recurring terrace or basement seepage, expansion joint wear, and tenant disruption.',
        'value'       => 'Pinpoint leakage diagnostics and targeted, cost-effective remedial scopes.',
        'image'       => 'assets/images/industries/facility-management.jpg',
    ],
    [
        'id'          => 'existing-buildings',
        'title'       => 'Existing Building Owners',
        'short'       => 'Independent residences, heritage properties, housing societies, and commercial buildings.',
        'challenges'  => 'Chronic dampness, ceiling spalling, bathroom/terrace leaks, and conflicting contractor quotes.',
        'value'       => 'Honest, independent root-cause diagnosis before spending on expensive treatments.',
        'image'       => 'assets/images/industries/existing-buildings.jpg',
    ],
];
