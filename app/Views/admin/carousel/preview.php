<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carousel Preview</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        .preview-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .carousel-item {
            height: 500px;
            background-size: cover;
            background-position: center;
        }
        .carousel-item .carousel-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            width: 80%;
            max-width: 800px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        .carousel-item .carousel-content h2 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .carousel-item .carousel-content p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }
        .carousel-item .carousel-content .btn {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 50px;
        }
        @media (max-width: 768px) {
            .carousel-item {
                height: 300px;
            }
            .carousel-item .carousel-content h2 {
                font-size: 1.8rem;
            }
            .carousel-item .carousel-content p {
                font-size: 1rem;
            }
        }
        .controls {
            margin-top: 20px;
            text-align: center;
        }
        .badge-slide {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 10;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="preview-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-eye me-2"></i>Carousel Preview</h2>
            <a href="<?= base_url('admin/carousel') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back to Management
            </a>
        </div>

        <?php if (empty($slides)): ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                No active slides found. <a href="<?= base_url('admin/carousel/create') ?>">Add your first slide</a>
            </div>
        <?php else: ?>
            <div id="carouselPreview" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <!-- Indicators -->
                <?php if (count($slides) > 1): ?>
                    <div class="carousel-indicators">
                        <?php foreach ($slides as $index => $slide): ?>
                            <button type="button" 
                                    data-bs-target="#carouselPreview" 
                                    data-bs-slide-to="<?= $index ?>" 
                                    class="<?= $index === 0 ? 'active' : '' ?>"
                                    aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                                    aria-label="Slide <?= $index + 1 ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Slides -->
                <div class="carousel-inner">
                    <?php foreach ($slides as $index => $slide): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" 
                             style="background-image: url('<?= base_url($slide['image']) ?>');">
                            <div class="carousel-content">
                                <h2><?= esc($slide['title']) ?></h2>
                                <?php if ($slide['subtitle']): ?>
                                    <p class="lead"><?= esc($slide['subtitle']) ?></p>
                                <?php endif; ?>
                                <?php if ($slide['description']): ?>
                                    <p><?= esc($slide['description']) ?></p>
                                <?php endif; ?>
                                <?php if ($slide['button_text'] && $slide['button_link']): ?>
                                    <a href="<?= base_url($slide['button_link']) ?>" 
                                       class="btn btn-primary btn-lg">
                                        <?= esc($slide['button_text']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <span class="badge-slide">Slide <?= $index + 1 ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Controls -->
                <?php if (count($slides) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselPreview" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselPreview" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                <?php endif; ?>
            </div>

            <!-- Slide Info -->
            <div class="controls">
                <div class="row mt-3">
                    <div class="col-md-6 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Slide Information</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Total Slides:</small>
                                        <span class="fw-bold"><?= count($slides) ?></span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Autoplay:</small>
                                        <span class="fw-bold">Enabled</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Transition:</small>
                                        <span class="fw-bold">Fade</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Interval:</small>
                                        <span class="fw-bold">5 seconds</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>