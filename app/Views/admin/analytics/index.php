<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .stat-card {
        background: var(--ivory);
        border: 1px solid #d8cdbd;
        padding: 20px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
    }
    .stat-card .stat-number {
        font-family: var(--font-heading);
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--oxford-blue);
    }
    .stat-card .stat-label {
        font-family: var(--font-caption);
        color: var(--sepia);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .stat-card .stat-icon {
        font-size: 2rem;
        color: var(--antique-gold);
        opacity: 0.3;
        margin-bottom: 10px;
    }
    .stat-card.primary { border-top: 4px solid var(--oxford-blue); }
    .stat-card.success { border-top: 4px solid var(--forest-green); }
    .stat-card.warning { border-top: 4px solid var(--antique-gold); }
    .stat-card.danger { border-top: 4px solid var(--burgundy); }
    .stat-card.info { border-top: 4px solid var(--copper); }
    
    .chart-container {
        position: relative;
        height: 250px;
    }
    .real-time-badge {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-bar-chart me-2"></i>Analytics Dashboard
    </h1>
    <div>
        <a href="<?= base_url('admin/analytics/export') ?>" class="btn btn-success me-2">
            <i class="bi bi-download me-1"></i>Export CSV
        </a>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#clearModal">
            <i class="bi bi-eraser me-1"></i>Clear Data
        </button>
    </div>
</div>

<!-- Real-time Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="bi bi-eye"></i></div>
            <div class="stat-number" id="realTimeVisitors"><?= $real_time ?? 0 ?></div>
            <div class="stat-label">Real-time Visitors</div>
            <small class="text-muted"><span class="real-time-badge">●</span> Live</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-number"><?= number_format($today_visitors ?? 0) ?></div>
            <div class="stat-label">Today's Visitors</div>
            <small class="text-muted"><?= number_format($unique_today ?? 0) ?> unique</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <div class="stat-number"><?= number_format($stats['total_views'] ?? 0) ?></div>
            <div class="stat-label">Total Page Views</div>
            <small class="text-muted">Last 30 days</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="stat-icon"><i class="bi bi-person-check"></i></div>
            <div class="stat-number"><?= number_format($stats['unique_visitors'] ?? 0) ?></div>
            <div class="stat-label">Unique Visitors</div>
            <small class="text-muted">Last 30 days</small>
        </div>
    </div>
</div>

<!-- Daily Visitors Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Daily Visitors
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Last 30 Days
                </small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="dailyVisitorsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hourly Traffic -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Hourly Traffic
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Today
                </small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="hourlyTrafficChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Device Breakdown
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Last 30 Days
                </small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="deviceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Pages & Referrers -->
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Top Pages
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Last 30 Days
                </small>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['top_pages'])): ?>
                    <?php foreach ($stats['top_pages'] as $page): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #d8cdbd !important;">
                            <div>
                                <strong><?= esc($page['page_url']) ?></strong>
                                <br>
                                <small class="text-muted"><?= number_format($page['views']) ?> views</small>
                            </div>
                            <span class="badge bg-primary"><?= number_format($page['views']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Top Referrers
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Last 30 Days
                </small>
            </div>
            <div class="card-body">
                <?php if (!empty($stats['referrers'])): ?>
                    <?php foreach ($stats['referrers'] as $referrer): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #d8cdbd !important;">
                            <div>
                                <strong><?= esc($referrer['referrer']) ?></strong>
                                <br>
                                <small class="text-muted"><?= number_format($referrer['count']) ?> visits</small>
                            </div>
                            <span class="badge bg-info"><?= number_format($referrer['count']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No data available</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Bounce Rate & Duration -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Bounce Rate
            </div>
            <div class="card-body text-center">
                <div style="font-family: var(--font-heading); font-size: 4rem; color: var(--oxford-blue);">
                    <?= $bounce_rate['bounce_rate'] ?? 0 ?>%
                </div>
                <p class="text-muted">
                    <?= number_format($bounce_rate['bounce_sessions'] ?? 0) ?> out of <?= number_format($bounce_rate['total_sessions'] ?? 0) ?> sessions
                </p>
                <div class="progress" style="height: 10px; border-radius: 0;">
                    <div class="progress-bar" role="progressbar" 
                         style="width: <?= $bounce_rate['bounce_rate'] ?? 0 ?>%; background: var(--burgundy);"
                         aria-valuenow="<?= $bounce_rate['bounce_rate'] ?? 0 ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <span class="ornament">◆</span> Average Visit Duration
            </div>
            <div class="card-body text-center">
                <div style="font-family: var(--font-heading); font-size: 4rem; color: var(--oxford-blue);">
                    <?= $duration['avg_duration_formatted'] ?? '0s' ?>
                </div>
                <p class="text-muted">Average time spent on site</p>
                <div class="divider">◆ ◇ ◆</div>
                <small class="text-muted">Based on <?= count($duration['sessions'] ?? []) ?> sessions with multiple page views</small>
            </div>
        </div>
    </div>
</div>

<!-- Clear Data Modal -->
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Clear Analytics Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/analytics/clear') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Warning: This will permanently delete analytics data.
                    </p>
                    <div class="mb-3">
                        <label for="days" class="form-label">Delete records older than (days)</label>
                        <input type="number" class="form-control" id="days" name="days" value="90" min="1" max="365">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="confirm" name="confirm" value="1" required>
                        <label class="form-check-label" for="confirm">
                            I understand and want to delete this data
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="clearButton" disabled>
                        <i class="bi bi-eraser me-1"></i>Clear Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Enable clear button only when checkbox is checked
    $('#confirm').on('change', function() {
        $('#clearButton').prop('disabled', !this.checked);
    });

    // Daily Visitors Chart
    const ctx1 = document.getElementById('dailyVisitorsChart');
    if (ctx1) {
        const dailyData = <?= json_encode($stats['daily'] ?? []) ?>;
        const labels = dailyData.map(item => item.date);
        const visitorData = dailyData.map(item => item.unique_visitors);
        const viewsData = dailyData.map(item => item.page_views);

        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Unique Visitors',
                        data: visitorData,
                        borderColor: '#243447',
                        backgroundColor: 'rgba(36, 52, 71, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#B08D57',
                        borderWidth: 2
                    },
                    {
                        label: 'Page Views',
                        data: viewsData,
                        borderColor: '#6A2E2E',
                        backgroundColor: 'rgba(106, 46, 46, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#A97142',
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { family: 'Inter' }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { font: { family: 'Inter' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { 
                            font: { family: 'Source Sans Pro', size: 10 },
                            maxTicksLimit: 15
                        }
                    }
                }
            }
        });
    }

    // Hourly Traffic Chart
    const ctx2 = document.getElementById('hourlyTrafficChart');
    if (ctx2) {
        const hourlyData = <?= json_encode($hourly_traffic ?? []) ?>;
        const labels = hourlyData.map(item => item.hour + ':00');
        const data = hourlyData.map(item => item.views);

        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Page Views',
                    data: data,
                    backgroundColor: 'rgba(176, 141, 87, 0.7)',
                    borderColor: '#B08D57',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { font: { family: 'Inter' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { 
                            font: { family: 'Source Sans Pro', size: 9 },
                            maxTicksLimit: 12
                        }
                    }
                }
            }
        });
    }

    // Device Chart
    const ctx3 = document.getElementById('deviceChart');
    if (ctx3) {
        const deviceData = <?= json_encode($stats['devices'] ?? []) ?>;
        const labels = deviceData.map(item => item.device_type.charAt(0).toUpperCase() + item.device_type.slice(1));
        const data = deviceData.map(item => item.count);
        const colors = {
            'desktop': '#243447',
            'mobile': '#2F5D50',
            'tablet': '#B08D57',
            'robot': '#6A2E2E'
        };
        const backgroundColors = deviceData.map(item => colors[item.device_type] || '#6c757d');

        new Chart(ctx3, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors,
                    borderWidth: 2,
                    borderColor: '#FAF7F0'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Inter' },
                            padding: 15
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }

    // Real-time updates
    function updateRealTime() {
        $.ajax({
            url: '<?= base_url('admin/analytics/real-time') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#realTimeVisitors').text(response.visitors);
                }
            }
        });
    }

    // Update every 30 seconds
    setInterval(updateRealTime, 30000);
});
</script>
<?= $this->endSection() ?>