<?php
$_pageTitle = 'Create User';
$_currentPage = 'users';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-user-plus text-success me-2"></i>Add New User</h4>
        <p class="text-muted mb-0">Create a new system user account</p>
    </div>
    <a href="<?= url('/users') ?>" class="btn btn-outline-success btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Users
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="<?= url('/users/create') ?>" enctype="multipart/form-data">
                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-user text-success"></i>
                            </span>
                            <input type="text" class="form-control" id="full_name" name="full_name" required
                                   placeholder="Enter full name"
                                   value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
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
                                   placeholder="Enter username"
                                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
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
                                   placeholder="e.g., EMP-001"
                                   value="<?= htmlspecialchars($_POST['employee_number'] ?? '') ?>">
                        </div>
                        <small class="text-muted">Unique identifier for the sales person (optional)</small>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-envelope text-success"></i>
                            </span>
                            <input type="email" class="form-control" id="email" name="email" required
                                   placeholder="Enter email address"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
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
                                   placeholder="Enter phone number"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                        <i class="fas fa-lock text-success"></i>
                                    </span>
                                    <input type="password" class="form-control" id="password" name="password" required
                                           placeholder="Enter password" minlength="6">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                        <i class="fas fa-lock text-success"></i>
                                    </span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                                           placeholder="Confirm password" minlength="6">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="mb-4">
                        <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-success bg-opacity-10 border-success border-opacity-25">
                                <i class="fas fa-user-tag text-success"></i>
                            </span>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin — Full system access</option>
                                <option value="attendant" <?= ($_POST['role'] ?? '') === 'attendant' ? 'selected' : '' ?>>Sales Person — POS and sales only</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Create User
                        </button>
                        <a href="<?= url('/users') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Side Info -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body">
                <h6 class="fw-bold text-success mb-3"><i class="fas fa-info-circle me-2"></i>User Roles</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <span class="badge bg-danger me-2">Admin</span>
                        <small class="text-muted d-block">Full access to all features: products, sales, finances, reports, settings, and user management.</small>
                    </li>
                    <li class="mb-2">
                        <span class="badge bg-success me-2">Sales Person</span>
                        <small class="text-muted d-block">Can process sales at the POS, view products, and manage customers. Cannot access finances, settings, or user management.</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>


