<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .events-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .events-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/events-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .events-hero .container {
        position: relative;
        z-index: 1;
    }
    .events-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .events-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .events-hero .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 20px;
        flex-wrap: wrap;
    }
    .events-hero .hero-stats .stat-item {
        text-align: center;
    }
    .events-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .events-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .events-section {
        padding: 60px 0;
        background: var(--cream);
    }

    /* Featured Event */
    .featured-event {
        background: white;
        border: 1px solid #ded7c9;
        padding: 30px;
        margin-bottom: 40px;
        display: flex;
        gap: 30px;
        align-items: center;
        transition: all 0.3s ease;
    }
    .featured-event:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .featured-event .featured-date {
        text-align: center;
        min-width: 80px;
        background: var(--navy);
        color: white;
        padding: 15px 20px;
        flex-shrink: 0;
    }
    .featured-event .featured-date .day {
        font-family: var(--font-stats);
        font-size: 2.5rem;
        font-weight: 700;
        display: block;
        line-height: 1;
    }
    .featured-event .featured-date .month {
        font-family: var(--font-caption);
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        opacity: 0.8;
    }
    .featured-event .featured-content h3 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
        margin: 0 0 5px;
    }
    .featured-event .featured-content h3 a {
        color: var(--navy);
        text-decoration: none;
    }
    .featured-event .featured-content h3 a:hover {
        color: var(--gold);
    }
    .featured-event .featured-content p {
        color: var(--earth);
        margin: 0 0 10px;
    }
    .featured-event .featured-content .event-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        font-family: var(--font-caption);
        font-size: 0.85rem;
        color: var(--earth);
    }
    .featured-event .featured-content .event-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .featured-event .featured-content .event-meta .status-badge {
        background: var(--gold);
        color: var(--navy);
        padding: 2px 12px;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
    }

    /* Event Cards */
    .event-card {
        background: white;
        border: 1px solid #ded7c9;
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    .event-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .event-card .event-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: var(--parchment);
    }
    .event-card .event-image-placeholder {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--parchment);
        font-size: 3rem;
        color: var(--gold);
        opacity: 0.3;
    }
    .event-card .event-body {
        padding: 20px;
    }
    .event-card .event-body .event-date-badge {
        font-family: var(--font-caption);
        font-size: 0.75rem;
        color: var(--gold);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }
    .event-card .event-body h5 {
        font-family: var(--font-heading);
        font-size: 1.1rem;
        font-weight: 600;
        margin: 8px 0;
    }
    .event-card .event-body h5 a {
        color: var(--navy);
        text-decoration: none;
    }
    .event-card .event-body h5 a:hover {
        color: var(--gold);
    }
    .event-card .event-body .event-excerpt {
        font-size: 0.9rem;
        color: var(--earth);
        line-height: 1.7;
        margin-bottom: 10px;
    }
    .event-card .event-body .event-meta {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        color: #999;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .event-card .event-body .event-meta span {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .event-card .event-body .event-readmore {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--navy);
        text-decoration: none;
        border-bottom: 2px solid var(--gold);
        padding-bottom: 2px;
        display: inline-block;
        margin-top: 10px;
    }
    .event-card .event-body .event-readmore:hover {
        color: var(--gold);
    }
    .event-card .event-body .status-badge {
        padding: 2px 12px;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        font-family: var(--font-caption);
    }
    .event-card .event-body .status-badge.upcoming { background: var(--forest); color: white; }
    .event-card .event-body .status-badge.ongoing { background: var(--gold); color: var(--navy); }
    .event-card .event-body .status-badge.completed { background: #999; color: white; }
    .event-card .event-body .status-badge.cancelled { background: var(--burgundy); color: white; }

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
    .sidebar-card .event-list-item {
        padding: 10px 0;
        border-bottom: 1px solid #f0ece4;
        display: flex;
        gap: 12px;
    }
    .sidebar-card .event-list-item:last-child {
        border-bottom: none;
    }
    .sidebar-card .event-list-item .list-date {
        text-align: center;
        min-width: 50px;
        background: var(--paper);
        padding: 5px 10px;
        flex-shrink: 0;
    }
    .sidebar-card .event-list-item .list-date .day {
        font-family: var(--font-stats);
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--navy);
        display: block;
        line-height: 1;
    }
    .sidebar-card .event-list-item .list-date .month {
        font-family: var(--font-caption);
        font-size: 0.6rem;
        text-transform: uppercase;
        color: var(--earth);
    }
    .sidebar-card .event-list-item .list-content h6 {
        font-family: var(--font-heading);
        font-size: 0.9rem;
        font-weight: 600;
        margin: 0 0 2px;
    }
    .sidebar-card .event-list-item .list-content h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .sidebar-card .event-list-item .list-content h6 a:hover {
        color: var(--gold);
    }
    .sidebar-card .event-list-item .list-content small {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.75rem;
    }

    /* Filter */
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

    /* Search */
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

    @media (max-width: 768px) {
        .featured-event {
            flex-direction: column;
            text-align: center;
        }
        .featured-event .featured-date {
            width: 100%;
        }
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
        .events-hero .hero-stats {
            gap: 15px;
        }
        .events-hero .hero-stats .stat-number {
            font-size: 1.2rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Events Hero -->
<section class="events-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Events & Activities</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Join us at our upcoming events, conferences, and community activities 
                    around the world.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= $upcomingCount ?? 0 ?></span>
                        <span class="stat-label">Upcoming</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $ongoingCount ?? 0 ?></span>
                        <span class="stat-label">Ongoing</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $completedCount ?? 0 ?></span>
                        <span class="stat-label">Completed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Events Section -->
<section class="events-section">
    <div class="container">
        <!-- Filter -->
        <div class="filter-section">
            <span class="filter-label">Status:</span>
            <a href="<?= base_url('events?status=upcoming') ?>" class="filter-btn <?= ($currentStatus ?? 'upcoming') === 'upcoming' ? 'active' : '' ?>">Upcoming</a>
            <a href="<?= base_url('events?status=ongoing') ?>" class="filter-btn <?= ($currentStatus ?? '') === 'ongoing' ? 'active' : '' ?>">Ongoing</a>
            <a href="<?= base_url('events?status=past') ?>" class="filter-btn <?= ($currentStatus ?? '') === 'past' ? 'active' : '' ?>">Past</a>
            <a href="<?= base_url('events?status=all') ?>" class="filter-btn <?= ($currentStatus ?? '') === 'all' ? 'active' : '' ?>">All</a>
        </div>

        <!-- Search -->
        <form method="get" class="search-form">
            <input type="text" name="search" placeholder="Search events..." value="<?= esc($search ?? '') ?>">
            <?php if ($currentStatus): ?>
            <input type="hidden" name="status" value="<?= esc($currentStatus) ?>">
            <?php endif; ?>
            <button type="submit">Search</button>
        </form>

        <!-- Featured Event -->
        <?php if (!empty($featuredEvent) && $currentStatus !== 'past'): ?>
        <div class="featured-event" data-aos="fade-up">
            <div class="featured-date">
                <span class="day"><?= date('d', strtotime($featuredEvent['start_date'])) ?></span>
                <span class="month"><?= date('M', strtotime($featuredEvent['start_date'])) ?></span>
            </div>
            <div class="featured-content">
                <h3><a href="<?= base_url('events/' . $featuredEvent['slug']) ?>"><?= esc($featuredEvent['title']) ?></a></h3>
                <p><?= esc(substr(strip_tags($featuredEvent['description']), 0, 150)) ?>...</p>
                <div class="event-meta">
                    <span><i class="bi bi-clock"></i> <?= date('g:i A', strtotime($featuredEvent['start_date'])) ?></span>
                    <?php if ($featuredEvent['venue']): ?>
                    <span><i class="bi bi-geo-alt"></i> <?= esc($featuredEvent['venue']) ?></span>
                    <?php endif; ?>
                    <span class="status-badge">Featured Event</span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Events Grid -->
        <?php if (!empty($events)): ?>
        <div class="row">
            <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up">
                <div class="event-card">
                    <?php if ($event['featured_image']): ?>
                    <img src="<?= base_url($event['featured_image']) ?>" alt="<?= esc($event['title']) ?>" class="event-image" loading="lazy">
                    <?php else: ?>
                    <div class="event-image-placeholder">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <?php endif; ?>
                    <div class="event-body">
                        <div class="event-date-badge"><?= date('l, F d, Y', strtotime($event['start_date'])) ?></div>
                        <h5><a href="<?= base_url('events/' . $event['slug']) ?>"><?= esc($event['title']) ?></a></h5>
                        <p class="event-excerpt"><?= esc(substr(strip_tags($event['description']), 0, 100)) ?>...</p>
                        <div class="event-meta">
                            <span><i class="bi bi-clock"></i> <?= date('g:i A', strtotime($event['start_date'])) ?></span>
                            <?php if ($event['venue']): ?>
                            <span><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="status-badge <?= $event['status'] ?>"><?= ucfirst($event['status']) ?></span>
                            <a href="<?= base_url('events/' . $event['slug']) ?>" class="event-readmore">View Details →</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-results">
            <i class="bi bi-calendar-event"></i>
            <h4>No Events Found</h4>
            <p>There are currently no events matching your criteria.</p>
            <a href="<?= base_url('events') ?>" class="btn-heritage">View All Events</a>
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