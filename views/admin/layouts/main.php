<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "MyShop Admin" ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require __DIR__ . "/header.php"; ?>
    <div class="admin-body">
        <aside class="admin-sidebar">
            <?php require __DIR__ . "/sidebar.php"; ?>
        </aside>
        <main class="admin-main">
            <?= $content ?? "" ?>
        </main>
    </div>
    <?php require __DIR__ . "/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
