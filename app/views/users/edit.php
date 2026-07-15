<?php
$_pageTitle = 'Edit User';
$_currentPage = 'users';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-user-edit text-success me-2"></i>Edit User</h4>
        <p class="text-muted mb-0">Update user information for <?= htmlspecialchars($user['full_name'] ?? '') ?></p>
    </div>
    <a href="<?= url('/users') ?>" class="btn btn-outline-success btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- User Info Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0"><i class="fas fa-user text-success me-2"></i>User Information</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= url('/users/edit/' . (int)($user['id'] ?? 0)) ?>" enctype="multipart/form-data">
                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-user text-success"></i>
                            </span>
                            <input type="text" class="form-control" id="full_name" name="full_name" required
                                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-at text-success"></i>
                            </span>
                            <input type="text" class="form-control" id="username" name="username" required
                                   value="<?= htmlspecialchars($user['username'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Employee Number -->
                    <div class="mb-3">
                        <label for="employee_number" class="form-label fw-semibold">Employee Number <small class="text-muted">(Optional)</small></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-id-badge text-success"></i>
                            </span>
                            <input type="text" class="form-control" id="employee_number" name="employee_number"
                                   value="<?= htmlspecialchars($user['employee_number'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-envelope text-success"></i>
                            </span>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-phone text-success"></i>
                            </span>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-user-tag text-success"></i>
                            </span>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin — Full system access</option>
                                <option value="attendant" <?= ($user['role'] ?? '') === 'attendant' ? 'selected' : '' ?>>Sales Person — POS and sales only</option>
                            </select>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-toggle-on text-success"></i>
                            </span>
                            <select class="form-select" id="is_active" name="is_active">
                                <option value="1" <?= ($user['is_active'] ?? 1) ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= !($user['is_active'] ?? 1) ? 'selected' : '' ?>>Inactive (Disabled)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Update User
                        </button>
                        <a href="<?= url('/users') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Reset -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0 text-warning"><i class="fas fa-key me-2"></i>Reset Password</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= url('/users/reset-password/' . (int)($user['id'] ?? 0)) ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="new_password" class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-warning bg-opacity-10 border-warning border-opacity-25">
                                    <i class="fas fa-lock text-warning"></i>
                                </span>
                                <input type="password" class="form-control" id="new_password" name="new_password"
                                       required placeholder="Enter new password" minlength="6">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_new_password" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-warning bg-opacity-10 border-warning border-opacity-25">
                                    <i class="fas fa-lock text-warning"></i>
                                </span>
                                <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password"
                                       required placeholder="Confirm new password" minlength="6">
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-1"></i> Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Side Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <?php if (!empty($user['avatar'])): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="rounded-circle mb-3" width="80" height="80" style="object-fit:cover;">
                <?php else: ?>
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                        <i class="fas fa-user text-success fa-2x"></i>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['full_name'] ?? '') ?></h5>
                <p class="text-muted mb-2">@<?= htmlspecialchars($user['username'] ?? '') ?></p>
                <span class="badge bg-success mb-3"><?= htmlspecialchars(($user['role'] ?? '') === 'attendant' ? 'Sales Person' : ucfirst($user['role'] ?? '')) ?></span>
                <hr>
                <div class="text-start">
                    <p class="small mb-2"><i class="fas fa-envelope text-success me-2"></i><?= htmlspecialchars($user['email'] ?? '') ?></p>
                    <p class="small mb-2"><i class="fas fa-phone text-success me-2"></i><?= htmlspecialchars($user['phone'] ?? 'N/A') ?></p>
                    <p class="small mb-0"><i class="fas fa-clock text-success me-2"></i>Joined: <?= htmlspecialchars(date('d M Y', strtotime($user['created_at'] ?? 'now'))) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>


