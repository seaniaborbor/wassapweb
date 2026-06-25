<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .gallery-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .gallery-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/gallery-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .gallery-hero .container {
        position: relative;
        z-index: 1;
    }
    .gallery-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .gallery-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .gallery-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .gallery-hero .hero-stats .stat-item {
        text-align: center;
    }
    .gallery-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .gallery-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .gallery-section {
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
    }
    .filter-bar .filter-search input {
        border: 1px solid #ded7c9;
        padding: 8px 15px;
        font-family: var(--font-body);
        min-width: 200px;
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

    /* Featured Items */
    .featured-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }
    .featured-grid .featured-item {
        position: relative;
        overflow: hidden;
        aspect-ratio: 16/10;
        cursor: pointer;
        border: 1px solid #ded7c9;
    }
    .featured-grid .featured-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .featured-grid .featured-item:hover img {
        transform: scale(1.05);
    }
    .featured-grid .featured-item .featured-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 30px 20px 20px;
        background: linear-gradient(transparent, rgba(34, 58, 94, 0.85));
        color: white;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    .featured-grid .featured-item:hover .featured-overlay {
        transform: translateY(0);
    }
    .featured-grid .featured-item .featured-overlay h4 {
        font-family: var(--font-heading);
        color: white;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .featured-grid .featured-item .featured-overlay small {
        opacity: 0.8;
        font-family: var(--font-caption);
    }

    /* Gallery Grid */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }
    .gallery-grid .gallery-item {
        position: relative;
        overflow: hidden;
        aspect-ratio: 1;
        cursor: pointer;
        border: 1px solid #ded7c9;
        background: var(--parchment);
        transition: all 0.3s ease;
    }
    .gallery-grid .gallery-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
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
        padding: 20px 15px 15px;
        background: linear-gradient(transparent, rgba(34, 58, 94, 0.8));
        color: white;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    .gallery-grid .gallery-item:hover .gallery-overlay {
        transform: translateY(0);
    }
    .gallery-grid .gallery-item .gallery-overlay h6 {
        font-family: var(--font-heading);
        color: white;
        font-weight: 600;
        margin-bottom: 2px;
        font-size: 0.95rem;
    }
    .gallery-grid .gallery-item .gallery-overlay small {
        opacity: 0.8;
        font-family: var(--font-caption);
        font-size: 0.7rem;
    }
    .gallery-grid .gallery-item .gallery-category {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--gold);
        color: var(--navy);
        padding: 2px 12px;
        font-family: var(--font-caption);
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .gallery-grid .gallery-item .gallery-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: var(--gold);
        opacity: 0.3;
        background: var(--parchment);
    }

    /* Lightbox Modal */
    .lightbox-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.92);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }
    .lightbox-modal.active {
        display: flex;
    }
    .lightbox-modal .lightbox-content {
        max-width: 80vw;
        max-height: 80vh;
        position: relative;
    }
    .lightbox-modal .lightbox-content img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
        border: 3px solid var(--gold);
    }
    .lightbox-modal .lightbox-close {
        position: absolute;
        top: -50px;
        right: 0;
        color: white;
        font-size: 2rem;
        cursor: pointer;
        background: none;
        border: none;
        transition: color 0.3s ease;
    }
    .lightbox-modal .lightbox-close:hover {
        color: var(--gold);
    }
    .lightbox-modal .lightbox-info {
        color: white;
        padding: 15px 0;
        text-align: center;
    }
    .lightbox-modal .lightbox-info h4 {
        font-family: var(--font-heading);
        color: white;
        margin-bottom: 5px;
    }
    .lightbox-modal .lightbox-info small {
        opacity: 0.7;
        font-family: var(--font-caption);
    }

    /* Pagination */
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
    .pagination-container .pagination .page-item.disabled .page-link {
        color: #ccc;
    }

    /* No Results */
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

    @media (max-width: 992px) {
        .featured-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .gallery-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .featured-grid {
            grid-template-columns: 1fr;
        }
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .filter-bar .filter-group {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-bar .filter-search {
            flex-direction: column;
        }
        .filter-bar .filter-search input {
            min-width: auto;
        }
        .lightbox-modal {
            padding: 20px;
        }
        .lightbox-modal .lightbox-content {
            max-width: 95vw;
        }
    }

    @media (max-width: 480px) {
        .gallery-grid {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .gallery-hero h1 {
            font-size: 1.8rem;
        }
        .gallery-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Gallery Hero -->
<section class="gallery-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Our Gallery</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Moments from our humanitarian work, community engagement, and the people 
                    we serve around the world.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= $totalItems ?? 0 ?></span>
                        <span class="stat-label">Total Images</span>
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

<!-- Gallery Section -->
<section class="gallery-section">
    <div class="container">
        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="filter-group">
                        <span class="filter-label">Filter by:</span>
                        <a href="<?= base_url('gallery') ?>" class="filter-btn <?= empty($currentCategory) ? 'active' : '' ?>">All</a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="<?= base_url('gallery?category=' . urlencode($cat['category'])) ?>" 
                           class="filter-btn <?= ($currentCategory == $cat['category']) ? 'active' : '' ?>">
                            <?= esc($cat['category']) ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4 mt-3 mt-lg-0">
                    <form method="get" class="filter-search">
                        <input type="text" name="search" placeholder="Search gallery..." value="<?= esc($search ?? '') ?>">
                        <?php if ($currentCategory): ?>
                        <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
                        <?php endif; ?>
                        <button type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Featured Items -->
        <?php if (!empty($featuredItems) && empty($search)): ?>
        <div class="featured-grid">
            <?php foreach ($featuredItems as $index => $item): ?>
            <div class="featured-item" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <?php if ($item['image']): ?>
                <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['title']) ?>" loading="lazy">
                <?php else: ?>
                <div class="gallery-placeholder"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <div class="featured-overlay">
                    <h4><?= esc($item['title']) ?></h4>
                    <small><?= date('F d, Y', strtotime($item['created_at'])) ?></small>
                    <?php if ($item['category']): ?>
                    <br><small style="opacity: 0.7;"><?= esc($item['category']) ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Gallery Grid -->
        <?php if (!empty($items)): ?>
        <div class="gallery-grid">
            <?php foreach ($items as $item): ?>
            <div class="gallery-item" data-aos="fade-up" 
                 data-title="<?= esc($item['title']) ?>" 
                 data-description="<?= esc($item['description'] ?? '') ?>"
                 data-category="<?= esc($item['category'] ?? '') ?>"
                 data-image="<?= base_url($item['image']) ?>"
                 data-date="<?= date('F d, Y', strtotime($item['created_at'])) ?>">
                <?php if ($item['image']): ?>
                <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['title']) ?>" loading="lazy">
                <?php else: ?>
                <div class="gallery-placeholder"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <?php if ($item['category']): ?>
                <span class="gallery-category"><?= esc($item['category']) ?></span>
                <?php endif; ?>
                <div class="gallery-overlay">
                    <h6><?= esc($item['title']) ?></h6>
                    <small><?= date('M d, Y', strtotime($item['created_at'])) ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-results">
            <i class="bi bi-images"></i>
            <h4>No Images Found</h4>
            <p>We couldn't find any gallery items matching your criteria.</p>
            <a href="<?= base_url('gallery') ?>" class="btn-heritage">View All Gallery</a>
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

<!-- Lightbox Modal -->
<div class="lightbox-modal" id="lightboxModal">
    <div class="lightbox-content">
        <button class="lightbox-close" id="lightboxClose">&times;</button>
        <img id="lightboxImage" src="" alt="">
        <div class="lightbox-info">
            <h4 id="lightboxTitle"></h4>
            <small id="lightboxDate"></small>
            <p id="lightboxDescription" style="opacity: 0.7; margin-top: 5px;"></p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Lightbox functionality
    const modal = document.getElementById('lightboxModal');
    const closeBtn = document.getElementById('lightboxClose');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxDate = document.getElementById('lightboxDate');
    const lightboxDescription = document.getElementById('lightboxDescription');

    // Open lightbox on gallery item click
    document.querySelectorAll('.gallery-item, .featured-item').forEach(function(item) {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            const title = this.dataset.title || 'Untitled';
            const date = this.dataset.date || '';
            const description = this.dataset.description || '';
            
            if (img) {
                lightboxImage.src = img.src;
                lightboxImage.alt = title;
            }
            
            lightboxTitle.textContent = title;
            lightboxDate.textContent = date;
            lightboxDescription.textContent = description || '';
            
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    // Close lightbox
    function closeLightbox() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closeLightbox);

    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeLightbox();
        }
    });

    // Reset search on category filter click
    document.querySelectorAll('.filter-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const url = new URL(this.href);
            const searchInput = document.querySelector('.filter-search input[name="search"]');
            if (searchInput && searchInput.value) {
                // Keep search if it exists
            }
        });
    });
});
</script>
<?= $this->endSection() ?>