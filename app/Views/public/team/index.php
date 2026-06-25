<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .team-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .team-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/team-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .team-hero .container {
        position: relative;
        z-index: 1;
    }
    .team-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .team-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .team-hero .hero-stats {
        display: flex;
        gap: 40px;
        margin-top: 30px;
        flex-wrap: wrap;
    }
    .team-hero .hero-stats .stat-item {
        text-align: center;
    }
    .team-hero .hero-stats .stat-number {
        font-family: var(--font-stats);
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold);
        display: block;
    }
    .team-hero .hero-stats .stat-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.7;
    }

    .team-section {
        padding: 80px 0;
        background: var(--cream);
    }
    .team-section:nth-child(even) {
        background: var(--paper);
    }

    .team-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 25px 20px;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
        position: relative;
    }
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    .team-card .team-photo {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 15px;
        border: 3px solid var(--gold);
    }
    .team-card .team-placeholder {
        width: 140px;
        height: 140px;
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
    .team-card .card-ornament {
        color: var(--gold);
        font-size: 0.6rem;
        letter-spacing: 4px;
        display: block;
        margin-bottom: 10px;
    }
    .team-card h4 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
        margin-bottom: 5px;
    }
    .team-card .team-position {
        font-family: var(--font-caption);
        color: var(--gold);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }
    .team-card .team-bio {
        color: var(--earth);
        font-size: 0.9rem;
        line-height: 1.7;
        margin-top: 12px;
    }
    .team-card .team-social {
        margin-top: 15px;
        display: flex;
        justify-content: center;
        gap: 12px;
    }
    .team-card .team-social a {
        color: var(--earth);
        font-size: 1.1rem;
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
    .team-card .team-social a:hover {
        color: var(--gold);
        border-color: var(--gold);
        transform: translateY(-2px);
    }

    .team-card .team-readmore {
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
    .team-card .team-readmore:hover {
        color: var(--gold);
    }

    .join-team-section {
        padding: 80px 0;
        background: var(--navy);
        color: var(--cream);
        text-align: center;
    }
    .join-team-section h2 {
        color: var(--cream);
    }
    .join-team-section .btn-join {
        background: var(--gold);
        color: var(--navy);
        border: none;
        padding: 14px 40px;
        font-family: var(--font-caption);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border-radius: 0;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }
    .join-team-section .btn-join:hover {
        background: var(--earth);
        color: white;
        transform: translateY(-3px);
    }

    .section-divider-light::before,
    .section-divider-light::after {
        border-color: rgba(255,255,255,0.2);
    }

    @media (max-width: 768px) {
        .team-card .team-photo {
            width: 100px;
            height: 100px;
        }
        .team-card .team-placeholder {
            width: 100px;
            height: 100px;
            font-size: 2.5rem;
        }
        .team-hero .hero-stats {
            gap: 20px;
        }
        .team-hero .hero-stats .stat-number {
            font-size: 1.5rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Team Hero -->
<section class="team-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>WASSAP Leadership & Staff</h1>
                <p style="font-size: 1.2rem; opacity: 0.85; max-width: 700px; line-height: 1.8;">
                    Our team comprises committed staff, volunteers, and partners working to provide educational and vocational opportunities for Liberia's youth.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?= $totalMembers ?? 0 ?></span>
                        <span class="stat-label">Team Members</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $leadershipCount ?? 0 ?></span>
                        <span class="stat-label">Leadership</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $boardCount ?? 0 ?></span>
                        <span class="stat-label">Board Members</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?= $staffCount ?? 0 ?></span>
                        <span class="stat-label">Staff</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Team -->
<?php if (!empty($leadership)): ?>
<section class="team-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Leadership Team</h2>
        <p class="section-subtitle">Guiding our mission and vision</p>
        
        <div class="row mt-4">
            <?php foreach ($leadership as $index => $member): ?>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="team-card">
                    <span class="card-ornament">◆ ◇ ◆</span>
                    <?php if ($member['photo']): ?>
                    <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" class="team-photo">
                    <?php else: ?>
                    <div class="team-placeholder"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h4><?= esc($member['name']) ?></h4>
                    <div class="team-position"><?= esc($member['position']) ?></div>
                    <p class="team-bio"><?= esc(substr($member['bio'] ?? '', 0, 120)) ?>...</p>
                    <div class="team-social">
                        <?php if ($member['email']): ?>
                        <a href="mailto:<?= esc($member['email']) ?>" title="Email"><i class="bi bi-envelope"></i></a>
                        <?php endif; ?>
                        <?php if ($member['facebook']): ?>
                        <a href="<?= esc($member['facebook']) ?>" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <?php endif; ?>
                        <?php if ($member['twitter']): ?>
                        <a href="<?= esc($member['twitter']) ?>" target="_blank" title="Twitter"><i class="bi bi-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($member['linkedin']): ?>
                        <a href="<?= esc($member['linkedin']) ?>" target="_blank" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <?php endif; ?>
                        <?php if ($member['instagram']): ?>
                        <a href="<?= esc($member['instagram']) ?>" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <?php endif; ?>
                    </div>
                    <a href="<?= base_url('team/view/' . $member['id']) ?>" class="team-readmore">View Profile →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Board of Directors -->
<?php if (!empty($board)): ?>
<section class="team-section" style="background: var(--paper);">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Board of Directors</h2>
        <p class="section-subtitle">Providing strategic oversight and governance</p>
        
        <div class="row mt-4">
            <?php foreach ($board as $index => $member): ?>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="team-card">
                    <span class="card-ornament">◆ ◇ ◆</span>
                    <?php if ($member['photo']): ?>
                    <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" class="team-photo" style="width: 120px; height: 120px;">
                    <?php else: ?>
                    <div class="team-placeholder" style="width: 120px; height: 120px; font-size: 2.5rem;"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h4><?= esc($member['name']) ?></h4>
                    <div class="team-position"><?= esc($member['position']) ?></div>
                    <p class="team-bio"><?= esc(substr($member['bio'] ?? '', 0, 100)) ?>...</p>
                    <div class="team-social">
                        <?php if ($member['email']): ?>
                        <a href="mailto:<?= esc($member['email']) ?>" title="Email"><i class="bi bi-envelope"></i></a>
                        <?php endif; ?>
                        <?php if ($member['linkedin']): ?>
                        <a href="<?= esc($member['linkedin']) ?>" target="_blank" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <?php endif; ?>
                    </div>
                    <a href="<?= base_url('team/view/' . $member['id']) ?>" class="team-readmore">View Profile →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Advisors -->
<?php if (!empty($advisors)): ?>
<section class="team-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Advisors & Consultants</h2>
        <p class="section-subtitle">Expert guidance for our mission</p>
        
        <div class="row mt-4">
            <?php foreach ($advisors as $index => $member): ?>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="team-card">
                    <span class="card-ornament">◆ ◇ ◆</span>
                    <?php if ($member['photo']): ?>
                    <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" class="team-photo" style="width: 100px; height: 100px;">
                    <?php else: ?>
                    <div class="team-placeholder" style="width: 100px; height: 100px; font-size: 2rem;"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h5 style="font-family: var(--font-heading);"><?= esc($member['name']) ?></h5>
                    <div class="team-position" style="font-size: 0.75rem;"><?= esc($member['position']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Staff Members -->
<?php if (!empty($staff)): ?>
<section class="team-section" style="background: var(--paper);">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Team</h2>
        <p class="section-subtitle">Dedicated professionals making a difference every day</p>
        
        <div class="row mt-4">
            <?php foreach ($staff as $index => $member): ?>
            <div class="col-lg-2 col-md-3 col-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                <div class="team-card" style="padding: 20px 15px;">
                    <?php if ($member['photo']): ?>
                    <img src="<?= base_url($member['photo']) ?>" alt="<?= esc($member['name']) ?>" class="team-photo" style="width: 80px; height: 80px;">
                    <?php else: ?>
                    <div class="team-placeholder" style="width: 80px; height: 80px; font-size: 1.8rem;"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                    <h6 style="font-family: var(--font-heading); margin-top: 8px; font-size: 0.9rem;"><?= esc($member['name']) ?></h6>
                    <div class="team-position" style="font-size: 0.65rem;"><?= esc($member['position']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Join Our Team CTA -->
<section class="join-team-section">
    <div class="container">
        <div class="section-divider section-divider-light">◆ ◇ ◆</div>
        <h2>Join Our Team</h2>
        <p style="opacity: 0.8; max-width: 600px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8;">
            Are you passionate about making a difference? We're always looking for talented 
            individuals to join our mission.
        </p>
        <a href="<?= base_url('contact') ?>" class="btn-join">Get in Touch</a>
        <a href="<?= base_url('membership') ?>" class="btn-join" style="background: transparent; color: var(--cream); border: 1px solid var(--gold); margin-left: 15px;">Become a Member</a>
    </div>
</section>

<?= $this->endSection() ?>