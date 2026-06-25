<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? ($settings['site_title'] ?? 'WASSAP, Inc. — Empowering Liberia\'s Youth') ?></title>
    
    <!-- Meta Tags -->
    <meta name="description" content="<?= $meta_description ?? ($settings['site_description'] ?? 'WASSAP, Inc. empowers Liberia\'s youth through education and sustainable development.') ?>">
    <meta name="keywords" content="NGO, Humanitarian, Development, Organization, Charity, Donation">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Work and Study Student Assistance Program (WASSAP, Inc.)">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?= $title ?? ($settings['site_title'] ?? 'WASSAP, Inc.') ?>">
    <meta property="og:description" content="<?= $meta_description ?? ($settings['site_description'] ?? 'WASSAP, Inc. empowers Liberia\'s youth through education and sustainable development.') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:site_name" content="<?= esc($settings['site_name'] ?? 'WASSAP, Inc.') ?>">
    <?php if (!empty($og_image)): ?>
    <meta property="og:image" content="<?= base_url($og_image) ?>">
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title ?? ($settings['site_title'] ?? 'WASSAP, Inc.') ?>">
    <meta name="twitter:description" content="<?= $meta_description ?? ($settings['site_description'] ?? 'WASSAP, Inc. empowers Liberia\'s youth through education and sustainable development.') ?>">
    <?php if (!empty($twitter_image)): ?>
    <meta name="twitter:image" content="<?= base_url($twitter_image) ?>">
    <?php endif; ?>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= !empty($settings['site_favicon']) ? base_url($settings['site_favicon']) : base_url('assets/images/favicon.ico') ?>" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- AOS - Animate On Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <!-- Public Theme CSS -->
    <link href="<?= base_url('assets/css/public-theme.css') ?>" rel="stylesheet">
    
    <!-- Theme Custom CSS -->
    <?php if (!empty($theme_css)): ?>
    <link href="<?= $theme_css ?>" rel="stylesheet">
    <?php endif; ?>
    
    <?= $this->renderSection('styles') ?>
    
    <style>
        /* Humanitarian Archive Theme Variables */
        :root {
            --paper: #F7F3EA;
            --cream: #FAF8F2;
            --ink: #1F1F1F;
            --navy: #223A5E;
            --forest: #335C4B;
            --earth: #8B6A4D;
            --gold: #C2A878;
            --terracotta: #B45E3C;
            --olive: #66734D;
            
            --font-heading: 'Cormorant Garamond', serif;
            --font-body: 'Inter', sans-serif;
            --font-stats: 'Libre Baskerville', serif;
            --font-caption: 'Source Sans Pro', sans-serif;
        }
        
        /* Global Styles */
        body {
            font-family: var(--font-body);
            background: var(--paper);
            color: var(--ink);
            line-height: 1.8;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            color: var(--navy);
            font-weight: 600;
        }
        
        .section-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 0.8rem;
            letter-spacing: 8px;
            margin: 30px 0;
            opacity: 0.5;
        }
        
        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #d8cdbd;
            margin: 0 20px;
        }
        
        .section-title {
            font-family: var(--font-heading);
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--navy);
            text-align: center;
            margin-bottom: 10px;
        }
        
        .section-subtitle {
            font-family: var(--font-caption);
            color: var(--earth);
            text-align: center;
            font-size: 1.1rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        /* Navigation */
        .public-nav {
            background: rgba(250, 248, 242, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--gold);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .public-nav .navbar-brand {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--navy);
        }
        
        .public-nav .navbar-brand .ornament {
            color: var(--gold);
            font-size: 0.8rem;
            letter-spacing: 4px;
            display: block;
            font-weight: 300;
        }
        
        .public-nav .nav-link {
            font-family: var(--font-caption);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--ink);
            padding: 8px 16px !important;
            transition: all 0.3s ease;
        }
        
        .public-nav .nav-link:hover {
            color: var(--navy);
            background: rgba(34, 58, 94, 0.05);
        }
        
        .public-nav .nav-link.active {
            color: var(--navy);
            border-bottom: 2px solid var(--gold);
        }
        
        .public-nav .nav-link .badge-donate {
            background: var(--terracotta);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
        }
        
        /* Footer */
        .public-footer {
            background: var(--navy);
            color: var(--cream);
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .public-footer h5 {
            font-family: var(--font-heading);
            color: var(--gold);
            font-weight: 600;
        }
        
        .public-footer a {
            color: rgba(250, 248, 242, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .public-footer a:hover {
            color: var(--gold);
        }
        
        .public-footer .footer-divider {
            border-color: rgba(194, 168, 120, 0.2);
            margin: 20px 0;
        }
        
        .public-footer .footer-ornament {
            color: var(--gold);
            font-size: 0.8rem;
            letter-spacing: 6px;
        }
        
        /* Buttons */
        .btn-heritage {
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
            padding: 12px 30px;
            font-family: var(--font-caption);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            border-radius: 0;
        }
        
        .btn-heritage:hover {
            background: var(--forest);
            border-color: var(--forest);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-heritage-outline {
            background: transparent;
            color: var(--navy);
            border: 1px solid var(--navy);
            padding: 12px 30px;
            font-family: var(--font-caption);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            border-radius: 0;
        }
        
        .btn-heritage-outline:hover {
            background: var(--navy);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-heritage-gold {
            background: var(--gold);
            color: var(--navy);
            border: 1px solid var(--gold);
            padding: 12px 30px;
            font-family: var(--font-caption);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            border-radius: 0;
        }
        
        .btn-heritage-gold:hover {
            background: var(--earth);
            border-color: var(--earth);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Cards - Archive Style */
        .archive-card {
            background: var(--cream);
            border: 1px solid #ded7c9;
            border-radius: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
            transition: all 0.3s ease;
            padding: 25px;
            height: 100%;
        }
        
        .archive-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        
        .archive-card .card-ornament {
            color: var(--gold);
            font-size: 0.6rem;
            letter-spacing: 4px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            .public-nav .navbar-brand {
                font-size: 1.3rem;
            }
        }
        /* ============================================
   TEAM CAROUSEL - EQUAL HEIGHT CARDS
============================================ */

.team-carousel-section {
    padding: 80px 0;
    background: var(--paper);
}

.team-owl-carousel {
    margin: 0 -10px;
}

.team-owl-carousel .owl-stage-outer {
    padding: 10px 0 30px;
}

.team-owl-carousel .owl-stage {
    display: flex;
    align-items: stretch;
}

.team-owl-carousel .owl-item {
    display: flex;
    height: auto !important;
}

/* Team Member Card - Equal Height */
.team-member-card {
    background: white;
    border: 1px solid #ded7c9;
    padding: 25px 20px 20px;
    text-align: center;
    transition: all 0.3s ease;
    margin: 5px 10px;
    height: 100%;
    width: 100%;
    border-radius: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
}

.team-member-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
}

/* Profile Image - Perfectly Round */
.team-member-card .team-photo {
    width: 130px;
    height: 130px;
    border-radius: 50% !important;
    object-fit: cover;
    margin: 0 auto 15px;
    border: 3px solid var(--gold);
    transition: all 0.3s ease;
    flex-shrink: 0;
    display: block;
}

.team-member-card:hover .team-photo {
    border-color: var(--navy);
    transform: scale(1.02);
}

.team-member-card .team-photo-placeholder {
    width: 130px;
    height: 130px;
    border-radius: 50% !important;
    background: var(--parchment);
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    color: var(--gold);
    border: 3px solid var(--gold);
    opacity: 0.4;
    flex-shrink: 0;
}

/* Team Member Info - Flex for equal height */
.team-member-card .team-member-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    width: 100%;
}

.team-member-card h5 {
    font-family: var(--font-heading);
    color: var(--navy);
    font-weight: 600;
    margin-bottom: 5px;
    font-size: 1.1rem;
}

.team-member-card .team-position {
    font-family: var(--font-caption);
    color: var(--gold);
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    margin-bottom: 8px;
}

/* Bio with fixed height for consistency */
.team-member-card .team-bio {
    color: var(--earth);
    font-size: 0.85rem;
    line-height: 1.6;
    margin-top: 5px;
    margin-bottom: 10px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 60px;
}

/* Social Links */
.team-member-card .team-social-links {
    margin-top: auto;
    padding-top: 8px;
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
}

.team-member-card .team-social-links a {
    color: var(--earth);
    font-size: 0.95rem;
    transition: all 0.3s ease;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ded7c9;
    border-radius: 50% !important;
    text-decoration: none;
}

.team-member-card .team-social-links a:hover {
    color: var(--gold);
    border-color: var(--gold);
    transform: translateY(-2px);
}

/* Read More Button */
.team-member-card .team-readmore {
    font-family: var(--font-caption);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--navy);
    text-decoration: none;
    border-bottom: 2px solid var(--gold);
    padding-bottom: 2px;
    display: inline-block;
    margin-top: 12px;
    transition: all 0.3s ease;
}

.team-member-card .team-readmore:hover {
    color: var(--gold);
    border-bottom-color: var(--navy);
}

/* Owl Carousel Navigation */
.team-owl-carousel .owl-nav {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 25px;
}

.team-owl-carousel .owl-nav button {
    width: 45px;
    height: 45px;
    display: flex !important;
    align-items: center;
    justify-content: center;
    background: var(--navy) !important;
    color: white !important;
    border-radius: 50% !important;
    font-size: 1.5rem !important;
    transition: all 0.3s ease !important;
    border: 2px solid var(--navy) !important;
}

.team-owl-carousel .owl-nav button:hover {
    background: var(--gold) !important;
    border-color: var(--gold) !important;
    color: var(--navy) !important;
    transform: scale(1.1);
}

.team-owl-carousel .owl-nav button i {
    font-size: 1.2rem;
    line-height: 1;
}

/* Owl Carousel Dots */
.team-owl-carousel .owl-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 15px;
}

.team-owl-carousel .owl-dots .owl-dot {
    width: 12px;
    height: 12px;
    border-radius: 50% !important;
    background: #d8cdbd;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.team-owl-carousel .owl-dots .owl-dot.active {
    background: var(--gold);
    border-color: var(--gold);
    transform: scale(1.2);
}

.team-owl-carousel .owl-dots .owl-dot:hover {
    background: var(--gold);
    opacity: 0.7;
}

/* Responsive */
@media (max-width: 992px) {
    .team-owl-carousel .owl-nav button {
        width: 38px;
        height: 38px;
        font-size: 1.2rem !important;
    }
}

@media (max-width: 768px) {
    .team-member-card .team-photo {
        width: 100px;
        height: 100px;
    }
    .team-member-card .team-photo-placeholder {
        width: 100px;
        height: 100px;
        font-size: 2.5rem;
    }
    .team-member-card h5 {
        font-size: 1rem;
    }
    .team-member-card .team-bio {
        min-height: 45px;
        font-size: 0.8rem;
    }
    .team-owl-carousel .owl-nav button {
        width: 32px;
        height: 32px;
        font-size: 1rem !important;
    }
}

@media (max-width: 480px) {
    .team-member-card {
        padding: 15px;
    }
    .team-member-card .team-photo {
        width: 80px;
        height: 80px;
    }
    .team-member-card .team-photo-placeholder {
        width: 80px;
        height: 80px;
        font-size: 2rem;
    }
    .team-member-card .team-bio {
        min-height: 35px;
        font-size: 0.75rem;
    }
}
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="public-nav navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <?php if (!empty($settings['site_logo'])): ?>
                    <img src="<?= base_url($settings['site_logo']) ?>" alt="<?= esc($settings['site_name'] ?? 'Site') ?>" style="height:40px; object-fit:contain;"> 
                <?php else: ?>
                    <?= esc($settings['site_name'] ?? 'Heritage Trust') ?>
                <?php endif; ?>
                <span class="ornament">◆ ◇ ◆</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= current_url() == base_url() ? 'active' : '' ?>" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'about') !== false ? 'active' : '' ?>" href="<?= base_url('about') ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'team') !== false ? 'active' : '' ?>" href="<?= base_url('team') ?>">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'gallery') !== false ? 'active' : '' ?>" href="<?= base_url('gallery') ?>">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'news') !== false ? 'active' : '' ?>" href="<?= base_url('news') ?>">News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'events') !== false ? 'active' : '' ?>" href="<?= base_url('events') ?>">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'contact') !== false ? 'active' : '' ?>" href="<?= base_url('contact') ?>">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('donate') ?>">
                            <span class="badge-donate">Donate</span>
                        </a>
                    </li>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('logout') ?>">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('login') ?>">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="public-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><?= esc($settings['site_name'] ?? 'Heritage Trust') ?></h5>
                    <p style="font-size: 0.9rem; opacity: 0.8;">
                        <?= esc($settings['site_description'] ?? 'Empowering communities through sustainable development and humanitarian action.') ?>
                    </p>
                    <div class="footer-ornament">◆ ◇ ◆</div>
                    <div class="mt-3">
                        <?php if (!empty($settings['site_facebook'])): ?><a href="<?= esc($settings['site_facebook']) ?>" class="me-3"><i class="bi bi-facebook"></i></a><?php endif; ?>
                        <?php if (!empty($settings['site_twitter'])): ?><a href="<?= esc($settings['site_twitter']) ?>" class="me-3"><i class="bi bi-twitter"></i></a><?php endif; ?>
                        <?php if (!empty($settings['site_instagram'])): ?><a href="<?= esc($settings['site_instagram']) ?>" class="me-3"><i class="bi bi-instagram"></i></a><?php endif; ?>
                        <?php if (!empty($settings['site_linkedin'])): ?><a href="<?= esc($settings['site_linkedin']) ?>" class="me-3"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                        <?php if (!empty($settings['site_youtube'])): ?><a href="<?= esc($settings['site_youtube']) ?>"><i class="bi bi-youtube"></i></a><?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('about') ?>">About Us</a></li>
                        <li><a href="<?= base_url('team') ?>">Our Team</a></li>
                        <li><a href="<?= base_url('news') ?>">News</a></li>
                        <li><a href="<?= base_url('events') ?>">Events</a></li>
                        <li><a href="<?= base_url('contact') ?>">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('documents') ?>">Documents</a></li>
                        <li><a href="<?= base_url('faq') ?>">FAQs</a></li>
                        <li><a href="<?= base_url('gallery') ?>">Gallery</a></li>
                        <li><a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a></li>
                        <li><a href="<?= base_url('terms-conditions') ?>">Terms</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h5>Get Involved</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('membership') ?>">Join Us</a></li>
                        <li><a href="<?= base_url('donate') ?>">Donate</a></li>
                        <li><a href="<?= base_url('contact') ?>">Volunteer</a></li>
                        <li><a href="<?= base_url('documents') ?>">Reports</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Contact</h5>
                    <address style="font-style: normal; font-size: 0.9rem; opacity: 0.8;">
                        <?php if (!empty($settings['site_address'])): ?>
                            <i class="bi bi-geo-alt me-2"></i><?= nl2br(esc($settings['site_address'])) ?><br>
                        <?php endif; ?>
                        <?php if (!empty($settings['site_email'])): ?>
                            <i class="bi bi-envelope me-2"></i><a href="mailto:<?= esc($settings['site_email']) ?>" class="text-decoration-none text-reset"><?= esc($settings['site_email']) ?></a><br>
                        <?php endif; ?>
                        <?php if (!empty($settings['site_phone'])): ?>
                            <i class="bi bi-phone me-2"></i><a href="tel:<?= esc($settings['site_phone']) ?>" class="text-decoration-none text-reset"><?= esc($settings['site_phone']) ?></a>
                        <?php endif; ?>
                    </address>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <span style="font-size: 0.8rem; opacity: 0.6;">
                        &copy; <?= date('Y') ?> Heritage Trust. All rights reserved.
                    </span>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <span style="font-size: 0.8rem; opacity: 0.6;">
                        Built with <i class="bi bi-heart-fill" style="color: var(--terracotta);"></i> for the world
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (required for Owl Carousel) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
    
    <?php if (!empty($theme_js)): ?>
    <script src="<?= $theme_js ?>"></script>
    <?php endif; ?>
</body>
</html>