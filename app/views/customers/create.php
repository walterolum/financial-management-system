<?php
/**
 * Add Customer View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   (none beyond layout defaults)
 */

$pageTitle = 'Add Customer';
$currentPage = 'customers';
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('customers') ?>" class="breadcrumb-item">Customers</a>
            <span class="breadcrumb-item active">Add Customer</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-user-plus"></i> Add Customer</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('customers') ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back to Customers
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-plus"></i> New Customer Information</h3>
    </div>
    <div class="card-body">
        <form action="<?= url('customers/store') ?>" method="POST" id="customerForm" novalidate>
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter customer full name" value="<?= htmlspecialchars(old('name'), ENT_QUOTES, 'UTF-8') ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <div class="input-hint">e.g. +256 700 123 456</div>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+256 700 000 000" value="<?= htmlspecialchars(old('phone'), ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="text-muted">(optional)</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="customer@example.com" value="<?= htmlspecialchars(old('email'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label for="address" class="form-label">Address <span class="text-muted">(optional)</span></label>
                    <textarea id="address" name="address" class="form-control" rows="3" placeholder="Physical address, district, region..."><?= htmlspecialchars(old('address'), ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Notes <span class="text-muted">(optional)</span></label>
                <textarea id="notes" name="notes" class="form-control" rows="2" placeholder="Any additional notes about this customer..."><?= htmlspecialchars(old('notes'), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-actions">
                <a href="<?= url('customers') ?>" class="btn btn-light">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Customer
                </button>
            </div>
        </form>
    </div>
</div>
