<h2>Quản lý người dùng</h2>
<p>Số lượng người dùng: <?= count($users) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Vai trò</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars((string)$user->id) ?></td>
            <td><?= htmlspecialchars((string)$user->fullname) ?></td>
            <td><?= htmlspecialchars((string)$user->username) ?></td>
            <td><?= htmlspecialchars((string)$user->email) ?></td>
            <td><?= htmlspecialchars((string)$user->role) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
