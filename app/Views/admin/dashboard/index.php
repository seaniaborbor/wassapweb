<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<!-- Page specific CSS -->
<style>
/* Dashboard specific styles */
.stats-card {
    transition: transform 0.3s ease;
}
.stats-card:hover {
    transform: translateY(-5px);
}
.chart-container {
    position: relative;
    height: 250px;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Welcome Banner -->
<div class="row mb-4" data-aos="fade-up">
    <div class="col-12">
        <div class="card" style="background: var(--parchment); border-left: 4px solid var(--antique-gold);">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 style="font-family: var(--font-heading); color: var(--oxford-blue);">
                            <span class="ornament" style="color: var(--antique-gold);">◆</span>
                            Welcome to Heritage Trust
                        </h2>
                        <p style="font-family: var(--font-caption); color: var(--sepia); font-size: 1.1rem;">
                            Empowering communities through sustainable development since <?= date('Y') ?>
                        </p>
                        <div class="divider" style="text-align: left; justify-content: flex-start; margin: 10px 0;">
                            <span>━━━━━━━━━━━━</span>
                            <span style="color: var(--antique-gold); margin: 0 10px;">◆</span>
                            <span>━━━━━━━━━━━━</span>
                        </div>
                        <p style="font-size: 0.9rem; color: var(--charcoal);">
                            <i class="bi bi-clock-history me-2" style="color: var(--antique-gold);"></i>
                            Welcome back, <?= session()->get('userName') ?? 'Administrator' ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div style="font-size: 4rem; opacity: 0.1; font-family: var(--font-heading); color: var(--oxford-blue);">
                            ♔
                        </div>
                        <div class="divider" style="justify-content: flex-end;">
                            <span style="font-family: var(--font-caption); font-size: 0.7rem; color: var(--sepia);">
                                <?= date('F d, Y') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-label">Total Members</div>
                    <div class="stats-number"><?= number_format($total_members ?? 0) ?></div>
                    <div class="stats-ornament">─ ⬩ ─</div>
                    <small style="font-family: var(--font-caption); color: var(--sepia);">
                        <i class="bi bi-person-check me-1"></i> <?= number_format($active_members ?? 0) ?> active
                    </small>
                </div>
                <div class="stats-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200">
        <div class="stats-card" style="border-top-color: var(--forest-green);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-label">Total Donations</div>
                    <div class="stats-number"><?= number_format($total_donations ?? 0) ?></div>
                    <div class="stats-ornament">─ ⬩ ─</div>
                    <small style="font-family: var(--font-caption); color: var(--sepia);">
                        <i class="bi bi-currency-dollar me-1"></i> <?= number_format($total_amount ?? 0, 2) ?>
                    </small>
                </div>
                <div class="stats-icon">
                    <i class="bi bi-coin"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300">
        <div class="stats-card" style="border-top-color: var(--burgundy);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-label">Blog Posts</div>
                    <div class="stats-number"><?= number_format($total_posts ?? 0) ?></div>
                    <div class="stats-ornament">─ ⬩ ─</div>
                    <small style="font-family: var(--font-caption); color: var(--sepia);">
                        <i class="bi bi-file-earmark-text me-1"></i> Published
                    </small>
                </div>
                <div class="stats-icon">
                    <i class="bi bi-file-text"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-3" data-aos="fade-up" data-aos-delay="400">
        <div class="stats-card" style="border-top-color: var(--copper);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stats-label">Subscribers</div>
                    <div class="stats-number"><?= number_format($subscribers ?? 0) ?></div>
                    <div class="stats-ornament">─ ⬩ ─</div>
                    <small style="font-family: var(--font-caption); color: var(--sepia);">
                        <i class="bi bi-envelope me-1"></i> Newsletter
                    </small>
                </div>
                <div class="stats-icon">
                    <i class="bi bi-envelope-paper"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mb-4">
    <div class="col-xl-6 mb-3" data-aos="fade-right">
        <div class="card">
            <div class="card-header">
                <span class="ornament">◆</span> Visitor Analytics
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    Last 30 Days
                </small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-6 mb-3" data-aos="fade-left">
        <div class="card">
            <div class="card-header">
                <span class="ornament">◆</span> Monthly Donations
                <small style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.7rem; float: right;">
                    <?= date('Y') ?>
                </small>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="donationChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-xl-4 mb-3" data-aos="fade-right" data-aos-delay="100">
        <div class="card">
            <div class="card-header">
                <span class="ornament">◆</span> Recent Members
                <a href="<?= base_url('admin/members') ?>" class="btn btn-sm btn-secondary float-end">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_members)): ?>
                    <?php foreach ($recent_members as $member): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #d8cdbd !important;">
                            <div>
                                <strong style="font-family: var(--font-heading);"><?= esc($member['full_name']) ?></strong>
                                <br>
                                <small style="font-family: var(--font-caption); color: var(--sepia);">
                                    <?= esc($member['email']) ?>
                                </small>
                            </div>
                            <span class="badge badge-<?= $member['membership_status'] === 'active' ? 'success' : 'warning' ?>">
                                <?= ucfirst($member['membership_status']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent members</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 mb-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card">
            <div class="card-header">
                <span class="ornament">◆</span> Recent Donations
                <a href="<?= base_url('admin/donations') ?>" class="btn btn-sm btn-secondary float-end">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_donations)): ?>
                    <?php foreach ($recent_donations as $donation): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #d8cdbd !important;">
                            <div>
                                <strong style="font-family: var(--font-heading);"><?= esc($donation['donor_name']) ?></strong>
                                <br>
                                <small style="font-family: var(--font-caption); color: var(--sepia);">
                                    <?= date('M d, Y', strtotime($donation['created_at'])) ?>
                                </small>
                            </div>
                            <div>
                                <span style="font-family: var(--font-heading); color: var(--forest-green); font-weight: 600;">
                                    $<?= number_format($donation['amount'], 2) ?>
                                </span>
                                <span class="badge badge-<?= $donation['verification_status'] === 'verified' ? 'success' : 'warning' ?> ms-1">
                                    <?= ucfirst($donation['verification_status']) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent donations</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 mb-3" data-aos="fade-left" data-aos-delay="300">
        <div class="card">
            <div class="card-header">
                <span class="ornament">◆</span> Recent Messages
                <a href="<?= base_url('admin/contacts') ?>" class="btn btn-sm btn-secondary float-end">View All</a>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_contacts)): ?>
                    <?php foreach ($recent_contacts as $contact): ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #d8cdbd !important;">
                            <div>
                                <strong style="font-family: var(--font-heading);"><?= esc($contact['name']) ?></strong>
                                <br>
                                <small style="font-family: var(--font-caption); color: var(--sepia);">
                                    <?= esc(substr($contact['subject'], 0, 30)) ?>...
                                </small>
                            </div>
                            <span class="badge badge-<?= $contact['status'] === 'unread' ? 'danger' : 'info' ?>">
                                <?= ucfirst($contact['status']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No recent messages</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Trust Elements -->
<div class="row mt-3" data-aos="fade-up">
    <div class="col-12">
        <div class="card" style="border-color: var(--antique-gold); background: var(--parchment);">
            <div class="card-body text-center py-4">
                <div class="divider">◆ ◇ ◆</div>
                <h5 style="font-family: var(--font-heading); color: var(--oxford-blue);">
                    <i class="bi bi-shield-check me-2" style="color: var(--antique-gold);"></i>
                    Heritage Trust — Established <?= date('Y') ?>
                </h5>
                <p style="font-family: var(--font-caption); color: var(--sepia); font-size: 0.9rem;">
                    Committed to transparency, accountability, and sustainable development
                </p>
                <div class="d-flex justify-content-center gap-4 flex-wrap mt-3">
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> Verified NGO</span>
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> Annual Reports</span>
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> Impact Measured</span>
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> Global Partners</span>
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> <?= $total_members ?? 0 ?> Members</span>
                    <span><i class="bi bi-check-circle" style="color: var(--forest-green);"></i> $<?= number_format($total_amount ?? 0, 0) ?> Donations</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Page specific JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Visitor Chart
    const ctx1 = document.getElementById('visitorChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: <?= json_encode($visitor_labels ?? array_fill(0, 30, '')) ?>,
                datasets: [{
                    label: 'Visitors',
                    data: <?= json_encode($visitor_data ?? array_fill(0, 30, 0)) ?>,
                    borderColor: '#243447',
                    backgroundColor: 'rgba(36, 52, 71, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#B08D57',
                    pointBorderColor: '#243447',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            font: {
                                family: 'Inter'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Source Sans Pro',
                                size: 10
                            },
                            maxTicksLimit: 15
                        }
                    }
                }
            }
        });
    }

    // Donation Chart
    const ctx2 = document.getElementById('donationChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: <?= json_encode($donation_labels ?? array_fill(0, 12, '')) ?>,
                datasets: [{
                    label: 'Donations ($)',
                    data: <?= json_encode($donation_data ?? array_fill(0, 12, 0)) ?>,
                    backgroundColor: 'rgba(176, 141, 87, 0.7)',
                    borderColor: '#B08D57',
                    borderWidth: 1,
                    borderRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            font: {
                                family: 'Inter'
                            },
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Source Sans Pro',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
<?= $this->endSection() ?>