<?php
$_pageTitle = 'Notifications';
$_currentPage = 'notifications';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-bell text-success me-2"></i>Notifications</h4>
        <p class="text-muted mb-0">Stay updated with system alerts and activities</p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="<?= url('/notifications/mark-all-read') ?>" class="d-inline">
            <button type="submit" class="btn btn-outline-success btn-sm">
                <i class="fas fa-check-double me-1"></i> Mark All Read
            </button>
        </form>
    </div>
</div>

<!-- Notifications List -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($notifications)): ?>
            <?php foreach ($notifications as $notification): ?>
                <?php $isRead = !empty($notification['is_read']); ?>
                <div class="border-bottom px-4 py-3 <?= $isRead ? 'bg-white' : 'bg-success bg-opacity-5' ?>"
                     style="transition: background 0.2s;">
                    <div class="d-flex align-items-start">
                        <!-- Icon -->
                        <div class="flex-shrink-0 mt-1">
                            <?php
                            $type = $notification['type'] ?? 'info';
                            $iconMap = [
                                'sale' => ['icon' => 'fa-cart-plus', 'color' => 'success'],
                                'purchase' => ['icon' => 'fa-shopping-bag', 'color' => 'primary'],
                                'stock' => ['icon' => 'fa-boxes-stacked', 'color' => 'warning'],
                                'low_stock' => ['icon' => 'fa-exclamation-triangle', 'color' => 'danger'],
                                'payment' => ['icon' => 'fa-money-bill-wave', 'color' => 'success'],
                                'debt' => ['icon' => 'fa-user-clock', 'color' => 'warning'],
                                'user' => ['icon' => 'fa-user-circle', 'color' => 'info'],
                                'system' => ['icon' => 'fa-cog', 'color' => 'secondary'],
                                'backup' => ['icon' => 'fa-database', 'color' => 'primary'],
                            ];
                            $iconInfo = $iconMap[$type] ?? ['icon' => 'fa-bell', 'color' => 'success'];
                            ?>
                            <div class="bg-<?= $iconInfo['color'] ?> bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                <i class="fas <?= $iconInfo['icon'] ?> text-<?= $iconInfo['color'] ?>"></i>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1 <?= $isRead ? '' : 'text-success' ?>">
                                        <?= htmlspecialchars($notification['title'] ?? '') ?>
                                        <?php if (!$isRead): ?>
                                            <span class="badge bg-success rounded-pill ms-1" style="font-size:6px;vertical-align:middle;">NEW</span>
                                        <?php endif; ?>
                                    </h6>
                                    <p class="text-muted mb-1 small">
                                        <?= htmlspecialchars($notification['message'] ?? '') ?>
                                    </p>
                                </div>
                                <div class="text-end ms-3">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        <?= htmlspecialchars($notification['time'] ?? $notification['created_at'] ?? '') ?>
                                    </small>
                                </div>
                            </div>
                            <?php if (!empty($notification['link'])): ?>
                                <a href="<?= htmlspecialchars($notification['link']) ?>" class="small text-success text-decoration-none fw-semibold">
                                    <i class="fas fa-arrow-right me-1"></i> View Details
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Mark Read Button -->
                        <?php if (!$isRead): ?>
                            <div class="flex-shrink-0 ms-2">
                                <form method="POST" action="<?= url('/notifications/mark-read/' . (int)($notification['id'] ?? 0)) ?>" class="d-inline">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Read">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-bell-slash text-success fa-2x"></i>
                </div>
                <h5 class="fw-bold">No Notifications</h5>
                <p class="text-muted">You're all caught up! No new notifications to display.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


