<?php
/**
 * Supplier List View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $suppliers (array), $currentPage (int), $totalPages (int),
 *   $totalSuppliers (int), $search (string)
 */

$pageTitle = 'Suppliers';
$currentPage = 'suppliers';
$_search = $search ?? '';
$_totalSuppliers = $totalSuppliers ?? 0;
$_suppliers = $suppliers ?? [];
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <span class="breadcrumb-item active">Suppliers</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-truck"></i> Suppliers</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('suppliers/create') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Supplier
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">
            <h3 class="card-title">Supplier List</h3>
        </div>
        <div class="card-header-right">
            <form action="<?= url('suppliers') ?>" method="GET" class="search-form-inline">
                <div class="input-icon-wrapper">
                    <i class="fas fa-search input-icon"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search suppliers..." value="<?= htmlspecialchars($_search, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <?php if ($_search): ?>
                    <a href="<?= url('suppliers') ?>" class="btn btn-sm btn-light"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($_suppliers)): ?>
            <div class="empty-state">
                <i class="fas fa-truck"></i>
                <h4>No suppliers found</h4>
                <p>Get started by adding your first supplier.</p>
                <a href="<?= url('suppliers/create') ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Supplier
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Products Supplied</th>
                            <th>Outstanding Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_suppliers as $_sup): ?>
                            <?php $_balance = (float)($_sup['balance'] ?? 0); ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-cell-avatar" style="background-color:#17a2b8;">
                                            <?= htmlspecialchars(strtoupper(substr($_sup['name'] ?? 'S', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <a href="<?= url('suppliers/' . (int)$_sup['id']) ?>" class="user-cell-name">
                                            <?= htmlspecialchars($_sup['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($_sup['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($_sup['email'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php
                                    $_productsSupplied = trim($_sup['products_supplied'] ?? $_sup['company'] ?? '');
                                    echo htmlspecialchars($_productsSupplied !== '' ? $_productsSupplied : '-', ENT_QUOTES, 'UTF-8');
                                    ?>
                                </td>
                                <td>
                                    <?php if ($_balance > 0): ?>
                                        <span class="badge badge-danger">
                                            <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <?= htmlspecialchars(Helper::formatMoney(0), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= url('suppliers/' . (int)$_sup['id']) ?>" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= url('suppliers/edit/' . (int)$_sup['id']) ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($_balance <= 0): ?>
                                            <form action="<?= url('suppliers/delete/' . (int)$_sup['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to deactivate this supplier?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Deactivate">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing page <?= (int)$currentPage ?> of <?= (int)$totalPages ?> (<?= (int)$_totalSuppliers ?> total)
                    </div>
                    <nav class="pagination" aria-label="Page navigation">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= url('suppliers?page=' . ($currentPage - 1) . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php
                        $_startPage = max(1, $currentPage - 2);
                        $_endPage = min($totalPages, $currentPage + 2);
                        if ($_startPage > 1): ?>
                            <a href="<?= url('suppliers?page=1' . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">1</a>
                            <?php if ($_startPage > 2): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($_p = $_startPage; $_p <= $_endPage; $_p++): ?>
                            <a href="<?= url('suppliers?page=' . $_p . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link <?= $_p === $currentPage ? 'active' : '' ?>">
                                <?= (int)$_p ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($_endPage < $totalPages): ?>
                            <?php if ($_endPage < $totalPages - 1): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                            <a href="<?= url('suppliers?page=' . $totalPages . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link"><?= (int)$totalPages ?></a>
                        <?php endif; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('suppliers?page=' . ($currentPage + 1) . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
