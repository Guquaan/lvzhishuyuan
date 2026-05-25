<?php 
include 'includes/header.php';
if ($_POST) {
    $username = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $realname = $_POST['realname'];
    $sql = "INSERT INTO users (username, password, realname) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $pass, $realname);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>注册成功！请登录</div>";
    }
}
?>
<h2>用户注册</h2>
<form method="post" class="card p-4">
    <input type="text" name="username" class="form-control mb-3" placeholder="用户名" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="密码" required>
    <input type="text" name="realname" class="form-control mb-3" placeholder="真实姓名" required>
    <button type="submit" class="btn btn-primary">注册</button>
</form>
<?php include 'includes/footer.php'; ?>