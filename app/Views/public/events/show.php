<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .single-event-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .single-event-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/events-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .single-event-hero .container {
        position: relative;
        z-index: 1;
    }
    .single-event-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 700;
        color: var(--cream);
        line-height: 1.2;
    }
    .single-event-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .single-event-hero .event-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 15px;
        opacity: 0.8;
        font-family: var(--font-caption);
        font-size: 0.9rem;
    }
    .single-event-hero .event-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .single-event-hero .event-meta .status-badge {
        padding: 2px 15px;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }
    .single-event-hero .event-meta .status-badge.upcoming { background: var(--forest); color: white; }
    .single-event-hero .event-meta .status-badge.ongoing { background: var(--gold); color: var(--navy); }
    .single-event-hero .event-meta .status-badge.completed { background: #999; color: white; }
    .single-event-hero .event-meta .status-badge.cancelled { background: var(--burgundy); color: white; }

    .single-event-content {
        padding: 60px 0;
        background: var(--cream);
    }
    .single-event-content .featured-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        margin-bottom: 30px;
        border: 1px solid #ded7c9;
    }
    .single-event-content .featured-image-placeholder {
        width: 100%;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--parchment);
        border: 1px solid #ded7c9;
        margin-bottom: 30px;
        font-size: 4rem;
        color: var(--gold);
        opacity: 0.3;
    }
    .single-event-content .event-body {
        font-size: 1.05rem;
        line-height: 1.9;
        color: var(--ink);
    }
    .single-event-content .event-body h2,
    .single-event-content .event-body h3 {
        font-family: var(--font-heading);
        color: var(--navy);
        margin-top: 30px;
    }

    .event-details-sidebar {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
        position: sticky;
        top: 100px;
    }
    .event-details-sidebar .detail-item {
        padding: 10px 0;
        border-bottom: 1px solid #f0ece4;
    }
    .event-details-sidebar .detail-item:last-child {
        border-bottom: none;
    }
    .event-details-sidebar .detail-item .detail-label {
        font-family: var(--font-caption);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--earth);
    }
    .event-details-sidebar .detail-item .detail-value {
        font-size: 1rem;
        color: var(--navy);
        font-weight: 500;
    }

    .sidebar-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px;
        margin-top: 30px;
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
        min-width: 45px;
        background: var(--paper);
        padding: 3px 8px;
        flex-shrink: 0;
    }
    .sidebar-card .event-list-item .list-date .day {
        font-family: var(--font-stats);
        font-size: 1rem;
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
        font-size: 0.85rem;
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
        font-size: 0.7rem;
    }

    .back-link {
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.8rem;
        color: var(--navy);
        text-decoration: none;
        border-bottom: 2px solid var(--gold);
        padding-bottom: 2px;
        display: inline-block;
        margin-top: 20px;
    }
    .back-link:hover {
        color: var(--gold);
    }

    @media (max-width: 768px) {
        .single-event-content .event-body {
            font-size: 0.95rem;
        }
        .event-details-sidebar {
            position: static;
            margin-top: 30px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Single Event Hero -->
<section class="single-event-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-10">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1><?= esc($event['title']) ?></h1>
                <div class="event-meta">
                    <span><i class="bi bi-calendar3"></i> <?= date('l, F d, Y', strtotime($event['start_date'])) ?></span>
                    <span><i class="bi bi-clock"></i> <?= date('g:i A', strtotime($event['start_date'])) ?></span>
                    <?php if ($event['venue']): ?>
                    <span><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></span>
                    <?php endif; ?>
                    <span class="status-badge <?= $event['status'] ?>"><?= ucfirst($event['status']) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Single Event Content -->
<section class="single-event-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Featured Image -->
                <?php if ($event['featured_image']): ?>
                <img src="<?= base_url($event['featured_image']) ?>" alt="<?= esc($event['title']) ?>" class="featured-image">
                <?php else: ?>
                <div class="featured-image-placeholder">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <?php endif; ?>

                <!-- Event Body -->
                <div class="event-body">
                    <?= $event['description'] ?>
                </div>

                <a href="<?= base_url('events') ?>" class="back-link">← Back to Events</a>
            </div>

            <div class="col-lg-4">
                <!-- Event Details Sidebar -->
                <div class="event-details-sidebar">
                    <h5 style="font-family: var(--font-heading); color: var(--navy);">Event Details</h5>
                    <div class="detail-item">
                        <div class="detail-label">Date & Time</div>
                        <div class="detail-value"><?= date('l, F d, Y', strtotime($event['start_date'])) ?></div>
                        <div class="detail-value" style="font-size: 0.9rem; color: var(--earth);">
                            <?= date('g:i A', strtotime($event['start_date'])) ?>
                            <?php if ($event['end_date']): ?>
                            - <?= date('g:i A', strtotime($event['end_date'])) ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($event['venue']): ?>
                    <div class="detail-item">
                        <div class="detail-label">Venue</div>
                        <div class="detail-value"><?= esc($event['venue']) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($event['address']): ?>
                    <div class="detail-item">
                        <div class="detail-label">Address</div>
                        <div class="detail-value" style="font-size: 0.9rem; color: var(--earth);">
                            <?= esc($event['address']) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span class="status-badge <?= $event['status'] ?>" style="display: inline-block; padding: 2px 15px;"><?= ucfirst($event['status']) ?></span>
                        </div>
                    </div>

                    <?php if ($event['status'] === 'upcoming'): ?>
                    <div class="detail-item" style="border-bottom: none; padding-top: 15px;">
                        <a href="#" class="btn-heritage w-100 text-center">Register for Event</a>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Upcoming Events Sidebar -->
                <?php if (!empty($upcomingEvents)): ?>
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        Upcoming Events
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <?php foreach ($upcomingEvents as $upcoming): ?>
                    <?php if ($upcoming['id'] != $event['id']): ?>
                    <div class="event-list-item">
                        <div class="list-date">
                            <span class="day"><?= date('d', strtotime($upcoming['start_date'])) ?></span>
                            <span class="month"><?= date('M', strtotime($upcoming['start_date'])) ?></span>
                        </div>
                        <div class="list-content">
                            <h6><a href="<?= base_url('events/' . $upcoming['slug']) ?>"><?= esc($upcoming['title']) ?></a></h6>
                            <small><?= date('g:i A', strtotime($upcoming['start_date'])) ?></small>
                            <?php if ($upcoming['venue']): ?>
                            <br><small><?= esc($upcoming['venue']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <div style="margin-top: 10px; text-align: center;">
                        <a href="<?= base_url('events') ?>" style="font-family: var(--font-caption); font-size: 0.8rem; color: var(--gold); text-decoration: none;">View All Events →</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>