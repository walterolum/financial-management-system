<?php
$_pageTitle = 'Users';
$_currentPage = 'users';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-users-cog text-success me-2"></i>User Management</h4>
        <p class="text-muted mb-0">Add, edit, and control user access</p>
    </div>
    <a href="<?= url('/users/create') ?>" class="btn btn-success">
        <i class="fas fa-user-plus me-1"></i> Add User
    </a>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-list text-success me-2"></i>All Users (<?= count($users) ?>)</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>User</th>
                        <th>Username</th>
                        <th>Emp. #</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-center pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $index => $user): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                            <?php if (!empty($user['avatar'])): ?>
                                                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                                            <?php else: ?>
                                                <i class="fas fa-user text-success"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div class="ms-2">
                                            <span class="fw-semibold"><?= htmlspecialchars($user['full_name'] ?? '') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($user['username'] ?? '') ?></td>
                                <td class="text-muted"><?= htmlspecialchars($user['employee_number'] ?? '—') ?></td>
                                <td class="text-muted"><?= htmlspecialchars($user['email'] ?? '') ?></td>
                                <td>
                                    <?php
                                    $role = $user['role'] ?? 'attendant';
                                    $badgeClass = match($role) {
                                        'admin' => 'bg-danger',
                                        default => 'bg-success'
                                    };
                                    $roleLabel = $role === 'attendant' ? 'Sales Person' : ucfirst($role);
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($roleLabel) ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($user['is_active'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            <i class="fas fa-circle small me-1" style="font-size:6px;"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger">
                                            <i class="fas fa-circle small me-1" style="font-size:6px;"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?= !empty($user['last_login']) ? htmlspecialchars(date('d M Y H:i', strtotime($user['last_login']))) : 'Never' ?>
                                </td>
                                <td class="text-center pe-3">
                                    <a href="<?= url('/users/edit/' . (int)($user['id'] ?? 0)) ?>" class="btn btn-sm btn-outline-success" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if (($_SESSION['user_id'] ?? 0) != ($user['id'] ?? 0)): ?>
                                        <form method="POST" action="<?= url('/users/' . (int)($user['id'] ?? 0) . '/toggle-status') ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to deactivate this user?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate">
                                                <i class="fas fa-user-slash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                No users found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


