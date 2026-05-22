<?php
include 'db.php';

// Force system context runtime orientation
date_default_timezone_set("Asia/Kolkata");

// Fetch 5 most recent notices prioritizing pinned announcements
$notices = $conn->query("
    SELECT * FROM notices
    ORDER BY is_pinned DESC, id DESC
    LIMIT 5
");

// Fetch 5 most recent active recruitment openings
$posts = $conn->query("
    SELECT * FROM posts
    WHERE status='active'
    ORDER BY id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Army Recruitment Management System</title>
    
    <!-- Premium Structural Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-military: #e26720;
            --primary-dark: #14460a;
            --primary-slate: #0f172a;
            --accent-gold: #cd9e43;
            --accent-gold-hover: #1a4714;
            --accent-green: #16a34a;
            --text-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-canvas: #f8fafc;
            --bg-card: #ffffff;
            --border-element: #e2e8f0;
            --error-red: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Modernized Sticky Utility Navigation Header */
        .site-header {
            background-color: var(--primary-dark);
            border-bottom: 2px solid var(--accent-gold);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 0;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
        }

        .logo-icon {
            background: linear-gradient(135deg, var(--accent-gold), #b38630);
            width: 46px;
            height: 46px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--primary-dark);
            box-shadow: 0 2px 8px rgba(205, 158, 67, 0.3);
        }

        .logo-text h1 {
            font-family: 'Cinzel', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text-light);
            letter-spacing: 1px;
            line-height: 1.2;
        }

        .logo-text span {
            display: block;
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-nav {
            padding: 0.65rem 1.25rem;
            background-color: rgba(255, 255, 255, 0.03);
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            color: #e2e8f0;
            border: 1px solid rgba(226, 232, 240, 0.15);
        }

        .btn-nav:hover {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-gold);
            color: white;
        }

        .btn-nav-highlight {
            background-color: var(--accent-gold);
            color: var(--primary-dark);
            border-color: var(--accent-gold);
        }

        .btn-nav-highlight:hover {
            background-color: var(--accent-gold-hover);
            border-color: var(--accent-gold-hover);
            color: var(--primary-dark);
        }

        /* Cinematic Hero Presentation Frame */
        .hero-modern {
            background: linear-gradient(135deg, #090d16 0%, #111a2e 100%);
            color: white;
            padding: 6.5rem 0;
            position: relative;
            border-bottom: 1px solid var(--border-element);
        }

        .hero-modern::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-military), var(--accent-gold), var(--primary-military));
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            align-items: center;
            gap: 4rem;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(205, 158, 67, 0.12);
            padding: 0.4rem 1.1rem;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--accent-gold);
            border: 1px solid rgba(205, 158, 67, 0.25);
            margin-bottom: 1.75rem;
            text-transform: uppercase;
        }

        .hero-content h2 {
            font-family: 'Cinzel', serif;
            font-size: 3.25rem;
            font-weight: 700;
            line-height: 1.15;
            color: white;
            margin-bottom: 1.25rem;
        }

        .hero-content h2 span {
            color: var(--accent-gold);
        }

        .hero-desc {
            font-size: 1.05rem;
            color: #94a3b8;
            max-width: 600px;
            margin-bottom: 2.5rem;
            line-height: 1.7;
        }

        .cta-row {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .btn-primary {
            background-color: var(--accent-gold);
            color: var(--primary-dark);
            padding: 0.9rem 2.2rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 14px rgba(205, 158, 67, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background-color: var(--accent-gold-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(205, 158, 67, 0.4);
        }

        .btn-outline-light {
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: white;
            padding: 0.9rem 2.2rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: white;
        }

        /* Performance Metric Dashboard Cards */
        .hero-stats {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 16px;
            padding: 2.25rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 1.25rem;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.12);
        }

        .stat-item:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .stat-icon-wrapper {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--accent-gold);
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #94a3b8;
            font-weight: 500;
        }

        /* Section Layout Architecture */
        .section {
            margin-top: 5rem;
        }

        .section-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2.5rem;
            border-bottom: 1px solid var(--border-element);
            padding-bottom: 1rem;
        }

        .section-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title span {
            color: var(--accent-gold);
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2rem;
        }

        .card {
            background: var(--bg-card);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border-element);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.03);
        }

        .notice-card { border-top: 4px solid var(--accent-gold); }
        .post-card { border-top: 4px solid var(--primary-military); }

        .card-header-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            gap: 1rem;
        }

        .card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-slate);
            line-height: 1.4;
        }

        .pin-badge {
            font-size: 0.65rem;
            background: #fef3c7;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            color: #b45309;
            font-weight: 700;
            letter-spacing: 0.5px;
            flex-shrink: 0;
        }

        .card p {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .drive-date-metric {
            font-size: 0.85rem;
            background: var(--bg-canvas);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            color: var(--text-dark);
            font-weight: 500;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-badge {
            align-self: flex-start;
            padding: 0.3rem 0.9rem;
            border-radius: 4px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .status-open { background-color: #dcfce7; color: #166534; }
        .status-closed { background-color: #fee2e2; color: #991b1b; }

        .card-action-link {
            margin-top: auto;
            text-decoration: none;
            background: var(--primary-slate);
            color: white;
            text-align: center;
            padding: 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.88rem;
        }

        .card-action-link:hover {
            background: var(--primary-military);
        }

        /* Process Flow Component Architecture */
        .split-dashboard-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .flow-vertical-stack {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .flow-item-card {
            background: var(--bg-card);
            border: 1px solid var(--border-element);
            padding: 1.25rem 1.5rem;
            border-radius: 8px;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .flow-index {
            width: 32px;
            height: 32px;
            background: var(--bg-canvas);
            border: 1px solid var(--border-element);
            color: var(--text-dark);
            font-weight: 700;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.9rem;
        }

        .flow-item-card:hover .flow-index {
            background-color: var(--primary-military);
            color: white;
            border-color: var(--primary-military);
        }

        .flow-body h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary-slate);
            margin-bottom: 0.25rem;
        }

        .flow-body p {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 0;
        }

        /* Guideline Panels */
        .guidelines-wrapper {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--border-element);
            padding: 2.5rem;
        }

        .instruction-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .instruction-item {
            display: flex;
            gap: 12px;
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        .instruction-item span {
            color: var(--accent-green);
            flex-shrink: 0;
            font-weight: bold;
        }

        .guideline-actions {
            border-top: 1px solid var(--border-element);
            padding-top: 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        /* Professional Utility Footer Layout */
        .footer {
            background-color: var(--primary-dark);
            color: #94a3b8;
            padding: 4rem 0 3rem 0;
            margin-top: 6rem;
            border-top: 3px solid var(--primary-military);
            font-size: 0.9rem;
        }

        .footer-top-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 2rem;
        }

        .footer-brand h3 {
            font-family: 'Cinzel', serif;
            color: white;
            font-size: 1.2rem;
            margin-bottom: 0.75rem;
            letter-spacing: 0.5px;
        }

        .footer-contact-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
            text-align: right;
        }

        .contact-line {
            color: #e2e8f0;
            font-weight: 600;
        }

        .footer-bottom-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #64748b;
        }

        /* Screen Size Optimization Adaptations */
        @media (max-width: 1024px) {
            .hero-grid { grid-template-columns: 1fr; gap: 3rem; }
            .split-dashboard-row { grid-template-columns: 1fr; gap: 3rem; }
            .footer-top-grid { grid-template-columns: 1fr; gap: 2rem; }
            .footer-contact-box { align-items: flex-start; text-align: left; }
        }

        @media (max-width: 768px) {
            body { padding-top: 0; }
            .header-inner { flex-direction: column; gap: 1.25rem; text-align: center; }
            .hero-modern { padding: 4rem 0; }
            .hero-content h2 { font-size: 2.25rem; }
            .instruction-grid { grid-template-columns: 1fr; }
            .guideline-actions { flex-direction: column; align-items: stretch; }
            .guideline-actions .btn-primary, .guideline-actions .btn-outline-light { justify-content: center; }
            .footer-bottom-row { flex-direction: column; gap: 1rem; text-align: center; }
        }
    </style>
</head>
<body>

<!-- Global Utilities Navigation Header -->
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo-area">
            <div class="logo-icon"></div>
            <div class="logo-text">
                <h1>Indian Army Recruitment </h1>
                <span>Recruitment Management <Portal>Portal</Portal></span>
            </div>
        </a>

        <nav class="nav-links">
            <a href="register.php" class="btn-nav"> New Candidate Register</a>
            <a href="login.php" class="btn-nav">Candidate Login</a>
            <a href="admin/login.php" class="btn-nav">Admin Login</a>
           <!--- <a href="center/login.php" class="btn-nav btn-nav-highlight"></a>----!>
        </nav>
    </div>
</header>

<!-- Primary Action Banner Frame -->
<section class="hero-modern">
    <div class="container hero-grid">
        <div class="hero-content">
            <div class="hero-badge">Agnipath · Regular Commission · Technical Selection</div>
            <h2>Serve With Honor<br><span>Build Your Legacy</span></h2>
            <p class="hero-desc">
                Execute online tracking and submissions for processing workflows with the Indian Army. Evaluate tracking metrics, verify biometric profiles, download assignment hall tickets, and complete computer-based evaluation testing cycles securely.
            </p>
            <div class="cta-row">
                <a href="register.php" class="btn-primary">
                    Start Entry Registration
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21.14 12l-8.29-8.29-1.42 1.42L16.86 11H5v2z"/></svg>
                </a>
                <a href="login.php" class="btn-outline-light">Candidate Dashbord</a>
            </div>
        </div>

        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-icon-wrapper">📊</div>
                <div>
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Active Enlistment Requests</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon-wrapper">🏢</div>
                <div>
                    <div class="stat-number">250+</div>
                    <div class="stat-label">Verified Examination Centers</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon-wrapper">🎖️</div>
                <div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Active Command Post Matrices</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Notice Board Module Frame -->
<main class="container section">
    <div class="section-header-row">
        <h3 class="section-title">Official <span>Notice Board</span></h3>
    </div>

    <div class="card-grid">
        <?php if ($notices && $notices->num_rows === 0): ?>
            <div class="card notice-card">
                <div class="card-header-meta">
                    <h3>No Active Notices Posted</h3>
                </div>
                <p>All official strategic policy directives and recruitment scheduling releases will appear within this monitor.</p>
            </div>
        <?php endif; ?>

        <?php if ($notices): ?>
            <?php while ($notice = $notices->fetch_assoc()): ?>
                <div class="card notice-card">
                    <div class="card-header-meta">
                        <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                        <?php if (isset($notice['is_pinned']) && $notice['is_pinned'] == 1): ?>
                            <span class="pin-badge">NEW</span>
                        <?php endif; ?>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($notice['message'])); ?></p>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</main>

<!-- Recruitment Openings Section -->
<section class="container section">
    <div class="section-header-row">
        <h3 class="section-title"> Active <span>Recruitment Drives</span></h3>
    </div>

    <div class="card-grid">
        <?php if ($posts && $posts->num_rows === 0): ?>
            <div class="card post-card">
                <div class="card-header-meta">
                    <h3>No Operations Pending</h3>
                </div>
                <p>There are currently no active recruitment commission windows open. Check back systematically for scheduled updates.</p>
            </div>
        <?php endif; ?>

        <?php if ($posts): ?>
            <?php while ($post = $posts->fetch_assoc()): 
                $now      = strtotime(date("Y-m-d H:i:s"));
                $start    = strtotime($post['start_date']);
                $end      = strtotime($post['end_date']);
                $is_open  = ($now >= $start && $now <= $end);
            ?>
                <div class="card post-card">
                    <div class="card-header-meta">
                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                        <?php if ($is_open): ?>
                            <span class="status-badge status-open">Open</span>
                        <?php else: ?>
                            <span class="status-badge status-closed">Closed</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="drive-date-metric">
                         Schedule: <?php echo date("d M Y", $start); ?> – <?php echo date("d M Y", $end); ?>
                    </div>

                    <p>Execute identity authentication protocol checks to evaluate targeted age threshold matrices and complete operational filings.</p>
                    
                    <a href="login.php" class="card-action-link">Apply now </a>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Functional Architecture Process Flow Breakdown Map -->
<section class="container section">
    <div class="split-dashboard-row">
        <div>
            <div class="section-header-row">
                <h3 class="section-title"> Candidate <span>Selection Process</span></h3>
            </div>
            <div class="flow-vertical-stack">
                <div class="flow-item-card">
                    <div class="flow-index">01</div>
                    <div class="flow-body">
                        <h4>Secure Registration</h4>
<p>Create a verified candidate profile using validated personal details, identity information, uploaded documents, and active contact credentials.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">02</div>
                    <div class="flow-body">
                        <h4>Eligibility Matrix Validation</h4>
                        <p>Automated evaluation checking mechanisms parse scholastic aggregate records against standard structural limits.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">03</div>
                    <div class="flow-body">
                        <h4>Hall Ticket Generation</h4>
                        <p>Upon verification check approval by command administrators, hall admission passes are generated dynamically.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">04</div>
                    <div class="flow-body">
                        <h4>CBT Assessment Sequence</h4>
                        <p>Attend synchronized evaluation tracking sessions across assigned military command computing centers.</p>
                    </div>
                </div>
            </div>
        </div>

       <!-- <div>
            <div class="section-header-row">
                <h3 class="section-title">🛡️ System <span>Management Engine</span></h3>
            </div>
            <div class="flow-vertical-stack">
                <div class="flow-item-card">
                    <div class="flow-index">AM</div>
                    <div class="flow-body">
                        <h4>Commission Management Control</h4>
                        <p>Publish active field service listings, configure filtering criteria parameters, and track application lifecycle stages.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">AR</div>
                    <div class="flow-body">
                        <h4>Record Verification Pipelines</h4>
                        <p>Process, isolate, audit, or authenticate submitted personal verification profiles manually before releasing tickets.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">CD</div>
                    <div class="flow-body">
                        <h4>Center Dashboard Controls</h4>
                        <p>Manage localized registration logs, verify biometric timestamps, and authorize localized testing nodes.</p>
                    </div>
                </div>
                <div class="flow-item-card">
                    <div class="flow-index">RB</div>
                    <div class="flow-body">
                        <h4>Reporting & Metrics Generation</h4>
                        <p>Compile analytical operational frameworks monitoring pass percentages, attendance metrics, and statistical distributions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Guidelines Summary Section -->
<section class="container section">
    <div class="section-header-row">
        <h3 class="section-title">⚠️ Mandatory <span>System Guidelines</span></h3>
    </div>

    <div class="guidelines-wrapper">
        <div class="instruction-grid">
            <div class="instruction-item"><span>✓</span> Provide active mobile networks and communication details during profile assembly.</div>
            <div class="instruction-item"><span>✓</span> Verification through standard authentication channels is required for submission confirmation.</div>
            <div class="instruction-item"><span>✓</span> Biometric photographs must comply with size parameters and show high structural clarity.</div>
            <div class="instruction-item"><span>✓</span> Access documentation remains locked until identity data is authenticated by monitoring officers.</div>
            <div class="instruction-item"><span>✓</span> Bring valid government identification documentation along with physical hall tickets on assessment days.</div>
            <div class="instruction-item"><span>✓</span> Never disclose session profile encryption passwords or access tokens to any external entity.</div>
        </div>

        <div class="guideline-actions">
            <a href="register.php" class="btn-primary">Begin Online Registration</a>
            <a href="login.php" class="btn-outline-light" style="color: var(--primary-slate); border-color: var(--primary-slate);">Access Existing Profile</a>
        </div>
    </div>
</section>

<!-- Footer Frame -->
<footer class="footer">
    <div class="container">
        <div class="footer-top-grid">
            <div class="footer-brand">
                <h3>Army Recruitment Management System</h3>
                <p>A secure digital framework managed by the selection board authority to handle processing workflows efficiently.</p>
            </div>
            <div class="footer-contact-box">
                <p>Operations Help Desk: <span class="contact-line">1800-111-444</span></p>
                <p>Support Routing: <span class="contact-line">support@armyrecruitment.gov.in</span></p>
            </div>
        </div>
        <div class="footer-bottom-row">
            <p>&copy; <?php echo date("Y"); ?> Indian Army Recruitment Management System | Secure Infrastructure Portal</p>
            <p>Authorized Testing Configuration Network Reference</p>
        </div>
    </div>
</footer>

</body>
</html>