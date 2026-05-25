<?php 
include '../includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='alert alert-danger'>无权限访问</div>");
}
?>

<h2>👥 用户管理</h2>

<table class="table table-striped">
    <thead class="table-primary">
        <tr>
            <th>ID</th><th>用户名</th><th>真实姓名</th><th>角色</th><th>注册时间</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
    while($user = $result->fetch_assoc()):
    ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['realname']) ?></td>
            <td><span class="badge <?= $user['role']=='admin'?'bg-danger':'bg-info' ?>"><?= $user['role'] ?></span></td>
            <td><?= $user['created_at'] ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>