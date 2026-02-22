<?php 
$page_title = 'Add Category';
?>

<div class="page-header">
    <h1>Add Category</h1>
    <p>Create a new category</p>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?php echo ADMIN_URL; ?>/categories/store" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Category Name *</label>
                <input type="text" id="name" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Category
                </button>
                <a href="<?php echo ADMIN_URL; ?>/categories" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
