<?php 
include '../includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("无权限访问");
}
?>
<h2>管理员后台</h2>
<a href="book_manage.php" class="btn btn-primary">图书管理</a>
<a href="user_manage.php" class="btn btn-primary">用户管理</a>
<?php include '../includes/footer.php'; ?>