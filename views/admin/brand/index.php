<h2>Quản lý thương hiệu</h2>
<p>Số lượng thương hiệu: <?= count($brands) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($brands as $brand): ?>
        <tr>
            <td><?= htmlspecialchars((string)$brand->id) ?></td>
            <td><?= htmlspecialchars((string)$brand->name) ?></td>
            <td><?= htmlspecialchars((string)$brand->slug) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
