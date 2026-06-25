<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .single-news-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .single-news-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/news-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .single-news-hero .container {
        position: relative;
        z-index: 1;
    }
    .single-news-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 700;
        color: var(--cream);
        line-height: 1.2;
    }
    .single-news-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .single-news-hero .post-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 15px;
        opacity: 0.8;
        font-family: var(--font-caption);
        font-size: 0.9rem;
    }
    .single-news-hero .post-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .single-news-hero .post-meta .category-badge {
        background: var(--gold);
        color: var(--navy);
        padding: 2px 15px;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }

    .single-news-content {
        padding: 60px 0;
        background: var(--cream);
    }
    .single-news-content .featured-image {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        margin-bottom: 30px;
        border: 1px solid #ded7c9;
    }
    .single-news-content .featured-image-placeholder {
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
    .single-news-content .post-body {
        font-size: 1.05rem;
        line-height: 1.9;
        color: var(--ink);
        max-width: 800px;
        margin: 0 auto;
    }
    .single-news-content .post-body h2,
    .single-news-content .post-body h3 {
        font-family: var(--font-heading);
        color: var(--navy);
        margin-top: 30px;
    }
    .single-news-content .post-body img {
        max-width: 100%;
        height: auto;
        margin: 20px 0;
        border: 1px solid #ded7c9;
    }
    .single-news-content .post-body blockquote {
        border-left: 4px solid var(--gold);
        padding: 15px 25px;
        margin: 20px 0;
        background: var(--paper);
        font-style: italic;
        color: var(--earth);
    }
    .single-news-content .post-body ul,
    .single-news-content .post-body ol {
        padding-left: 25px;
        margin: 15px 0;
    }
    .single-news-content .post-body ul li,
    .single-news-content .post-body ol li {
        margin-bottom: 8px;
    }

    /* Tags */
    .post-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #ded7c9;
    }
    .post-tags .tag-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--earth);
        margin-right: 10px;
    }
    .post-tags .tag {
        background: var(--paper);
        padding: 4px 15px;
        font-size: 0.8rem;
        color: var(--earth);
        border: 1px solid #ded7c9;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .post-tags .tag:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    /* Social Share */
    .social-share {
        margin-top: 30px;
        padding: 20px 0;
        border-top: 1px solid #ded7c9;
        border-bottom: 1px solid #ded7c9;
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    .social-share .share-label {
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--earth);
    }
    .social-share .share-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #ded7c9;
        color: var(--earth);
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 50%;
    }
    .social-share .share-btn:hover {
        transform: translateY(-2px);
    }
    .social-share .share-btn.facebook:hover {
        background: #1877f2;
        color: white;
        border-color: #1877f2;
    }
    .social-share .share-btn.twitter:hover {
        background: #000;
        color: white;
        border-color: #000;
    }
    .social-share .share-btn.linkedin:hover {
        background: #0a66c2;
        color: white;
        border-color: #0a66c2;
    }
    .social-share .share-btn.whatsapp:hover {
        background: #25d366;
        color: white;
        border-color: #25d366;
    }
    .social-share .share-btn.email:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    /* Navigation */
    .post-navigation {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #ded7c9;
        flex-wrap: wrap;
        gap: 20px;
    }
    .post-navigation .nav-link {
        font-family: var(--font-caption);
        font-size: 0.85rem;
        color: var(--navy);
        text-decoration: none;
        transition: color 0.3s ease;
        max-width: 45%;
    }
    .post-navigation .nav-link:hover {
        color: var(--gold);
    }
    .post-navigation .nav-link .nav-arrow {
        color: var(--gold);
    }
    .post-navigation .nav-link .nav-title {
        display: block;
        font-family: var(--font-heading);
        font-weight: 600;
        margin-top: 3px;
    }

    /* Related Posts */
    .related-posts {
        margin-top: 50px;
        padding-top: 40px;
        border-top: 1px solid #ded7c9;
    }
    .related-posts .related-title {
        font-family: var(--font-heading);
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 25px;
        text-align: center;
    }
    .related-posts .related-title .ornament {
        color: var(--gold);
        font-size: 0.6rem;
        letter-spacing: 4px;
        display: block;
    }
    .related-card {
        background: white;
        border: 1px solid #ded7c9;
        transition: all 0.3s ease;
        height: 100%;
        overflow: hidden;
    }
    .related-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .related-card .related-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        background: var(--parchment);
    }
    .related-card .related-img-placeholder {
        width: 100%;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--parchment);
        font-size: 2.5rem;
        color: var(--gold);
        opacity: 0.3;
    }
    .related-card .related-body {
        padding: 15px 20px;
    }
    .related-card .related-body h6 {
        font-family: var(--font-heading);
        font-size: 1rem;
        font-weight: 600;
        margin: 0 0 5px;
    }
    .related-card .related-body h6 a {
        color: var(--navy);
        text-decoration: none;
    }
    .related-card .related-body h6 a:hover {
        color: var(--gold);
    }
    .related-card .related-body small {
        font-family: var(--font-caption);
        color: var(--earth);
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .single-news-content .post-body {
            font-size: 0.95rem;
        }
        .post-navigation .nav-link {
            max-width: 100%;
        }
        .post-navigation {
            flex-direction: column;
            align-items: stretch;
        }
        .social-share {
            justify-content: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Single News Hero -->
<section class="single-news-hero">
    <div class="container">
        <div class="hero-ornament">◆ ◇ ◆</div>
        <h1><?= esc($post['title']) ?></h1>
        <div class="post-meta">
            <span><i class="bi bi-calendar3"></i> <?= date('F d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
            <span><i class="bi bi-person"></i> <?= esc($post['author_name'] ?? 'Heritage Trust') ?></span>
            <span><i class="bi bi-eye"></i> <?= number_format($post['views'] ?? 0) ?> views</span>
            <?php if ($post['category_name']): ?>
            <span><span class="category-badge"><?= esc($post['category_name']) ?></span></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Single News Content -->
<section class="single-news-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <!-- Featured Image -->
                <?php if ($post['featured_image']): ?>
                <img src="<?= base_url($post['featured_image']) ?>" alt="<?= esc($post['title']) ?>" class="featured-image">
                <?php else: ?>
                <div class="featured-image-placeholder">
                    <i class="bi bi-newspaper"></i>
                </div>
                <?php endif; ?>

                <!-- Post Body -->
                <div class="post-body">
                    <?= $post['content'] ?>
                </div>

                <!-- Tags -->
                <?php if (!empty($tags)): ?>
                <div class="post-tags">
                    <span class="tag-label">Tags:</span>
                    <?php foreach ($tags as $tag): ?>
                    <a href="<?= base_url('news?tag=' . $tag['id']) ?>" class="tag"><?= esc($tag['name']) ?></a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Social Share -->
                <div class="social-share">
                    <span class="share-label">Share this article:</span>
                    <?php 
                    $url = urlencode(current_url());
                    $title = urlencode($post['title']);
                    ?>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $url ?>" target="_blank" class="share-btn facebook" title="Share on Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?= $title ?>&url=<?= $url ?>" target="_blank" class="share-btn twitter" title="Share on Twitter">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $url ?>" target="_blank" class="share-btn linkedin" title="Share on LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send?text=<?= $title ?>%20<?= $url ?>" target="_blank" class="share-btn whatsapp" title="Share on WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="mailto:?subject=<?= $title ?>&body=<?= $url ?>" class="share-btn email" title="Share via Email">
                        <i class="bi bi-envelope"></i>
                    </a>
                </div>

                <!-- Post Navigation -->
                <div class="post-navigation">
                    <?php if ($prevPost): ?>
                    <a href="<?= base_url('news/' . $prevPost['slug']) ?>" class="nav-link text-start">
                        <span class="nav-arrow">&larr; Previous</span>
                        <span class="nav-title"><?= esc($prevPost['title']) ?></span>
                    </a>
                    <?php else: ?>
                    <span></span>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('news') ?>" class="nav-link text-center" style="max-width: 100px;">
                        <span class="nav-arrow">◆</span>
                        <span class="nav-title" style="font-size: 0.7rem;">All News</span>
                    </a>
                    
                    <?php if ($nextPost): ?>
                    <a href="<?= base_url('news/' . $nextPost['slug']) ?>" class="nav-link text-end">
                        <span class="nav-arrow">Next &rarr;</span>
                        <span class="nav-title"><?= esc($nextPost['title']) ?></span>
                    </a>
                    <?php else: ?>
                    <span></span>
                    <?php endif; ?>
                </div>

                <!-- Related Posts -->
                <?php if (!empty($relatedPosts)): ?>
                <div class="related-posts">
                    <div class="related-title">
                        You Might Also Like
                        <span class="ornament">◆ ◇ ◆</span>
                    </div>
                    <div class="row">
                        <?php foreach ($relatedPosts as $related): ?>
                        <div class="col-md-4 mb-4" data-aos="fade-up">
                            <div class="related-card">
                                <?php if ($related['featured_image']): ?>
                                <img src="<?= base_url($related['featured_image']) ?>" alt="<?= esc($related['title']) ?>" class="related-img">
                                <?php else: ?>
                                <div class="related-img-placeholder">
                                    <i class="bi bi-newspaper"></i>
                                </div>
                                <?php endif; ?>
                                <div class="related-body">
                                    <h6><a href="<?= base_url('news/' . $related['slug']) ?>"><?= esc($related['title']) ?></a></h6>
                                    <small><?= date('M d, Y', strtotime($related['published_at'] ?? $related['created_at'])) ?></small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>