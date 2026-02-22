<?php 
$page_title = 'Edit Category';
?>

<div class="page-header">
    <h1>Edit Category</h1>
    <p>Update category information</p>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?php echo ADMIN_URL; ?>/categories/update/<?php echo $category['id']; ?>" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Category Name *</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo sanitize($category['name']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?php echo sanitize($category['description']); ?></textarea>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Category
                </button>
                <a href="<?php echo ADMIN_URL; ?>/categories" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
