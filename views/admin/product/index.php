<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý sản phẩm</h2>
    <a href="index.php?page=product&action=create" class="btn btn-primary">Thêm sản phẩm</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if (($_GET["mess"] ?? "") === "deleted"): ?>
    <div class="alert alert-success">Xóa sản phẩm thành công.</div>
<?php elseif (($_GET["mess"] ?? "") === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa sản phẩm.</div>
<?php endif; ?>

<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr><th>ID</th><th>SKU</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Thương hiệu</th><th>Giá</th><th>SL</th><th>Trạng thái</th><th>Thao tác</th></tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product->id ?></td>
            <td><?= htmlspecialchars($product->sku ?? "") ?></td>
            <td><?= htmlspecialchars($product->name) ?></td>
            <td><?= htmlspecialchars($categoryNames[$product->categoryId] ?? "") ?></td>
            <td><?= htmlspecialchars($brandNames[$product->brandId] ?? "") ?></td>
            <td><?= number_format($product->price, 0, ",", ".") ?> đ</td>
            <td><?= $product->quantity ?></td>
            <td><?= $product->status === 1 ? "Hoạt động" : "Ngừng" ?></td>
            <td class="text-nowrap">
                <a href="index.php?page=product&action=edit&id=<?= $product->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                <form method="POST" action="index.php?page=product&action=delete" class="d-inline"
                      onsubmit="return confirm('Bạn có muốn xóa sản phẩm này?')">
                    <input type="hidden" name="id" value="<?= $product->id ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
