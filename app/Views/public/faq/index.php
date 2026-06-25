<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .faq-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .faq-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/faq-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .faq-hero .container {
        position: relative;
        z-index: 1;
    }
    .faq-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .faq-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .faq-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .faq-hero .hero-stats .stat-item {
        text-align: center;
    }
    .faq-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .faq-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .faq-section {
        padding: 60px 0;
        background: var(--cream);
    }

    /* Sidebar */
    .sidebar-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
        margin-bottom: 30px;
    }
    .sidebar-card .sidebar-title {
        font-family: var(--font-heading);
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--gold);
    }
    .sidebar-card .sidebar-title .ornament {
        color: var(--gold);
        font-size: 0.6rem;
        letter-spacing: 4px;
        display: block;
    }
    .sidebar-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sidebar-card ul li {
        padding: 8px 0;
        border-bottom: 1px solid #f0ece4;
    }
    .sidebar-card ul li:last-child {
        border-bottom: none;
    }
    .sidebar-card ul li a {
        color: var(--earth);
        text-decoration: none;
        transition: color 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .sidebar-card ul li a:hover {
        color: var(--navy);
    }
    .sidebar-card ul li a .count {
        background: var(--parchment);
        padding: 1px 10px;
        font-size: 0.75rem;
        color: var(--earth);
        border-radius: 20px;
    }
    .sidebar-card .popular-item {
        padding: 10px 0;
        border-bottom: 1px solid #f0ece4;
    }
    .sidebar-card .popular-item:last-child {
        border-bottom: none;
    }
    .sidebar-card .popular-item h6 {
        font-family: var(--font-heading);
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--navy);
        margin: 0 0 3px;
    }
    .sidebar-card .popular-item h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .sidebar-card .popular-item h6 a:hover {
        color: var(--gold);
    }
    .sidebar-card .popular-item small {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.75rem;
    }

    /* FAQ Accordion */
    .faq-accordion .accordion-item {
        border: 1px solid #ded7c9;
        border-radius: 0;
        margin-bottom: 10px;
        background: white;
    }
    .faq-accordion .accordion-item:last-child {
        margin-bottom: 0;
    }
    .faq-accordion .accordion-header {
        margin: 0;
    }
    .faq-accordion .accordion-button {
        padding: 18px 20px;
        font-family: var(--font-heading);
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--navy);
        background: white;
        border-radius: 0;
        box-shadow: none;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .faq-accordion .accordion-button:hover {
        background: var(--parchment);
    }
    .faq-accordion .accordion-button:not(.collapsed) {
        background: var(--parchment);
        color: var(--navy);
        border-bottom: 1px solid #ded7c9;
    }
    .faq-accordion .accordion-button:focus {
        box-shadow: none;
        border-color: #ded7c9;
    }
    .faq-accordion .accordion-button .accordion-icon {
        color: var(--gold);
        margin-right: 12px;
        font-size: 1.2rem;
    }
    .faq-accordion .accordion-body {
        padding: 20px;
        color: var(--earth);
        line-height: 1.8;
        font-size: 1rem;
    }
    .faq-accordion .accordion-body p {
        margin-bottom: 10px;
    }
    .faq-accordion .accordion-body p:last-child {
        margin-bottom: 0;
    }
    .faq-accordion .accordion-body ul {
        padding-left: 20px;
    }
    .faq-accordion .accordion-body ul li {
        margin-bottom: 5px;
    }

    .faq-category-badge {
        display: inline-block;
        padding: 2px 12px;
        background: var(--paper);
        color: var(--earth);
        font-family: var(--font-caption);
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #ded7c9;
        margin-bottom: 5px;
    }

    .no-results {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 1px solid #ded7c9;
    }
    .no-results i {
        font-size: 3rem;
        color: var(--gold);
        opacity: 0.3;
        display: block;
        margin-bottom: 15px;
    }
    .no-results h4 {
        font-family: var(--font-heading);
        color: var(--navy);
    }
    .no-results p {
        color: var(--earth);
    }

    .filter-section {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
        padding: 15px 20px;
        background: white;
        border: 1px solid #ded7c9;
    }
    .filter-section .filter-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--earth);
        margin-right: 10px;
        display: flex;
        align-items: center;
    }
    .filter-section .filter-btn {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        padding: 4px 15px;
        border: 1px solid #ded7c9;
        background: transparent;
        color: var(--earth);
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .filter-section .filter-btn:hover {
        border-color: var(--gold);
        color: var(--navy);
    }
    .filter-section .filter-btn.active {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    .search-form {
        display: flex;
        gap: 0;
        margin-bottom: 30px;
    }
    .search-form input {
        flex: 1;
        border: 1px solid #ded7c9;
        padding: 10px 15px;
        font-family: var(--font-body);
    }
    .search-form input:focus {
        outline: none;
        border-color: var(--gold);
    }
    .search-form button {
        background: var(--navy);
        color: white;
        border: none;
        padding: 10px 20px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .search-form button:hover {
        background: var(--gold);
        color: var(--navy);
    }

    .cta-faq {
        padding: 60px 0;
        background: var(--navy);
        color: var(--cream);
        text-align: center;
        margin-top: 40px;
    }
    .cta-faq h2 {
        color: var(--cream);
    }
    .cta-faq .btn-cta {
        background: var(--gold);
        color: var(--navy);
        border: none;
        padding: 12px 35px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border-radius: 0;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }
    .cta-faq .btn-cta:hover {
        background: var(--earth);
        color: white;
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-section .filter-label {
            margin-right: 0;
        }
        .filter-section .filter-btn {
            text-align: center;
        }
        .faq-accordion .accordion-button {
            font-size: 0.95rem;
            padding: 15px;
        }
        .faq-hero .hero-stats {
            gap: 15px;
        }
        .faq-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- FAQ Hero -->
<section class="faq-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Frequently Asked Questions</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Find answers to commonly asked questions about Heritage Trust, membership, 
                    donations, and our work.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= number_format($totalFaqs ?? 0) ?></span>
                        <span class="stat-label">Total FAQs</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= count($categories) ?></span>
                        <span class="stat-label">Categories</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Filter -->
                <div class="filter-section">
                    <span class="filter-label">Filter by:</span>
                    <a href="<?= base_url('faq') ?>" class="filter-btn <?= empty($currentCategory) ? 'active' : '' ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('faq?category=' . urlencode($cat['category'])) ?>" 
                       class="filter-btn <?= ($currentCategory == $cat['category']) ? 'active' : '' ?>">
                        <?= esc($cat['category']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Search -->
                <form method="get" class="search-form">
                    <input type="text" name="search" placeholder="Search FAQs..." value="<?= esc($search ?? '') ?>">
                    <?php if ($currentCategory): ?>
                    <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
                    <?php endif; ?>
                    <button type="submit">Search</button>
                </form>

                <!-- Results Info -->
                <?php if (!empty($search) || !empty($currentCategory)): ?>
                <div class="mb-3" style="font-family: var(--font-caption); color: var(--earth);">
                    Showing results for:
                    <?php if ($search): ?>
                    <strong>"<?= esc($search) ?>"</strong>
                    <?php endif; ?>
                    <?php if ($currentCategory): ?>
                    <strong><?= esc($currentCategory) ?></strong>
                    <?php endif; ?>
                    <a href="<?= base_url('faq') ?>" class="ms-2" style="color: var(--gold); text-decoration: none;">Clear filters</a>
                </div>
                <?php endif; ?>

                <!-- FAQ Accordion -->
                <?php if (!empty($faqs)): ?>
                <div class="faq-accordion accordion" id="faqAccordion">
                    <?php foreach ($faqs as $index => $faq): ?>
                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#faq<?= $index ?>" 
                                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                                <span class="accordion-icon">◆</span>
                                <?= esc($faq['question']) ?>
                                <?php if ($faq['category']): ?>
                                <span class="faq-category-badge ms-2"><?= esc($faq['category']) ?></span>
                                <?php endif; ?>
                            </button>
                        </h2>
                        <div id="faq<?= $index ?>" 
                             class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <?= nl2br(esc($faq['answer'])) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="no-results">
                    <i class="bi bi-question-circle"></i>
                    <h4>No FAQs Found</h4>
                    <p>We couldn't find any FAQs matching your criteria.</p>
                    <a href="<?= base_url('faq') ?>" class="btn-heritage">View All FAQs</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Categories -->
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        Categories
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <ul>
                        <li><a href="<?= base_url('faq') ?>">All FAQs <span class="count"><?= $totalFaqs ?? 0 ?></span></a></li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= base_url('faq?category=' . urlencode($cat['category'])) ?>">
                                <?= esc($cat['category']) ?>
                                <span class="count"><?= $categoryCounts[$cat['category']] ?? 0 ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Popular FAQs -->
                <?php if (!empty($popularFaqs)): ?>
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        Recent FAQs
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <?php foreach ($popularFaqs as $faq): ?>
                    <div class="popular-item">
                        <h6><a href="#faqAccordion" onclick="document.querySelector('[data-bs-target=\"#faq<?= array_search($faq, $faqs) ?>\"]')?.click()">
                            <?= esc($faq['question']) ?>
                        </a></h6>
                        <small><?= date('M d, Y', strtotime($faq['created_at'])) ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-faq">
    <div class="container">
        <div class="section-divider" style="color: var(--gold); border-color: rgba(255,255,255,0.1);">◆ ◇ ◆</div>
        <h2>Still Have Questions?</h2>
        <p style="opacity: 0.8; max-width: 600px; margin: 0 auto;">
            If you couldn't find the answer you were looking for, please don't hesitate to contact us.
        </p>
        <a href="<?= base_url('contact') ?>" class="btn-cta">Contact Us</a>
    </div>
</section>

<?= $this->endSection() ?>