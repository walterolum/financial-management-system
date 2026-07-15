<?php
/**
 * Edit Supplier View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $supplier (array)
 */

$pageTitle = 'Edit Supplier';
$currentPage = 'suppliers';
$_supplier = $supplier ?? [];
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('suppliers') ?>" class="breadcrumb-item">Suppliers</a>
            <span class="breadcrumb-item active">Edit Supplier</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-truck"></i> Edit Supplier</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('suppliers/' . (int)($_supplier['id'] ?? 0)) ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back to Supplier
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-truck"></i> Edit Supplier Information</h3>
    </div>
    <div class="card-body">
        <form action="<?= url('suppliers/update/' . (int)($_supplier['id'] ?? 0)) ?>" method="POST" id="supplierEditForm" novalidate>
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Supplier Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter supplier / company name" value="<?= htmlspecialchars($_supplier['name'] ?? old('name'), ENT_QUOTES, 'UTF-8') ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <div class="input-hint">e.g. +256 700 123 456</div>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+256 700 000 000" value="<?= htmlspecialchars($_supplier['phone'] ?? old('phone'), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="text-muted">(optional)</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="supplier@example.com" value="<?= htmlspecialchars($_supplier['email'] ?? old('email'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label for="contact_person" class="form-label">Contact Person <span class="text-muted">(optional)</span></label>
                    <input type="text" id="contact_person" name="company" class="form-control" placeholder="Primary contact person" value="<?= htmlspecialchars($_supplier['company'] ?? old('company'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="products_supplied" class="form-label">Products Supplied <span class="text-muted">(optional)</span></label>
                    <textarea id="products_supplied" name="notes" class="form-control" rows="3" placeholder="List of products this supplier provides..."><?= htmlspecialchars($_supplier['notes'] ?? old('notes'), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="address" class="form-label">Address <span class="text-muted">(optional)</span></label>
                    <textarea id="address" name="address" class="form-control" rows="3" placeholder="Physical address, district, region..."><?= htmlspecialchars($_supplier['address'] ?? old('address'), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= url('suppliers/' . (int)($_supplier['id'] ?? 0)) ?>" class="btn btn-light">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Supplier
                </button>
            </div>
        </form>
    </div>
</div>
