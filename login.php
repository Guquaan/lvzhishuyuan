<?php 
include 'includes/header.php';
if ($_POST) {
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE username='$username'");
    $user = $res->fetch_assoc();
    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['realname'] = $user['realname'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>账号或密码错误</div>";
    }
}
?>
<h2>用户登录</h2>
<form method="post" class="card p-4">
    <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="用户名" required></div>
    <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="密码" required></div>
    <button type="submit" class="btn btn-primary">登录</button>
</form>
<?php include 'includes/footer.php'; ?>