<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .news-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .news-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/news-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .news-hero .container {
        position: relative;
        z-index: 1;
    }
    .news-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .news-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .news-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .news-hero .hero-stats .stat-item {
        text-align: center;
    }
    .news-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .news-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .news-section {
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
        display: flex;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #f0ece4;
    }
    .sidebar-card .popular-item:last-child {
        border-bottom: none;
    }
    .sidebar-card .popular-item .popular-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        flex-shrink: 0;
        background: var(--parchment);
    }
    .sidebar-card .popular-item .popular-content h6 {
        font-family: var(--font-heading);
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--navy);
        margin: 0 0 3px;
    }
    .sidebar-card .popular-item .popular-content h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .sidebar-card .popular-item .popular-content h6 a:hover {
        color: var(--gold);
    }
    .sidebar-card .popular-item .popular-content small {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.75rem;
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
        height: 220px;
        object-fit: cover;
        background: var(--parchment);
    }
    .news-card .news-image-placeholder {
        width: 100%;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--parchment);
        font-size: 3rem;
        color: var(--gold);
        opacity: 0.3;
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
        line-height: 1.7;
    }
    .news-card .news-meta {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        color: #999;
        margin-top: 12px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .news-card .news-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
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
        display: inline-block;
        margin-top: 12px;
    }
    .news-card .news-readmore:hover {
        color: var(--gold);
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

    .search-form {
        display: flex;
        gap: 0;
    }
    .search-form input {
        flex: 1;
        border: 1px solid #ded7c9;
        padding: 10px 15px;
        font-family: var(--font-body);
        min-width: 100px;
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
        .news-card .news-image {
            height: 180px;
        }
        .sidebar-card .popular-item .popular-img {
            width: 60px;
            height: 60px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- News Hero -->
<section class="news-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>News & Stories</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Updates, stories, and insights from our humanitarian work around the world.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= $totalPosts ?? 0 ?></span>
                        <span class="stat-label">Total Articles</span>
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

<!-- News Section -->
<section class="news-section">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Filter Bar -->
                <div class="filter-section">
                    <span class="filter-label">Filter by:</span>
                    <a href="<?= base_url('news') ?>" class="filter-btn <?= empty($currentCategory) && empty($currentMonth) && empty($search) ? 'active' : '' ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('news?category=' . $cat['id']) ?>" 
                       class="filter-btn <?= ($currentCategory == $cat['id']) ? 'active' : '' ?>">
                        <?= esc($cat['name']) ?>
                    </a>
                    <?php endforeach; ?>
                    <?php if (!empty($archiveMonths)): ?>
                    <span class="filter-label ms-2">Archive:</span>
                    <select class="form-select form-select-sm" style="width: auto; display: inline-block; border-radius: 0; border-color: #ded7c9;" onchange="window.location.href='<?= base_url('news') ?>?month='+this.value">
                        <option value="">Select Month</option>
                        <?php foreach ($archiveMonths as $month): ?>
                        <option value="<?= $month['month_year'] ?>" <?= ($currentMonth == $month['month_year']) ? 'selected' : '' ?>>
                            <?= $month['month_year_formatted'] ?> (<?= $month['post_count'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                </div>

                <!-- Search -->
                <div class="mb-4">
                    <form method="get" class="search-form">
                        <input type="text" name="search" placeholder="Search news..." value="<?= esc($search ?? '') ?>">
                        <?php if ($currentCategory): ?>
                        <input type="hidden" name="category" value="<?= esc($currentCategory) ?>">
                        <?php endif; ?>
                        <?php if ($currentMonth): ?>
                        <input type="hidden" name="month" value="<?= esc($currentMonth) ?>">
                        <?php endif; ?>
                        <button type="submit">Search</button>
                    </form>
                </div>

                <!-- Results Info -->
                <?php if (!empty($search) || !empty($currentCategory) || !empty($currentMonth)): ?>
                <div class="mb-3" style="font-family: var(--font-caption); color: var(--earth);">
                    Showing results for:
                    <?php if ($search): ?>
                    <strong>"<?= esc($search) ?>"</strong>
                    <?php endif; ?>
                    <?php if ($currentCategoryName): ?>
                    <strong><?= esc($currentCategoryName) ?></strong>
                    <?php endif; ?>
                    <?php if ($currentMonth): ?>
                    <strong><?= date('F Y', strtotime($currentMonth . '-01')) ?></strong>
                    <?php endif; ?>
                    <a href="<?= base_url('news') ?>" class="ms-2" style="color: var(--gold); text-decoration: none;">Clear filters</a>
                </div>
                <?php endif; ?>

                <!-- News Grid -->
                <?php if (!empty($posts)): ?>
                <div class="row">
                    <?php foreach ($posts as $post): ?>
                    <div class="col-md-6 col-12 mb-4" data-aos="fade-up">
                        <div class="news-card">
                            <?php if ($post['featured_image']): ?>
                            <img src="<?= base_url($post['featured_image']) ?>" alt="<?= esc($post['title']) ?>" class="news-image" loading="lazy">
                            <?php else: ?>
                            <div class="news-image-placeholder">
                                <i class="bi bi-newspaper"></i>
                            </div>
                            <?php endif; ?>
                            <div class="news-body">
                                <span class="news-category"><?= esc($post['category_name'] ?? 'News') ?></span>
                                <h5 class="news-title"><a href="<?= base_url('news/' . $post['slug']) ?>"><?= esc($post['title']) ?></a></h5>
                                <p class="news-excerpt"><?= esc(substr(strip_tags($post['excerpt'] ?? $post['content']), 0, 120)) ?>...</p>
                                <div class="news-meta">
                                    <span><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
                                    <span><i class="bi bi-eye"></i> <?= number_format($post['views'] ?? 0) ?></span>
                                    <?php if (!empty($post['author_name'] ?? null)): ?>
                                    <span><i class="bi bi-person"></i> <?= esc($post['author_name'] ?? '') ?></span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('news/' . $post['slug']) ?>" class="news-readmore">Read Full Story →</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="no-results">
                    <i class="bi bi-newspaper"></i>
                    <h4>No Articles Found</h4>
                    <p>We couldn't find any news articles matching your criteria.</p>
                    <a href="<?= base_url('news') ?>" class="btn-heritage">View All News</a>
                </div>
                <?php endif; ?>

                <!-- Pagination -->
                <?php if (isset($pager) && $pager): ?>
                <div class="pagination-container">
                    <?= $pager->links('default', 'public_pagination') ?>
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
                        <li><a href="<?= base_url('news') ?>">All News <span class="count"><?= $totalPosts ?? 0 ?></span></a></li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= base_url('news?category=' . $cat['id']) ?>">
                                <?= esc($cat['name']) ?>
                                <span class="count"><?= $categoryCounts[$cat['id']] ?? 0 ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Popular Posts -->
                <?php if (!empty($popularPosts)): ?>
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        Most Popular
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <?php foreach ($popularPosts as $post): ?>
                    <div class="popular-item">
                        <?php if ($post['featured_image']): ?>
                        <img src="<?= base_url($post['featured_image']) ?>" alt="<?= esc($post['title']) ?>" class="popular-img">
                        <?php else: ?>
                        <div class="popular-img d-flex align-items-center justify-content-center" style="background: var(--parchment);">
                            <i class="bi bi-newspaper" style="color: var(--gold); opacity: 0.3;"></i>
                        </div>
                        <?php endif; ?>
                        <div class="popular-content">
                            <h6><a href="<?= base_url('news/' . $post['slug']) ?>"><?= esc($post['title']) ?></a></h6>
                            <small><?= date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></small>
                            <br>
                            <small><i class="bi bi-eye"></i> <?= number_format($post['views'] ?? 0) ?> views</small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Archive -->
                <?php if (!empty($archiveMonths)): ?>
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        Archive
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <ul>
                        <?php foreach ($archiveMonths as $month): ?>
                        <li>
                            <a href="<?= base_url('news?month=' . $month['month_year']) ?>">
                                <?= $month['month_year_formatted'] ?>
                                <span class="count"><?= $month['post_count'] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>