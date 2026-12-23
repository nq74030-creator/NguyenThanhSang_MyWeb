<h2>Quản lý danh mục</h2>
<p>Số lượng danh mục: <?= count($categories) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Slug</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= htmlspecialchars((string)$category->id) ?></td>
            <td><?= htmlspecialchars((string)$category->name) ?></td>
            <td><?= htmlspecialchars((string)$category->slug) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
