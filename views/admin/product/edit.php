<h2>Sửa sản phẩm</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=update">
    <input type="hidden" name="id" value="<?= $product->id ?>">
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" required maxlength="200" name="name" class="form-control" value="<?= htmlspecialchars((string)($product->name)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select name="category_id" class="form-select">
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $item): ?>
                <option value="<?= $item->id ?>" <?= $product->categoryId === $item->id ? "selected" : "" ?>><?= htmlspecialchars($item->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Thương hiệu</label>
        <select name="brand_id" class="form-select">
            <option value="">-- Không có --</option>
            <?php foreach ($brands as $item): ?>
                <option value="<?= $item->id ?>" <?= $product->brandId === $item->id ? "selected" : "" ?>><?= htmlspecialchars($item->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">SKU</label>
        <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars((string)($product->sku)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars((string)($product->slug)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Giá bán</label>
        <input type="number" min="0" step="any" required name="price" class="form-control" value="<?= htmlspecialchars((string)($product->price)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Giá khuyến mãi (có thể để trống)</label>
        <input type="number" min="0" step="any" name="sale_price" class="form-control" value="<?= htmlspecialchars((string)($product->salePrice)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Số lượng</label>
        <input type="number" min="0" step="1" required name="quantity" class="form-control" value="<?= htmlspecialchars((string)($product->quantity)) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product->description ?? "") ?></textarea>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" <?= $product->isFeatured ? "checked" : "" ?>>
        <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1">Hoạt động</option>
            <option value="0" <?= $product->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
</form>
