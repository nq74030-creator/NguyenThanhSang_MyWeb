<?php
$current = $_GET["page"] ?? "dashboard";
$menu = [
    "dashboard" => "Tổng quan",
    "category" => "Danh mục",
    "brand" => "Thương hiệu",
    "product" => "Sản phẩm",
    "user" => "Người dùng",
];
?>
<div class="menu-title">QUẢN LÝ CỬA HÀNG</div>
<nav>
    <?php foreach ($menu as $page => $label): ?>
        <a href="index.php?page=<?= $page ?>" class="<?= $current === $page ? "active" : "" ?>"><?= $label ?></a>
    <?php endforeach; ?>
</nav>
