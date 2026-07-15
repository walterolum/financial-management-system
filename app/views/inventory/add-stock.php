<?php
$_pageTitle = 'Add Stock';
$_currentPage = 'inventory';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Add Stock</h1>
            <p class="page-subtitle">Add new stock to inventory</p>
        </div>
        <a href="<?= url('inventory') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Inventory
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= url('inventory/add-stock') ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="product_id">Product <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-control" required>
                            <option value="">Select Product</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= htmlspecialchars($product['id']) ?>" 
                                        data-stock="<?= $product['current_stock'] ?>"
                                        data-unit="<?= htmlspecialchars($product['unit']) ?>">
                                    <?= htmlspecialchars($product['name']) ?> (Current: <?= $product['current_stock'] ?> <?= htmlspecialchars($product['unit']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Current Stock</label>
                        <input type="text" id="current_stock_display" class="form-control" readonly placeholder="Select a product first">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantity">Quantity to Add <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="quantity" class="form-control" min="1" required placeholder="Enter quantity">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="unit_cost">Unit Cost <span class="text-danger">*</span></label>
                        <input type="number" name="unit_cost" id="unit_cost" class="form-control" step="0.01" min="0" required placeholder="Enter unit cost">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="supplier_id">Supplier</label>
                        <select name="supplier_id" id="supplier_id" class="form-control">
                            <option value="">Select Supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= htmlspecialchars($supplier['id']) ?>">
                                    <?= htmlspecialchars($supplier['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Enter any additional notes"></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Stock
                </button>
                <a href="<?= url('inventory') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('product_id').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var currentStock = selectedOption.getAttribute('data-stock');
    var unit = selectedOption.getAttribute('data-unit');
    
    if (currentStock !== null) {
        document.getElementById('current_stock_display').value = currentStock + ' ' + unit;
    } else {
        document.getElementById('current_stock_display').value = '';
    }
});
</script>


