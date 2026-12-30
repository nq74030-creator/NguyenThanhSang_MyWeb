<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Quản lý danh mục</h1>
        <div class="text-secondary"><?= count($categories) ?> danh mục trong hệ thống</div>
    </div>
    <a href="index.php?page=category&action=create" class="btn btn-add">+ Thêm danh mục</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (($_GET["mess"] ?? "") === "deleted"): ?>
    <div class="alert alert-success">Xóa danh mục thành công.</div>
<?php elseif (($_GET["mess"] ?? "") === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa danh mục (có thể đang chứa sản phẩm).</div>
<?php endif; ?>

<div class="table-card table-responsive">
    <table class="table table-hover">
        <thead>
            <tr><th>ID</th><th>Tên danh mục</th><th>Slug</th><th>Mô tả</th><th>Trạng thái</th><th>Thao tác</th></tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category->id ?></td>
                <td class="fw-bold"><?= htmlspecialchars($category->name) ?></td>
                <td><?= htmlspecialchars($category->slug ?? "") ?></td>
                <td><?= htmlspecialchars($category->description ?? "") ?></td>
                <td>
                    <span class="badge <?= $category->status === 1 ? "" : "off" ?>"><?= $category->status === 1 ? "Hoạt động" : "Ngừng hoạt động" ?></span>
                </td>
                <td class="text-nowrap">
                    <a href="index.php?page=category&action=edit&id=<?= $category->id ?>" class="btn btn-outline-primary btn-sm">Sửa</a>
                    <form method="POST" action="index.php?page=category&action=delete" class="d-inline"
                          onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                        <input type="hidden" name="id" value="<?= $category->id ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
