<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 85vh;
        background: var(--navy);
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .hero-section .hero-carousel {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    .hero-section .hero-carousel .carousel-item {
        height: 85vh;
        background-size: cover;
        background-position: center;
        position: relative;
    }
    .hero-section .hero-carousel .carousel-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(34, 58, 94, 0.55);
    }
    .hero-section .hero-carousel .carousel-item .slide-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: var(--cream);
        width: 80%;
        max-width: 900px;
        z-index: 2;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    .hero-section .hero-carousel .carousel-item .slide-content .slide-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .hero-section .hero-carousel .carousel-item .slide-content h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 700;
        color: var(--cream);
        margin-bottom: 15px;
    }
    .hero-section .hero-carousel .carousel-item .slide-content .slide-subtitle {
        font-size: 1.3rem;
        opacity: 0.9;
        font-weight: 300;
        margin-bottom: 10px;
    }
    .hero-section .hero-carousel .carousel-item .slide-content .slide-description {
        font-size: 1.1rem;
        opacity: 0.85;
        max-width: 700px;
        margin: 0 auto 25px;
        line-height: 1.8;
    }
    .hero-section .hero-carousel .carousel-item .slide-content .slide-btn {
        display: inline-block;
        padding: 14px 35px;
        background: var(--gold);
        color: var(--navy);
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        border-radius: 0;
    }
    .hero-section .hero-carousel .carousel-item .slide-content .slide-btn:hover {
        background: var(--earth);
        color: white;
        transform: translateY(-3px);
    }
    .hero-section .hero-carousel .carousel-control-prev,
    .hero-section .hero-carousel .carousel-control-next {
        width: 5%;
        z-index: 3;
    }
    .hero-section .hero-carousel .carousel-indicators {
        z-index: 3;
        bottom: 30px;
    }
    .hero-section .hero-carousel .carousel-indicators button {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid var(--gold);
        margin: 0 6px;
        background: transparent;
    }
    .hero-section .hero-carousel .carousel-indicators .active {
        background: var(--gold);
    }

    /* Impact Statistics */
    .impact-stats {
        padding: 60px 0;
        background: var(--cream);
        border-top: 1px solid #ded7c9;
        border-bottom: 1px solid #ded7c9;
    }
    .impact-stats .stat-item {
        text-align: center;
        padding: 15px;
    }
    .impact-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 2.8rem;
        font-weight: 700;
        color: var(--navy);
        display: block;
    }
    .impact-stats .stat-label {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
    }
    .impact-stats .stat-icon {
        font-size: 2rem;
        color: var(--gold);
        opacity: 0.3;
        margin-bottom: 10px;
    }

    /* Section Common */
    .section-padding {
        padding: 80px 0;
    }
    .section-padding-light {
        padding: 80px 0;
        background: var(--cream);
    }
    .section-padding-dark {
        padding: 80px 0;
        background: var(--navy);
        color: var(--cream);
    }
    .section-padding-dark h2,
    .section-padding-dark h3 {
        color: var(--cream);
    }

    .section-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin: 0 0 20px 0;
        opacity: 0.5;
    }
    .section-divider::before,
    .section-divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #d8cdbd;
        margin: 0 20px;
    }
    .section-divider-light::before,
    .section-divider-light::after {
        border-color: rgba(255,255,255,0.2);
    }

    .section-title {
        font-family: var(--font-heading);
        font-size: 2.8rem;
        font-weight: 700;
        color: var(--navy);
        text-align: center;
        margin-bottom: 10px;
    }
    .section-title-light {
        color: var(--cream);
    }
    .section-subtitle {
        font-family: var(--font-caption);
        color: var(--earth);
        text-align: center;
        font-size: 1.1rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 40px;
    }
    .section-subtitle-light {
        color: rgba(255,255,255,0.7);
    }

    /* News Cards */
    .news-card {
        background: white;
        border: 1px solid #ded7c9;
        border-radius: 0;
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .news-card .news-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #e9e5dc;
    }
    .news-card .news-body {
        padding: 20px;
    }
    .news-card .news-category {
        font-family: var(--font-caption);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--gold);
        font-weight: 600;
    }
    .news-card .news-title {
        font-family: var(--font-heading);
        font-size: 1.2rem;
        font-weight: 600;
        margin: 8px 0;
        color: var(--navy);
    }
    .news-card .news-title a {
        color: var(--navy);
        text-decoration: none;
    }
    .news-card .news-title a:hover {
        color: var(--gold);
    }
    .news-card .news-excerpt {
        font-size: 0.9rem;
        color: var(--earth);
        line-height: 1.6;
    }
    .news-card .news-meta {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        color: #999;
        margin-top: 10px;
    }
    .news-card .news-readmore {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--navy);
        text-decoration: none;
        border-bottom: 2px solid var(--gold);
        padding-bottom: 2px;
    }
    .news-card .news-readmore:hover {
        color: var(--gold);
    }

    /* Event Cards */
    .event-card {
        background: white;
        border: 1px solid #ded7c9;
        border-radius: 0;
        padding: 20px;
        transition: all 0.3s ease;
        height: 100%;
    }
    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .event-card .event-date {
        font-family: var(--font-stats);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gold);
    }
    .event-card .event-month {
        font-family: var(--font-caption);
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        color: var(--earth);
    }
    .event-card .event-title {
        font-family: var(--font-heading);
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--navy);
        margin: 10px 0 5px;
    }
    .event-card .event-location {
        font-size: 0.85rem;
        color: var(--earth);
    }

    /* Gallery Highlights */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    .gallery-grid .gallery-item {
        position: relative;
        overflow: hidden;
        aspect-ratio: 1;
        cursor: pointer;
    }
    .gallery-grid .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .gallery-grid .gallery-item:hover img {
        transform: scale(1.05);
    }
    .gallery-grid .gallery-item .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(transparent, rgba(34, 58, 94, 0.8));
        color: white;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    .gallery-grid .gallery-item:hover .gallery-overlay {
        transform: translateY(0);
    }

    /* Testimonials */
    .testimonial-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 30px;
        border-radius: 0;
        height: 100%;
        position: relative;
    }
    .testimonial-card .quote-icon {
        font-size: 3rem;
        color: var(--gold);
        opacity: 0.2;
        font-family: var(--font-heading);
        line-height: 1;
    }
    .testimonial-card .testimonial-text {
        font-style: italic;
        font-size: 1.05rem;
        line-height: 1.8;
        margin: 10px 0;
        color: var(--ink);
    }
    .testimonial-card .testimonial-author {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.9rem;
        font-weight: 600;
    }
    .testimonial-card .testimonial-position {
        font-family: var(--font-caption);
        color: #999;
        font-size: 0.8rem;
    }

    /* Partners */
    .partners-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 40px;
    }
    .partners-grid .partner-item {
        opacity: 0.5;
        transition: opacity 0.3s ease;
        font-size: 1.2rem;
        font-weight: 300;
        color: var(--earth);
        letter-spacing: 1px;
    }
    .partners-grid .partner-item:hover {
        opacity: 1;
    }

    /* Newsletter */
    .newsletter-form .form-control {
        border-radius: 0;
        border: 1px solid #ded7c9;
        padding: 12px 20px;
        font-family: var(--font-body);
    }
    .newsletter-form .form-control:focus {
        border-color: var(--gold);
        box-shadow: none;
    }
    .newsletter-form .btn-subscribe {
        background: var(--navy);
        color: white;
        border: none;
        padding: 12px 30px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        border-radius: 0;
        transition: all 0.3s ease;
    }
    .newsletter-form .btn-subscribe:hover {
        background: var(--gold);
        color: var(--navy);
    }

    /* ============================================
       TEAM CAROUSEL - OWL CAROUSEL
    ============================================ */
    .team-carousel-section {
        padding: 80px 0;
        background: var(--paper);
    }

    .team-owl-carousel .owl-stage-outer {
        padding: 10px 0 30px;
    }

    .team-owl-carousel .owl-nav {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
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

    .team-owl-carousel .owl-dots {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 15px;
    }

    .team-owl-carousel .owl-dots .owl-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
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

    /* Team Member Card */
    .team-member-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px 20px;
        text-align: center;
        transition: all 0.3s ease;
        margin: 5px;
        height: 100%;
        border-radius: 0;
    }

    .team-member-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    }

    .team-member-card .team-photo {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 15px;
        border: 3px solid var(--gold);
        transition: all 0.3s ease;
    }

    .team-member-card:hover .team-photo {
        border-color: var(--navy);
        transform: scale(1.02);
    }

    .team-member-card .team-photo-placeholder {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: var(--parchment);
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        color: var(--gold);
        border: 3px solid var(--gold);
        opacity: 0.4;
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
    }

    .team-member-card .team-bio {
        color: var(--earth);
        font-size: 0.85rem;
        line-height: 1.6;
        margin-top: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .team-member-card .team-social-links {
        margin-top: 12px;
        display: flex;
        justify-content: center;
        gap: 8px;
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
        border-radius: 50%;
        text-decoration: none;
    }

    .team-member-card .team-social-links a:hover {
        color: var(--gold);
        border-color: var(--gold);
        transform: translateY(-2px);
    }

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

    /* Responsive - Owl Carousel */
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
        .team-owl-carousel .owl-nav button {
            width: 32px;
            height: 32px;
            font-size: 1rem !important;
        }
        .section-title {
            font-size: 2rem;
        }
        .impact-stats .stat-number {
            font-size: 2rem;
        }
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .hero-section .hero-carousel .carousel-item .slide-content h1 {
            font-size: 2.2rem;
        }
        .hero-section .hero-carousel .carousel-item .slide-content .slide-description {
            font-size: 0.95rem;
        }
        .hero-section .hero-carousel .carousel-item .slide-content .slide-subtitle {
            font-size: 1rem;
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
    }

    /* ============================================
   TEAM CAROUSEL - NAVIGATION DOTS
============================================ */

.team-owl-carousel .owl-dots {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 25px;
    padding: 5px 0;
}

.team-owl-carousel .owl-dots .owl-dot {
    width: 14px;
    height: 14px;
    border-radius: 50% !important;
    background: #d8cdbd;
    transition: all 0.4s ease;
    border: 2px solid transparent;
    position: relative;
    cursor: pointer;
}

.team-owl-carousel .owl-dots .owl-dot:hover {
    background: var(--gold);
    opacity: 0.7;
    transform: scale(1.1);
}

.team-owl-carousel .owl-dots .owl-dot.active {
    background: var(--gold);
    border-color: var(--gold);
    transform: scale(1.25);
    box-shadow: 0 0 15px rgba(194, 168, 120, 0.4);
}

/* Alternative: With inner dot animation */
.team-owl-carousel .owl-dots .owl-dot::after {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border-radius: 50%;
    border: 2px solid transparent;
    transition: all 0.4s ease;
}

.team-owl-carousel .owl-dots .owl-dot.active::after {
    border-color: var(--gold);
    animation: dotPulse 1.5s ease-in-out infinite;
}

@keyframes dotPulse {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.3); opacity: 1; }
}

