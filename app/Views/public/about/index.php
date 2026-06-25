<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .about-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/about-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .about-hero .container {
        position: relative;
        z-index: 1;
    }
    .about-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .about-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .about-hero .hero-subtitle {
        font-size: 1.1rem;
        opacity: 0.85;
        max-width: 700px;
        line-height: 1.8;
    }

    .about-mission-vision {
        padding: 80px 0;
        background: var(--cream);
    }
    .mission-card {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px 30px;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
    }
    .mission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    .mission-card .card-icon {
        font-size: 2.5rem;
        color: var(--gold);
        margin-bottom: 15px;
    }
    .mission-card .card-ornament {
        color: var(--gold);
        font-size: 0.6rem;
        letter-spacing: 4px;
    }
    .mission-card h3 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .mission-card p {
        color: var(--earth);
        line-height: 1.8;
    }

    .story-section {
        padding: 80px 0;
        background: var(--paper);
    }
    .story-section .story-text {
        font-size: 1.05rem;
        line-height: 1.9;
        color: var(--ink);
        max-width: 850px;
        margin: 0 auto;
    }

    .values-section {
        padding: 80px 0;
        background: var(--cream);
    }
    .value-card {
        text-align: center;
        padding: 30px 20px;
        background: white;
        border: 1px solid #ded7c9;
        height: 100%;
        transition: all 0.3s ease;
    }
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    }
    .value-card .value-icon {
        font-size: 2.5rem;
        color: var(--gold);
        margin-bottom: 15px;
        display: block;
    }
    .value-card h5 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .value-card p {
        color: var(--earth);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .focus-section {
        padding: 80px 0;
        background: var(--paper);
    }
    .focus-card {
        padding: 30px 20px;
        background: white;
        border: 1px solid #ded7c9;
        border-top: 4px solid var(--gold);
        height: 100%;
        transition: all 0.3s ease;
    }
    .focus-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    }
    .focus-card .focus-icon {
        font-size: 2rem;
        color: var(--gold);
        margin-bottom: 15px;
        display: block;
    }
    .focus-card h5 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
    }
    .focus-card p {
        color: var(--earth);
        font-size: 0.9rem;
        line-height: 1.6;
    }
    .focus-card.navy { border-top-color: var(--navy); }
    .focus-card.terracotta { border-top-color: var(--terracotta); }
    .focus-card.forest { border-top-color: var(--forest); }
    .focus-card.gold { border-top-color: var(--gold); }
    .focus-card.olive { border-top-color: var(--olive); }
    .focus-card.earth { border-top-color: var(--earth); }

    .timeline-section {
        padding: 80px 0;
        background: var(--cream);
    }
    .timeline-item {
        padding: 20px 0 20px 30px;
        border-left: 2px solid var(--gold);
        position: relative;
        margin-left: 20px;
    }
    .timeline-item::before {
        content: '◆';
        position: absolute;
        left: -9px;
        top: 20px;
        color: var(--gold);
        font-size: 0.8rem;
    }
    .timeline-item .year {
        font-family: var(--font-stats);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--navy);
    }
    .timeline-item .timeline-title {
        font-family: var(--font-heading);
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--navy);
        margin: 5px 0;
    }
    .timeline-item .timeline-desc {
        color: var(--earth);
        line-height: 1.6;
    }

    .motto-section {
        padding: 60px 0;
        background: var(--paper);
        text-align: center;
    }
    .motto-section .motto-text {
        font-family: var(--font-heading);
        font-size: 2.2rem;
        color: var(--navy);
        font-weight: 600;
        font-style: italic;
    }
    .motto-section .motto-verse {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 1rem;
        letter-spacing: 2px;
    }
    .motto-section .emblem-text {
        max-width: 600px;
        margin: 20px auto 0;
        color: var(--earth);
        line-height: 1.8;
    }

    @media (max-width: 768px) {
        .section-title {
            font-size: 2rem;
        }
        .timeline-item {
            margin-left: 10px;
            padding-left: 20px;
        }
        .motto-section .motto-text {
            font-size: 1.5rem;
        }
        .mission-card {
            padding: 25px 20px;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- About Hero -->
<section class="about-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-10">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>About WASSAP</h1>
                <p class="hero-subtitle">
                    Work and Study Student Assistance Program (WASSAP, Inc.) is a non-governmental, 
                    non-profit organization dedicated to empowering young people in Liberia through 
                    education, vocational training, and sustainable development.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Organization Story -->
<section class="story-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Story</h2>
        <p class="section-subtitle">A response to the needs of Liberian youth</p>
        
        <div class="story-text" data-aos="fade-up">
            <p>
                In view of the devastating impact the civil crisis had on young people and their poor parents 
                in both rural and urban communities in Liberia, and cognizant of the prevailing situations after 
                the crisis giving rise to many young people not being able to complete schooling or have access 
                to education in any form or manner, WASSAP was established to play a meaningful role in assisting 
                the government restore the dignity of the nation from a pariah state.
            </p>
            <p class="mt-4">
                WASSAP, Inc. is a non-governmental, non-profit and non-political organization focused on 
                providing educational and other life-improvement and life-sustaining support to young people 
                in the 15 counties of Liberia. The organization also serves as a platform for the healthy 
                exchange of ideas to avoid a repeat of the civil crisis and to usher the country into higher 
                socio-economic sphere where opportunities for growth and development will be paramount for 
                all people.
            </p>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="about-mission-vision">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Mission & Vision</h2>
        <p class="section-subtitle">Guiding our work and impact</p>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-4" data-aos="fade-up">
                <div class="mission-card">
                    <div class="card-icon"><i class="bi bi-bullseye"></i></div>
                    <div class="card-ornament">◆ ◇ ◆</div>
                    <h3>Our Vision</h3>
                    <p>
                        That all young people throughout Liberia are wholesome, irrespective of ethnicity, 
                        creed and gender, are academically and vocationally educated, and are engaged in 
                        sustainable activities for personal, community and national endowment in pursuit 
                        of humanity.
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="mission-card">
                    <div class="card-icon"><i class="bi bi-eye"></i></div>
                    <div class="card-ornament">◆ ◇ ◆</div>
                    <h3>Our Mission</h3>
                    <p>
                        To ensure that no young person is dropped out of school, that young people are 
                        engaged in productive activities, that educational facilities are provided with 
                        necessary support, and that drugs affected young people are identified, detoxified 
                        and rehabilitated into productive citizens.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="values-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Core Values</h2>
        <p class="section-subtitle">Principles that guide our work</p>
        
        <div class="row mt-4">
            <?php foreach ($values as $index => $value): ?>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="value-card">
                    <span class="value-icon"><i class="bi <?= $value['icon'] ?>"></i></span>
                    <h5><?= esc($value['title']) ?></h5>
                    <p><?= esc($value['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Focus Areas -->
<section class="focus-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Focus Areas</h2>
        <p class="section-subtitle">Where we make the greatest impact</p>
        
        <div class="row mt-4">
            <?php foreach ($focusAreas as $index => $area): ?>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="focus-card <?= $area['color'] ?>">
                    <span class="focus-icon"><i class="bi <?= $area['icon'] ?>"></i></span>
                    <h5><?= esc($area['title']) ?></h5>
                    <p><?= esc($area['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Impact Timeline -->
<section class="timeline-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <h2 class="section-title">Our Journey</h2>
        <p class="section-subtitle">A timeline of impact</p>
        
        <div class="row mt-4">
            <div class="col-lg-8 mx-auto">
                <?php foreach ($timeline as $item): ?>
                <div class="timeline-item" data-aos="fade-up">
                    <div class="year"><?= esc($item['year']) ?></div>
                    <div class="timeline-title"><?= esc($item['title']) ?></div>
                    <div class="timeline-desc"><?= esc($item['description']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Motto & Emblem -->
<section class="motto-section">
    <div class="container">
        <div class="section-divider">◆ ◇ ◆</div>
        <div class="motto-text" data-aos="fade-up">
            "What is in your hand?"
        </div>
        <div class="motto-verse">— Exodus 4:2</div>
        <div class="emblem-text">
            <p>
                <strong>Our Emblem:</strong> A man with a rake in hand raking grass in a field on one side, 
                and a man sitting behind a desk studying on the other side.
            </p>
            <p class="mt-2">
                <em>This scene indicates that man, whether poor or rich, should work with his hands to make 
                money in order to go to school and prepare for a better future.</em>
            </p>
        </div>
    </div>
</section>

<?= $this->endSection() ?>