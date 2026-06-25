<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .documents-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .documents-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/documents-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .documents-hero .container {
        position: relative;
        z-index: 1;
    }
    .documents-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .documents-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .documents-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .documents-hero .hero-stats .stat-item {
        text-align: center;
    }
    .documents-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .documents-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .documents-section {
        padding: 60px 0;
        background: var(--cream);
    }

    /* Filter Bar */
    .filter-bar {
        background: white;
        border: 1px solid #ded7c9;
        padding: 20px;
        margin-bottom: 30px;
    }
    .filter-bar .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .filter-bar .filter-group .filter-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--earth);
        margin-right: 10px;
    }
    .filter-bar .filter-group .filter-btn {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        padding: 6px 18px;
        border: 1px solid #ded7c9;
        background: transparent;
        color: var(--earth);
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }
    .filter-bar .filter-group .filter-btn:hover {
        border-color: var(--gold);
        color: var(--navy);
    }
    .filter-bar .filter-group .filter-btn.active {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }
    .filter-bar .filter-search {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    .filter-bar .filter-search input {
        flex: 1;
        border: 1px solid #ded7c9;
        padding: 8px 15px;
        font-family: var(--font-body);
        min-width: 150px;
    }
    .filter-bar .filter-search input:focus {
        outline: none;
        border-color: var(--gold);
    }
    .filter-bar .filter-search button {
        background: var(--navy);
        color: white;
        border: none;
        padding: 8px 20px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .filter-bar .filter-search button:hover {
        background: var(--gold);
        color: var(--navy);
    }

    /* Featured Documents */
    .featured-section {
        margin-bottom: 40px;
    }
    .featured-section .featured-title {
        font-family: var(--font-heading);
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--gold);
    }
    .featured-section .featured-title .ornament {
        color: var(--gold);
        font-size: 0.6rem;
        letter-spacing: 4px;
        display: block;
    }

    .featured-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 20px;
        display: flex;
        gap: 20px;
        align-items: center;
        transition: all 0.3s ease;
        height: 100%;
    }
    .featured-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .featured-card .featured-icon {
        font-size: 2.5rem;
        color: var(--gold);
        opacity: 0.5;
        flex-shrink: 0;
        width: 60px;
        text-align: center;
    }
    .featured-card .featured-content {
        flex: 1;
    }
    .featured-card .featured-content h6 {
        font-family: var(--font-heading);
        font-size: 1rem;
        font-weight: 600;
        color: var(--navy);
        margin: 0 0 5px;
    }
    .featured-card .featured-content h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .featured-card .featured-content h6 a:hover {
        color: var(--gold);
    }
    .featured-card .featured-content p {
        color: var(--earth);
        font-size: 0.85rem;
        margin: 0 0 5px;
    }
    .featured-card .featured-content .meta {
        font-family: var(--font-caption);
        font-size: 0.75rem;
        color: #999;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .featured-card .featured-content .meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .featured-card .featured-content .btn-download {
        display: inline-block;
        padding: 4px 15px;
        background: var(--navy);
        color: white;
        font-family: var(--font-caption);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-top: 8px;
        border: none;
        cursor: pointer;
    }
    .featured-card .featured-content .btn-download:hover {
        background: var(--gold);
        color: var(--navy);
    }

    /* Document Cards */
    .document-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 20px;
        transition: all 0.3s ease;
        height: 100%;
    }
    .document-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .document-card .doc-icon {
        font-size: 2rem;
        color: var(--gold);
        opacity: 0.4;
        margin-bottom: 10px;
        display: block;
    }
    .document-card h6 {
        font-family: var(--font-heading);
        font-size: 1rem;
        font-weight: 600;
        color: var(--navy);
        margin: 0 0 5px;
    }
    .document-card h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .document-card h6 a:hover {
        color: var(--gold);
    }
    .document-card p {
        color: var(--earth);
        font-size: 0.85rem;
        margin: 0 0 8px;
        line-height: 1.5;
    }
    .document-card .meta {
        font-family: var(--font-caption);
        font-size: 0.75rem;
        color: #999;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .document-card .meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .document-card .badge-category {
        display: inline-block;
        padding: 1px 10px;
        background: var(--paper);
        color: var(--earth);
        font-family: var(--font-caption);
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid #ded7c9;
        margin-bottom: 8px;
    }
    .document-card .btn-download {
        display: inline-block;
        padding: 5px 18px;
        background: var(--navy);
        color: white;
        font-family: var(--font-caption);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-top: 10px;
        border: none;
        cursor: pointer;
    }
    .document-card .btn-download:hover {
        background: var(--gold);
        color: var(--navy);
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

    .pagination-container {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }
    .pagination-container .pagination .page-link {
        border-radius: 0;
        color: var(--navy);
        border: 1px solid #ded7c9;
        padding: 8px 16px;
        font-family: var(--font-caption);
        transition: all 0.3s ease;
    }
    .pagination-container .pagination .page-link:hover {
        background: var(--gold);
        color: var(--navy);
        border-color: var(--gold);
    }
    .pagination-container .pagination .page-item.active .page-link {
        background: var(--navy);
        border-color: var(--navy);
        color: white;
    }

    .alert-danger {
        background: rgba(106, 46, 46, 0.1);
        border: 1px solid var(--burgundy);
        color: var(--burgundy);
        border-radius: 0;
        padding: 15px 20px;
    }
    .alert-success {
        background: rgba(47, 93, 80, 0.1);
        border: 1px solid var(--forest);
        color: var(--forest);
        border-radius: 0;
        padding: 15px 20px;
    }

    @media (max-width: 768px) {
        .filter-bar .filter-group {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-bar .filter-group .filter-label {
            margin-right: 0;
        }
        .filter-bar .filter-group .filter-btn {
            text-align: center;
        }
        .filter-bar .filter-search {
            flex-direction: column;
        }
        .featured-card {
            flex-direction: column;
            text-align: center;
        }
        .documents-hero .hero-stats {
            gap: 15px;
        }
        .documents-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
        .featured-card .featured-content .meta {
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Documents Hero -->
<section class="documents-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Documents & Resources</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Access our publications, reports, policies, and resources to learn more about 
                    our work and impact.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= number_format($totalDocuments ?? 0) ?></span>
                        <span class="stat-label">Total Documents</span>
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

<!-- Documents Section -->
<section class="documents-section">
    <div class="container">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <span class="filter-label">Category:</span>
                <a href="<?= base_url('documents') ?>" class="filter-btn <?= empty($currentCategory) ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= base_url('documents?category=' . urlencode($cat['category'])) ?>" 
                   class="filter-btn <?= ($currentCategory == $cat['category']) ? 'active' : '' ?>">
                    <?= esc($cat['category']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <div class="filter-search">
                <form method="get" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="search" placeholder="Search documents..." value="<?= esc($search ?? '') ?>">
                    <?php if ($currentCategory): ?>
                    <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
                    <?php endif; ?>
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>

        <!-- Featured Documents -->
        <?php if (!empty($featuredDocuments) && empty($search)): ?>
        <div class="featured-section">
            <div class="featured-title">
                Featured Documents
                <span class="ornament">◆ ◇ ◆</span>
            </div>
            <div class="row">
                <?php foreach ($featuredDocuments as $doc): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="featured-card">
                        <div class="featured-icon">
                            <i class="bi <?= $doc['file_icon'] ?? 'bi-file-earmark' ?>"></i>
                        </div>
                        <div class="featured-content">
                            <h6><a href="<?= base_url('documents/download/' . $doc['id']) ?>"><?= esc($doc['title']) ?></a></h6>
                            <p><?= esc(substr($doc['description'] ?? '', 0, 60)) ?>...</p>
                            <div class="meta">
                                <span><i class="bi bi-folder"></i> <?= esc($doc['category'] ?? 'General') ?></span>
                                <span><i class="bi bi-download"></i> <?= number_format($doc['downloads'] ?? 0) ?></span>
                            </div>
                            <a href="<?= base_url('documents/download/' . $doc['id']) ?>" class="btn-download">
                                <i class="bi bi-download me-1"></i>Download
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Document Grid -->
        <?php if (!empty($documents)): ?>
        <div class="row">
            <?php foreach ($documents as $doc): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4" data-aos="fade-up">
                <div class="document-card">
                    <span class="doc-icon"><i class="bi <?= $doc['file_icon'] ?? 'bi-file-earmark' ?>"></i></span>
                    <?php if ($doc['category']): ?>
                    <span class="badge-category"><?= esc($doc['category']) ?></span>
                    <?php endif; ?>
                    <h6><a href="<?= base_url('documents/download/' . $doc['id']) ?>"><?= esc($doc['title']) ?></a></h6>
                    <p><?= esc(substr($doc['description'] ?? '', 0, 60)) ?>...</p>
                    <div class="meta">
                        <span><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($doc['created_at'])) ?></span>
                        <span><i class="bi bi-download"></i> <?= number_format($doc['downloads'] ?? 0) ?></span>
                    </div>
                    <a href="<?= base_url('documents/download/' . $doc['id']) ?>" class="btn-download">
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-results">
            <i class="bi bi-files"></i>
            <h4>No Documents Found</h4>
            <p>We couldn't find any documents matching your criteria.</p>
            <a href="<?= base_url('documents') ?>" class="btn-heritage">View All Documents</a>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if (isset($pager) && $pager): ?>
        <div class="pagination-container">
            <?= $pager->links('default', 'public_pagination') ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>