/* Partners Section */
.partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 30px;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
}

.partner-item {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: white;
    border: 1px solid #ded7c9;
    transition: all 0.3s ease;
    min-height: 80px;
    text-align: center;
}

.partner-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    border-color: var(--gold);
}

.partner-item .partner-name {
    font-family: var(--font-caption);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--earth);
    font-weight: 600;
    transition: color 0.3s ease;
}

.partner-item:hover .partner-name {
    color: var(--navy);
}

.partner-item .partner-logo {
    max-width: 120px;
    max-height: 60px;
    object-fit: contain;
    opacity: 0.6;
    transition: all 0.3s ease;
    filter: grayscale(100%);
}

.partner-item:hover .partner-logo {
    opacity: 1;
    filter: grayscale(0%);
}

@media (max-width: 768px) {
    .partners-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    .partner-item {
        padding: 15px;
        min-height: 60px;
    }
    .partner-item .partner-logo {
        max-width: 80px;
        max-height: 40px;
    }
}

@media (max-width: 480px) {
    .partners-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Section with Carousel -->
<section class="hero-section">
    <?php if (!empty($slides)): ?>
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php $slideIndex = 0; ?>
            <?php foreach ($slides as $slide): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $slideIndex ?>" 
                    class="<?= $slideIndex === 0 ? 'active' : '' ?>" 
                    aria-current="<?= $slideIndex === 0 ? 'true' : 'false' ?>"
                    aria-label="Slide <?= $slideIndex + 1 ?>"></button>
            <?php $slideIndex++; ?>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php $slideIndex = 0; ?>
            <?php foreach ($slides as $slide): ?>
            <div class="carousel-item <?= $slideIndex === 0 ? 'active' : '' ?>" 
                 style="background-image: url('<?= base_url($slide['image']) ?>');">
                <div class="slide-content">
                    <div class="slide-ornament">◆ ◇ ◆</div>
                    <h1><?= esc($slide['title']) ?></h1>
                    <?php if ($slide['subtitle']): ?>
                    <p class="slide-subtitle"><?= esc($slide['subtitle']) ?></p>
                    <?php endif; ?>
                    <?php if ($slide['description']): ?>
                    <p class="slide-description"><?= esc($slide['description']) ?></p>
                    <?php endif; ?>
                    <?php if ($slide['button_text'] && $slide['button_link']): ?>
                    <a href="<?= base_url($slide['button_link']) ?>" class="slide-btn">
                        <?= esc($slide['button_text']) ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php $slideIndex++; ?>
            <?php endforeach; ?>
        </div>
        <?php if (count($slides) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-7">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Empowering Liberia's Youth<br>Through Education & Sustainable Development</h1>
                <p class="hero-subtitle">
                    Work and Study Student Assistance Program (WASSAP, Inc.) supports young people across Liberia with education, vocational training, and sustainable livelihood programs.
                </p>
                <div class="btn-group-hero">
                    <a href="<?= base_url('donate') ?>" class="btn-hero-primary">Donate Now</a>
                    <a href="<?= base_url('membership') ?>" class="btn-hero-secondary">Join Membership</a>
                    <a href="<?= base_url('about') ?>" class="btn-hero-secondary">Explore Projects</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- Impact Statistics -->
<section class="impact-stats">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <span class="stat-number" data-count="<?= $stats['total_members'] ?? 0 ?>">0</span>
                    <span class="stat-label">Registered Members</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <span class="stat-number" data-count="<?= $stats['total_donations'] ?? 0 ?>">0</span>
                    <span class="stat-label">Projects Completed</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon"><i class="bi bi-heart"></i></div>
                    <span class="stat-number" data-count="<?= $stats['total_amount'] ?? 0 ?>">0</span>
                    <span class="stat-label">Beneficiaries Reached</span>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-icon"><i class="bi bi-globe"></i></div>
                    <span class="stat-number" data-count="<?= $stats['total_events'] ?? 0 ?>">0</span>
                    <span class="stat-label">Countries Served</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="section-padding">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">About WASSAP, Inc.</h2>
        <p class="section-subtitle">Empowering Liberia's youth through education and sustainable development</p>
        
        <div class="row mt-4">
            <div class="col-lg-8 mx-auto text-center">
                <p style="font-size: 1.1rem; color: var(--earth); line-height: 1.8;">
                    <strong>WASSAP, Inc.</strong> is a non-governmental, non-profit organization dedicated to 
                    empowering young people across Liberia through education, vocational training, and 
                    sustainable development. Founded in response to the devastating impact of the civil 
                    crisis on Liberian youth, we work to ensure that no young person is left behind.
                </p>
                <p style="font-size: 1rem; color: var(--earth); line-height: 1.8; margin-top: 15px;">
                    Guided by the motto <strong><em>"What is in your hand?"</em></strong> (Exodus 4:2), 
                    WASSAP provides educational support, promotes productive activities, and rehabilitates 
                    drugs affected young people into productive citizens across all 15 counties of Liberia.
                </p>
                <div class="mt-4">
                    <a href="<?= base_url('about') ?>" class="btn-heritage">Read More →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Team Members - Owl Carousel -->
<section class="team-carousel-section section-padding" style="background: var(--paper);">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Meet Our Leadership</h2>
        <p class="section-subtitle">The dedicated team behind our mission</p>
        
        <?php if (!empty($teamMembers)): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="team-owl-carousel owl-carousel owl-theme">
                        <?php foreach ($teamMembers as $member): ?>
                            <div class="team-member-card">
                                <?php if ($member['photo']): ?>
                                    <img src="<?= base_url($member['photo']) ?>" 
                                         alt="<?= esc($member['name']) ?>" 
                                         class="team-photo"
                                         style="width: 130px; height: 130px; object-fit: cover; border-radius: 50%; aspect-ratio: 1/1;">
                                <?php else: ?>
                                    <div class="team-photo-placeholder" style="width: 130px; height: 130px; border-radius: 50%; aspect-ratio: 1/1;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="team-member-info">
                                    <h5><?= esc($member['name']) ?></h5>
                                    <div class="team-position"><?= esc($member['position']) ?></div>
                                    <p class="team-bio"><?= esc(substr($member['bio'] ?? '', 0, 80)) ?>...</p>
                                    <div class="team-social-links">
                                        <?php if ($member['facebook']): ?>
                                            <a href="<?= esc($member['facebook']) ?>" target="_blank"><i class="bi bi-facebook"></i></a>
                                        <?php endif; ?>
                                        <?php if ($member['twitter']): ?>
                                            <a href="<?= esc($member['twitter']) ?>" target="_blank"><i class="bi bi-twitter"></i></a>
                                        <?php endif; ?>
                                        <?php if ($member['linkedin']): ?>
                                            <a href="<?= esc($member['linkedin']) ?>" target="_blank"><i class="bi bi-linkedin"></i></a>
                                        <?php endif; ?>
                                        <?php if ($member['instagram']): ?>
                                            <a href="<?= esc($member['instagram']) ?>" target="_blank"><i class="bi bi-instagram"></i></a>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= base_url('team/view/' . $member['id']) ?>" class="team-readmore">View Profile →</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <p class="text-muted">No team members available.</p>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('team') ?>" class="btn-heritage">View Full Team →</a>
        </div>
    </div>
</section>

<!-- Latest News -->
<section class="section-padding-light">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Latest News</h2>
        <p class="section-subtitle">Updates from our humanitarian work</p>
        
        <div class="row mt-4">
            <?php if (!empty($latestNews)): ?>
                <?php $counter = 0; ?>
                <?php foreach ($latestNews as $news): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $counter * 100 ?>">
                    <div class="news-card">
                        <?php if ($news['featured_image']): ?>
                        <img src="<?= base_url($news['featured_image']) ?>" alt="<?= esc($news['title']) ?>" class="news-image">
                        <?php else: ?>
                        <div class="news-image d-flex align-items-center justify-content-center" style="background: var(--parchment);">
                            <i class="bi bi-newspaper" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                        </div>
                        <?php endif; ?>
                        <div class="news-body">
                            <span class="news-category">News</span>
                            <h5 class="news-title"><a href="<?= base_url('news/' . $news['slug']) ?>"><?= esc($news['title']) ?></a></h5>
                            <p class="news-excerpt"><?= esc(substr(strip_tags($news['excerpt'] ?? $news['content']), 0, 100)) ?>...</p>
                            <div class="news-meta">
                                <span><i class="bi bi-calendar3"></i> <?= date('F d, Y', strtotime($news['published_at'] ?? $news['created_at'])) ?></span>
                                <span class="mx-2">|</span>
                                <span><i class="bi bi-eye"></i> <?= number_format($news['views'] ?? 0) ?></span>
                            </div>
                            <a href="<?= base_url('news/' . $news['slug']) ?>" class="news-readmore mt-2 d-inline-block">Read More →</a>
                        </div>
                    </div>
                </div>
                <?php $counter++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No news articles available yet.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('news') ?>" class="btn-heritage">View All News</a>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="section-padding">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Upcoming Events</h2>
        <p class="section-subtitle">Join us in making a difference</p>
        
        <div class="row mt-4">
            <?php if (!empty($upcomingEvents)): ?>
                <?php $counter = 0; ?>
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $counter * 100 ?>">
                    <div class="event-card">
                        <div class="d-flex align-items-start">
                            <div class="me-3 text-center">
                                <div class="event-date"><?= date('d', strtotime($event['start_date'])) ?></div>
                                <div class="event-month"><?= date('M', strtotime($event['start_date'])) ?></div>
                            </div>
                            <div>
                                <h5 class="event-title"><?= esc($event['title']) ?></h5>
                                <div class="event-location">
                                    <i class="bi bi-geo-alt"></i> <?= esc($event['venue'] ?? 'TBD') ?>
                                </div>
                                <div class="event-location mt-1">
                                    <i class="bi bi-clock"></i> <?= date('g:i A', strtotime($event['start_date'])) ?>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="<?= base_url('events/' . $event['slug']) ?>" class="news-readmore">View Details →</a>
                        </div>
                    </div>
                </div>
                <?php $counter++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No upcoming events scheduled.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('events') ?>" class="btn-heritage">View All Events</a>
        </div>
    </div>
</section>

<!-- Gallery Highlights -->
<section class="section-padding-light">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Gallery Highlights</h2>
        <p class="section-subtitle">Moments from our humanitarian work</p>
        
        <div class="gallery-grid mt-4">
            <?php if (!empty($galleryItems)): ?>
                <?php $counter = 0; ?>
                <?php foreach ($galleryItems as $item): ?>
                <div class="gallery-item" data-aos="fade-up" data-aos-delay="<?= $counter * 100 ?>">
                    <?php if ($item['image']): ?>
                    <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['title']) ?>">
                    <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center h-100" style="background: var(--parchment);">
                        <i class="bi bi-image" style="font-size: 3rem; color: var(--gold); opacity: 0.3;"></i>
                    </div>
                    <?php endif; ?>
                    <div class="gallery-overlay">
                        <h6><?= esc($item['title']) ?></h6>
                        <small><?= date('M d, Y', strtotime($item['created_at'])) ?></small>
                    </div>
                </div>
                <?php $counter++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No gallery items available.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= base_url('gallery') ?>" class="btn-heritage">View Full Gallery</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">What Partners Say</h2>
        <p class="section-subtitle">Voices from our community</p>
        
        <div class="row mt-4">
            <?php if (!empty($testimonials)): ?>
                <?php $counter = 0; ?>
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $counter * 100 ?>">
                    <div class="testimonial-card">
                        <div class="quote-icon">"</div>
                        <p class="testimonial-text"><?= esc($testimonial['quote']) ?></p>
                        <div class="testimonial-author"><?= esc($testimonial['name']) ?></div>
                        <div class="testimonial-position"><?= esc($testimonial['position']) ?></div>
                    </div>
                </div>
                <?php $counter++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No testimonials available.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Partners -->
<section class="section-padding-light">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Partners & Supporters</h2>
        <p class="section-subtitle">Working together to empower Liberia's youth</p>
        
        <?php if (!empty($partners)): ?>
            <div class="partners-grid mt-4">
                <?php $partnerIndex = 0; ?>
                <?php foreach ($partners as $partner): ?>
                <div class="partner-item" data-aos="fade-up" data-aos-delay="<?= $partnerIndex * 50 ?>">
                    <?php if (!empty($partner['logo'])): ?>
                        <img src="<?= base_url($partner['logo']) ?>" alt="<?= esc($partner['name']) ?>" class="partner-logo">
                    <?php else: ?>
                        <span class="partner-name"><?= esc($partner['name']) ?></span>
                    <?php endif; ?>
                </div>
                <?php $partnerIndex++; ?>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-4">
                <p style="color: var(--earth); font-size: 0.9rem;">
                    <i class="bi bi-handshake me-2" style="color: var(--gold);"></i>
                    Interested in partnering with us? 
                    <a href="<?= base_url('contact') ?>" style="color: var(--gold); text-decoration: none; font-weight: 600;">
                        Get in touch →
                    </a>
                </p>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="bi bi-handshake" style="font-size: 2.5rem; color: var(--gold); opacity: 0.3; display: block; margin-bottom: 15px;"></i>
                <p style="color: var(--earth);">We are building partnerships to expand our impact.</p>
                <a href="<?= base_url('contact') ?>" class="btn-heritage-outline btn-sm">Become a Partner</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding-dark">
    <div class="container text-center">
        <div class="section-divider section-divider-light">◆ ◇ ◆</div>
        <h2 class="section-title section-title-light">Join the Movement</h2>
        <p style="opacity: 0.85; max-width: 650px; margin: 0 auto 30px; font-size: 1.15rem; line-height: 1.8;">
            Liberia's future depends on its youth. By supporting WASSAP, you are investing in 
            education, vocational training, and sustainable development that will transform 
            communities across all 15 counties.
        </p>
        
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?= base_url('membership') ?>" class="btn-hero-primary">
                <i class="bi bi-person-plus me-2"></i>Join Us
            </a>
            <a href="<?= base_url('donate') ?>" class="btn-hero-secondary" style="border-color: var(--gold); color: var(--cream);">
                <i class="bi bi-heart me-2"></i>Support Our Work
            </a>
            <a href="<?= base_url('contact') ?>" class="btn-hero-secondary" style="border-color: var(--gold); color: var(--cream);">
                <i class="bi bi-hand-index-thumb me-2"></i>Get Involved
            </a>
        </div>
        
        <div class="mt-4" style="opacity: 0.5; font-family: var(--font-caption); font-size: 0.8rem; letter-spacing: 1px;">
            <span class="me-2">◆</span>
            "What is in your hand?" — Exodus 4:2
            <span class="ms-2">◆</span>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="section-padding" style="background: var(--paper);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="section-divider">◆ ◇ ◆</div>
                <h2 class="section-title" style="font-size: 2rem;">Subscribe to Our Newsletter</h2>
                <p style="color: var(--earth);">Stay updated with our latest news, events, and impact stories.</p>
                
                <form class="newsletter-form mt-4" action="<?= base_url('newsletter/subscribe') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-2 justify-content-center">
                        <div class="col-md-5">
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="name" placeholder="Your name (optional)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn-subscribe w-100">Subscribe</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Animate counters on scroll
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.stat-number');
    
    const animateCounter = (element) => {
        const target = parseInt(element.getAttribute('data-count')) || 0;
        const duration = 2000;
        const step = Math.max(1, Math.floor(target / 60));
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current >= target) {
                element.textContent = target.toLocaleString();
                return;
            }
            element.textContent = current.toLocaleString();
            requestAnimationFrame(updateCounter);
        };
        
        updateCounter();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
});


$(document).ready(function() {
    $('.team-owl-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                nav: false,
                dots: true
            },
            576: {
                items: 2,
                nav: false,
                dots: true
            },
            768: {
                items: 3,
                nav: true,
                dots: true
            },
            992: {
                items: 3,
                nav: true,
                dots: true
            },
            1200: {
                items: 4,
                nav: true,
                dots: true
            }
        },
        navText: [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ],
        // Custom dot styling
        onInitialized: function() {
            $('.team-owl-carousel .owl-dot').addClass('custom-dot');
        },
        onChanged: function() {
            $('.team-owl-carousel .owl-dot').addClass('custom-dot');
        }
    });
});
</script>
<?= $this->endSection() ?>