<?php
$_pageTitle = 'My Profile';
$_currentPage = 'profile';
$_user = $user ?? [];
$_userInitials = strtoupper(substr($_user['full_name'] ?? 'U', 0, 1));
$_nameParts = explode(' ', $_user['full_name'] ?? '');
if (count($_nameParts) >= 2) {
    $_userInitials = strtoupper(substr($_nameParts[0], 0, 1) . substr(end($_nameParts), 0, 1));
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-user-circle text-success me-2"></i>My Profile</h4>
        <p class="text-muted mb-0">View and update your account information</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Profile Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:100px;height:100px;">
                    <?php if (!empty($_user['avatar'])): ?>
                        <img src="<?= htmlspecialchars($_user['avatar']) ?>" alt="Avatar" class="rounded-circle" width="100" height="100" style="object-fit:cover;">
                    <?php else: ?>
                        <span class="text-success fw-bold" style="font-size:2.5rem;"><?= htmlspecialchars($_userInitials) ?></span>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($_user['full_name'] ?? '') ?></h5>
                <p class="text-muted mb-2">@<?= htmlspecialchars($_user['username'] ?? '') ?></p>
                <?php
                $role = $_user['role'] ?? 'attendant';
                $badgeClass = $role === 'admin' ? 'bg-danger' : 'bg-success';
                $roleLabel = $role === 'attendant' ? 'Sales Person' : ucfirst($role);
                ?>
                <span class="badge <?= $badgeClass ?> mb-3"><?= htmlspecialchars($roleLabel) ?></span>
                <hr>
                <div class="text-start">
                    <p class="small mb-2"><i class="fas fa-envelope text-success me-2"></i><?= htmlspecialchars($_user['email'] ?? '') ?></p>
                    <p class="small mb-2"><i class="fas fa-phone text-success me-2"></i><?= htmlspecialchars($_user['phone'] ?? 'No phone added') ?></p>
                    <p class="small mb-2"><i class="fas fa-calendar text-success me-2"></i>Joined: <?= htmlspecialchars(date('d M Y', strtotime($_user['created_at'] ?? 'now'))) ?></p>
                    <p class="small mb-0"><i class="fas fa-clock text-success me-2"></i>Last login: <?= !empty($_user['last_login']) ? htmlspecialchars(date('d M Y H:i', strtotime($_user['last_login']))) : 'First login' ?></p>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body p-3">
                <h6 class="fw-bold text-muted mb-2"><i class="fas fa-shield-alt me-2"></i>Account Status</h6>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Status</span>
                    <?php if (!empty($_user['is_active'])): ?>
                        <span class="badge bg-success bg-opacity-10 text-success">Active</span>
                    <?php else: ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger">Disabled</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="small text-muted">Failed Login Attempts</span>
                    <span class="fw-semibold"><?= (int)($_user['failed_attempts'] ?? 0) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Edit Profile Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0"><i class="fas fa-edit text-success me-2"></i>Edit Profile</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= url('/profile') ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" required
                                   value="<?= htmlspecialchars($_user['full_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required
                                   value="<?= htmlspecialchars($_user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control" name="phone"
                                   value="<?= htmlspecialchars($_user['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control" disabled
                                   value="<?= htmlspecialchars($_user['username'] ?? '') ?>">
                            <small class="text-muted">Username cannot be changed</small>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-muted mb-3"><i class="fas fa-lock me-2"></i>Change Password <small class="text-muted fw-normal">(leave blank to keep current)</small></h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" class="form-control" name="new_password" minlength="6"
                                   placeholder="Enter new password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" minlength="6"
                                   placeholder="Confirm new password">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Stats (for admin) -->
        <?php if ($role === 'admin'): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0"><i class="fas fa-chart-pie text-success me-2"></i>Your Activity Summary</h6>
            </div>
            <div class="card-body">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="p-3 rounded bg-success bg-opacity-10">
                            <div class="fw-bold text-success fs-4" id="profileSalesCount">—</div>
                            <div class="small text-muted">Sales Made</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded bg-primary bg-opacity-10">
                            <div class="fw-bold text-primary fs-4" id="profileTotalRevenue">—</div>
                            <div class="small text-muted">Total Revenue</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded bg-info bg-opacity-10">
                            <div class="fw-bold text-info fs-4" id="profileLastSale">—</div>
                            <div class="small text-muted">Last Sale</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
(function() {
    var pass1 = document.querySelector('input[name="new_password"]');
    var pass2 = document.querySelector('input[name="confirm_password"]');
    if (pass1 && pass2) {
        pass2.addEventListener('input', function() {
            if (this.value && this.value !== pass1.value) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    }
})();
</script>
