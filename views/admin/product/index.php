<h2>Quản lý sản phẩm</h2>
<p>Số lượng sản phẩm: <?= count($products) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>SKU</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars((string)$product->id) ?></td>
            <td><?= htmlspecialchars((string)$product->sku) ?></td>
            <td><?= htmlspecialchars((string)$product->name) ?></td>
            <td><?= number_format($product->price, 0, ",", ".") ?> đ</td>
            <td><?= htmlspecialchars((string)$product->quantity) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
