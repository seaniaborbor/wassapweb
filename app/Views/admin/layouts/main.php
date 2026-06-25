<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Heritage Trust - NGO Platform' ?></title>
    
    <!-- Meta Tags -->
    <meta name="description" content="<?= $meta_description ?? 'Heritage Trust - Empowering Communities Through Sustainable Development' ?>">
    <meta name="keywords" content="NGO, Organization, Development, Heritage, Trust">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Heritage Trust">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= $title ?? 'Heritage Trust' ?>">
    <meta property="og:description" content="<?= $meta_description ?? 'Empowering Communities Through Sustainable Development' ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:site_name" content="Heritage Trust">
    <?php if (!empty($og_image)): ?>
    <meta property="og:image" content="<?= base_url($og_image) ?>">
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title ?? 'Heritage Trust' ?>">
    <meta name="twitter:description" content="<?= $meta_description ?? 'Empowering Communities Through Sustainable Development' ?>">
    <?php if (!empty($twitter_image)): ?>
    <meta name="twitter:image" content="<?= base_url($twitter_image) ?>">
    <?php endif; ?>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= base_url('assets/images/favicon.ico') ?>" type="image/x-icon">
    
    <!-- Google Fonts - Heritage Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- AOS - Animate On Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    
    <!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <!-- Theme Custom CSS -->
    <link href="<?= base_url('assets/css/admin-theme.css') ?>" rel="stylesheet">
    <?php if (!empty($theme_css)): ?>
    <link href="<?= $theme_css ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?= $this->renderSection('styles') ?>
    
    <style>
        /* Heritage Trust Theme Variables */
        :root {
            --parchment: #F4EBDD;
            --ivory: #FAF7F0;
            --charcoal: #2C2A28;
            --oxford-blue: #243447;
            --burgundy: #6A2E2E;
            --forest-green: #2F5D50;
            --antique-gold: #B08D57;
            --copper: #A97142;
            --sepia: #8B6F47;
            --dusty-navy: #3A4F63;
            
            --font-heading: 'Cormorant Garamond', serif;
            --font-body: 'Inter', sans-serif;
            --font-caption: 'Source Sans Pro', sans-serif;
        }
        
        /* Global Styles */
        body {
            font-family: var(--font-body);
            background: var(--ivory);
            color: var(--charcoal);
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            color: var(--oxford-blue);
            font-weight: 600;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 280px;
            background: var(--oxford-blue);
            color: var(--ivory);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
            border-right: 3px solid var(--antique-gold);
        }
        
        .admin-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: var(--oxford-blue);
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: var(--antique-gold);
            border-radius: 4px;
        }
        
        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(176, 141, 87, 0.3);
            text-align: center;
        }
        .sidebar-brand h3 {
            font-family: var(--font-heading);
            color: var(--ivory);
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .sidebar-brand .subtitle {
            font-family: var(--font-caption);
            font-size: 0.7rem;
            color: var(--antique-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 4px;
        }
        .sidebar-brand .ornament {
            color: var(--antique-gold);
            font-size: 1.2rem;
            margin: 5px 0;
            letter-spacing: 8px;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        .sidebar-nav .nav-item {
            padding: 0 15px;
        }
        .sidebar-nav .nav-link {
            color: rgba(250, 247, 240, 0.7);
            padding: 10px 15px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            border-left: 3px solid transparent;
        }
        .sidebar-nav .nav-link:hover {
            color: var(--ivory);
            background: rgba(176, 141, 87, 0.15);
            border-left-color: var(--antique-gold);
        }
        .sidebar-nav .nav-link.active {
            color: var(--ivory);
            background: rgba(176, 141, 87, 0.2);
            border-left-color: var(--antique-gold);
        }
        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            color: var(--antique-gold);
        }
        .sidebar-nav .nav-section {
            font-family: var(--font-caption);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(250, 247, 240, 0.4);
            padding: 15px 20px 5px;
        }
        .sidebar-nav .nav-link .badge {
            background: var(--burgundy);
            color: var(--ivory);
            font-size: 0.65rem;
            padding: 2px 8px;
            border-radius: 10px;
            margin-left: auto;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(176, 141, 87, 0.2);
            font-size: 0.7rem;
            color: rgba(250, 247, 240, 0.4);
            text-align: center;
        }
        .sidebar-footer .ornament {
            color: var(--antique-gold);
            font-size: 0.8rem;
            letter-spacing: 4px;
            display: block;
            margin-bottom: 5px;
        }
        
        /* Main Content */
        .admin-content {
            margin-left: 280px;
            flex: 1;
            min-height: 100vh;
            background: var(--ivory);
        }
        
        /* Topbar */
        .admin-topbar {
            background: var(--parchment);
            padding: 15px 30px;
            border-bottom: 1px solid #d8cdbd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
            backdrop-filter: blur(8px);
            background: rgba(244, 235, 221, 0.95);
        }
        .admin-topbar .page-title h1 {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            color: var(--oxford-blue);
            margin: 0;
            font-weight: 600;
        }
        .admin-topbar .page-title small {
            font-family: var(--font-caption);
            color: var(--sepia);
            font-size: 0.8rem;
        }
        .admin-topbar .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .admin-topbar .user-menu .user-info {
            text-align: right;
        }
        .admin-topbar .user-menu .user-name {
            font-family: var(--font-heading);
            color: var(--oxford-blue);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .admin-topbar .user-menu .user-role {
            font-family: var(--font-caption);
            color: var(--sepia);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--oxford-blue);
            padding: 5px 10px;
        }
        
        .page-content {
            padding: 30px;
        }
        
        /* Cards */
        .card {
            background: var(--ivory);
            border: 1px solid #d8cdbd;
            border-radius: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .card-header {
            background: var(--parchment);
            border-bottom: 1px solid #d8cdbd;
            font-family: var(--font-heading);
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 0;
        }
        .card-header .ornament {
            color: var(--antique-gold);
            margin-right: 10px;
        }
        .card-body {
            padding: 20px;
        }
        
        /* Stats Cards */
        .stats-card {
            border-top: 4px solid var(--antique-gold);
            padding: 20px;
            background: var(--ivory);
            border: 1px solid #d8cdbd;
            border-top-width: 4px;
            transition: transform 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-3px);
        }
        .stats-card .stats-icon {
            font-size: 2rem;
            color: var(--antique-gold);
            opacity: 0.5;
        }
        .stats-card .stats-number {
            font-family: var(--font-heading);
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--oxford-blue);
            margin: 5px 0;
        }
        .stats-card .stats-label {
            font-family: var(--font-caption);
            color: var(--sepia);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .stats-card .stats-ornament {
            color: var(--antique-gold);
            font-size: 0.7rem;
            letter-spacing: 3px;
        }
        
        /* Buttons */
        .btn {
            font-family: var(--font-body);
            border-radius: 0;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: var(--oxford-blue);
            border: 1px solid var(--oxford-blue);
            color: var(--ivory);
        }
        .btn-primary:hover {
            background: var(--dusty-navy);
            border-color: var(--dusty-navy);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(36, 52, 71, 0.2);
        }
        .btn-secondary {
            background: transparent;
            border: 1px solid var(--antique-gold);
            color: var(--oxford-blue);
        }
        .btn-secondary:hover {
            background: var(--antique-gold);
            color: var(--ivory);
            transform: translateY(-2px);
        }
        .btn-success {
            background: var(--forest-green);
            border-color: var(--forest-green);
            color: var(--ivory);
        }
        .btn-success:hover {
            background: #1e4a3d;
            border-color: #1e4a3d;
            transform: translateY(-2px);
        }
        .btn-danger {
            background: var(--burgundy);
            border-color: var(--burgundy);
            color: var(--ivory);
        }
        .btn-danger:hover {
            background: #4d1f1f;
            border-color: #4d1f1f;
            transform: translateY(-2px);
        }
        .btn-warning {
            background: var(--antique-gold);
            border-color: var(--antique-gold);
            color: var(--ivory);
        }
        .btn-warning:hover {
            background: var(--copper);
            border-color: var(--copper);
            transform: translateY(-2px);
        }
        
        /* Tables */
        .table {
            font-family: var(--font-body);
        }
        .table thead th {
            font-family: var(--font-caption);
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            background: var(--parchment);
            color: var(--oxford-blue);
            border-bottom: 2px solid var(--antique-gold);
            padding: 12px 15px;
        }
        .table tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #d8cdbd;
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background: rgba(176, 141, 87, 0.05);
        }
        
        /* Dividers */
        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--antique-gold);
            font-size: 0.8rem;
            letter-spacing: 6px;
            margin: 20px 0;
            opacity: 0.4;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #d8cdbd;
            margin: 0 15px;
        }
        
        /* Badges */
        .badge {
            font-family: var(--font-caption);
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 0.5px;
            padding: 4px 10px;
            border-radius: 0;
        }
        .badge-success {
            background: var(--forest-green);
            color: var(--ivory);
        }
        .badge-danger {
            background: var(--burgundy);
            color: var(--ivory);
        }
        .badge-warning {
            background: var(--antique-gold);
            color: var(--ivory);
        }
        .badge-info {
            background: var(--oxford-blue);
            color: var(--ivory);
        }
        
        /* Alerts */
        .alert {
            border-radius: 0;
            border-left: 4px solid var(--antique-gold);
        }
        .alert-success {
            background: rgba(47, 93, 80, 0.1);
            border-color: var(--forest-green);
        }
        .alert-danger {
            background: rgba(106, 46, 46, 0.1);
            border-color: var(--burgundy);
        }
        .alert-warning {
            background: rgba(176, 141, 87, 0.1);
            border-color: var(--antique-gold);
        }
        .alert-info {
            background: rgba(36, 52, 71, 0.1);
            border-color: var(--oxford-blue);
        }
        
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-content {
                margin-left: 0;
            }
            .admin-topbar {
                padding: 12px 15px;
                flex-wrap: wrap;
                gap: 10px;
            }
            .admin-topbar .page-title h1 {
                font-size: 1.3rem;
            }
            .page-content {
                padding: 15px;
            }
            .sidebar-toggle {
                display: block;
            }
        }
        
        .toast-success {
            background-color: var(--forest-green) !important;
        }
        .toast-error {
            background-color: var(--burgundy) !important;
        }
        .toast-info {
            background-color: var(--oxford-blue) !important;
        }
        
        .form-control, .form-select {
            border-radius: 0;
            border: 1px solid #d8cdbd;
            padding: 10px 15px;
            font-family: var(--font-body);
            background: var(--ivory);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--antique-gold);
            box-shadow: 0 0 0 0.2rem rgba(176, 141, 87, 0.25);
        }
        
        .dropdown-menu {
            border-radius: 0;
            border: 1px solid #d8cdbd;
            background: var(--ivory);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .dropdown-item:hover {
            background: rgba(176, 141, 87, 0.1);
        }
        
        .pagination .page-link {
            border-radius: 0;
            color: var(--oxford-blue);
            border-color: #d8cdbd;
            background: var(--ivory);
        }
        .pagination .page-link:hover {
            background: rgba(176, 141, 87, 0.1);
            border-color: var(--antique-gold);
        }
        .pagination .page-item.active .page-link {
            background: var(--oxford-blue);
            border-color: var(--oxford-blue);
            color: var(--ivory);
        }
        
        .modal-content {
            border-radius: 0;
            border: 1px solid #d8cdbd;
            background: var(--ivory);
        }
        .modal-header {
            border-bottom: 1px solid #d8cdbd;
            background: var(--parchment);
        }
        .modal-footer {
            border-top: 1px solid #d8cdbd;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="admin-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="ornament">◆ ◇ ◆</div>
                <h3>Heritage Trust</h3>
                <div class="subtitle">NGO Platform</div>
                <div class="ornament">─ ⬩ ─</div>
            </div>
            
            <div class="sidebar-nav">
                <div class="nav-section">Navigation</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= current_url() == base_url('admin/dashboard') ? 'active' : '' ?>">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </div>
                
                <div class="nav-section">Content</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/posts') ?>" class="nav-link <?= strpos(current_url(), 'admin/posts') !== false ? 'active' : '' ?>">
                        <i class="bi bi-file-text"></i> Blog Posts
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/categories') ?>" class="nav-link <?= strpos(current_url(), 'admin/categories') !== false ? 'active' : '' ?>">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/tags') ?>" class="nav-link <?= strpos(current_url(), 'admin/tags') !== false ? 'active' : '' ?>">
                        <i class="bi bi-bookmarks"></i> Tags
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/team') ?>" class="nav-link <?= strpos(current_url(), 'admin/team') !== false ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> Team
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/gallery') ?>" class="nav-link <?= strpos(current_url(), 'admin/gallery') !== false ? 'active' : '' ?>">
                        <i class="bi bi-images"></i> Gallery
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/carousel') ?>" class="nav-link <?= strpos(current_url(), 'admin/carousel') !== false ? 'active' : '' ?>">
                        <i class="bi bi-sliders2"></i> Carousel
                    </a>
                </div>
                
                <div class="nav-section">Members & Donors</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/members') ?>" class="nav-link <?= strpos(current_url(), 'admin/members') !== false ? 'active' : '' ?>">
                        <i class="bi bi-person-badge"></i> Members
                        <span class="badge"><?= $total_members ?? 0 ?></span>
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/donations') ?>" class="nav-link <?= strpos(current_url(), 'admin/donations') !== false ? 'active' : '' ?>">
                        <i class="bi bi-coin"></i> Donations
                    </a>
                </div>
                
                <div class="nav-section">Communications</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/newsletters') ?>" class="nav-link <?= strpos(current_url(), 'admin/newsletters') !== false ? 'active' : '' ?>">
                        <i class="bi bi-envelope-paper"></i> Newsletter
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/contacts') ?>" class="nav-link <?= strpos(current_url(), 'admin/contacts') !== false ? 'active' : '' ?>">
                        <i class="bi bi-envelope"></i> Contacts
                        <span class="badge"><?= $unread_messages ?? 0 ?></span>
                    </a>
                </div>
                
                <div class="nav-section">Management</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/documents') ?>" class="nav-link <?= strpos(current_url(), 'admin/documents') !== false ? 'active' : '' ?>">
                        <i class="bi bi-files"></i> Documents
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/faqs') ?>" class="nav-link <?= strpos(current_url(), 'admin/faqs') !== false ? 'active' : '' ?>">
                        <i class="bi bi-question-circle"></i> FAQs
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/events') ?>" class="nav-link <?= strpos(current_url(), 'admin/events') !== false ? 'active' : '' ?>">
                        <i class="bi bi-calendar-event"></i> Events
                    </a>
                </div>
                
                <div class="nav-section">System</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/settings') ?>" class="nav-link <?= strpos(current_url(), 'admin/settings') !== false ? 'active' : '' ?>">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/users') ?>" class="nav-link <?= strpos(current_url(), 'admin/users') !== false ? 'active' : '' ?>">
                        <i class="bi bi-person-gear"></i> Users
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/roles') ?>" class="nav-link <?= strpos(current_url(), 'admin/roles') !== false ? 'active' : '' ?>">
                        <i class="bi bi-shield-lock"></i> Roles
                    </a>
                </div>
                
                <div class="nav-section">Advanced</div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/seo') ?>" class="nav-link <?= strpos(current_url(), 'admin/seo') !== false ? 'active' : '' ?>">
                        <i class="bi bi-search"></i> SEO
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/audit') ?>" class="nav-link <?= strpos(current_url(), 'admin/audit') !== false ? 'active' : '' ?>">
                        <i class="bi bi-clock-history"></i> Audit Logs
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/analytics') ?>" class="nav-link <?= strpos(current_url(), 'admin/analytics') !== false ? 'active' : '' ?>">
                        <i class="bi bi-bar-chart"></i> Analytics
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/theme') ?>" class="nav-link <?= strpos(current_url(), 'admin/theme') !== false ? 'active' : '' ?>">
                        <i class="bi bi-palette"></i> Theme
                    </a>
                </div>
                
                <div class="nav-item">
                    <a href="<?= base_url('admin/backup') ?>" class="nav-link <?= strpos(current_url(), 'admin/backup') !== false ? 'active' : '' ?>">
                        <i class="bi bi-archive"></i> Backup
                    </a>
                </div>
            </div>
            
            <div class="sidebar-footer">
                <span class="ornament">◆ ◇ ◆</span>
                Heritage Trust v1.0<br>
                &copy; <?= date('Y') ?> All rights reserved.
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="admin-content">
            <!-- Topbar -->
            <div class="admin-topbar">
                <div>
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="page-title">
                        <h1><?= $title ?? 'Dashboard' ?></h1>
                        <?php if (!empty($meta_description)): ?>
                            <small><?= $meta_description ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-name"><?= session()->get('userName') ?? 'Guest' ?></div>
                        <div class="user-role"><?= implode(' • ', session()->get('userRoles') ?? ['Guest']) ?></div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="text-decoration-none" data-bs-toggle="dropdown">
                            <?php if (session()->get('userProfileImage')): ?>
                                <img src="<?= base_url(session()->get('userProfileImage')) ?>" 
                                     alt="Profile" 
                                     class="rounded-circle"
                                     style="width: 40px; height: 40px; object-fit: cover; border: 2px solid var(--antique-gold);">
                            <?php else: ?>
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; border: 2px solid var(--antique-gold);">
                                    <i class="bi bi-person text-secondary"></i>
                                </div>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><?= session()->get('userName') ?? 'Guest' ?></h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="bi bi-person me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('admin/settings') ?>"><i class="bi bi-gear me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="page-content">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= session()->getFlashdata('warning') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($errors) && is_array($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <!-- CONTENT SECTION - ALL ADMIN VIEWS GO HERE -->
                <?= $this->renderSection('content') ?>
                
            </div><!-- /.page-content -->
        </main>
    </div><!-- /.admin-wrapper -->
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Toastr configuration
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 5000,
        };
        
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Close sidebar on outside click
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
    
    <?php if (!empty($theme_js)): ?>
    <script src="<?= $theme_js ?>"></script>
    <?php endif; ?>
</body>
</html>