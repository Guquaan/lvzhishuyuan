<?php 
include '../includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("<div class='alert alert-danger'>无权限访问管理员页面</div>");
}

// 添加图书
if (isset($_POST['add_book'])) {
    $isbn = $_POST['isbn'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $category = $_POST['category'];
    $total = (int)$_POST['total'];

    $sql = "INSERT INTO books (isbn, title, author, publisher, category, total, available) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssii", $isbn, $title, $author, $publisher, $category, $total, $total);
    $stmt->execute();
    echo "<div class='alert alert-success'>图书添加成功！</div>";
}

// 删除图书
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM books WHERE id=$id");
    echo "<div class='alert alert-success'>图书已删除</div>";
}
?>

<h2>📚 图书管理</h2>

<!-- 添加图书表单 -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">添加新图书</div>
    <div class="card-body">
        <form method="post">
            <div class="row">
                <div class="col-md-4"><input type="text" name="isbn" class="form-control" placeholder="ISBN" required></div>
                <div class="col-md-8"><input type="text" name="title" class="form-control" placeholder="书名" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4"><input type="text" name="author" class="form-control" placeholder="作者" required></div>
                <div class="col-md-4"><input type="text" name="publisher" class="form-control" placeholder="出版社"></div>
                <div class="col-md-4"><input type="text" name="category" class="form-control" placeholder="分类" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4"><input type="number" name="total" class="form-control" placeholder="数量" value="1" required></div>
                <div class="col-md-4"><button type="submit" name="add_book" class="btn btn-primary">添加图书</button></div>
            </div>
        </form>
    </div>
</div>

<!-- 图书列表 -->
<h4>现有图书</h4>
<table class="table table-striped">
    <thead class="table-primary">
        <tr>
            <th>ID</th><th>书名</th><th>作者</th><th>分类</th><th>库存</th><th>操作</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $result = $conn->query("SELECT * FROM books ORDER BY id DESC");
    while($book = $result->fetch_assoc()):
    ?>
        <tr>
            <td><?= $book['id'] ?></td>
            <td><?= htmlspecialchars($book['title']) ?></td>
            <td><?= htmlspecialchars($book['author']) ?></td>
            <td><?= htmlspecialchars($book['category']) ?></td>
            <td><?= $book['available'] ?>/<?= $book['total'] ?></td>
            <td>
                <a href="?delete=<?= $book['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定删除？')">删除</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>