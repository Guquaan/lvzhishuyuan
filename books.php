<?php include 'includes/header.php'; 

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>📚 图书浏览</h2>

<form class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="搜索书名或作者" value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary">搜索</button>
    </div>
</form>

<div class="row">
<?php while($book = $result->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <!-- 本地图片显示 -->
            <img src="<?= htmlspecialchars($book['cover_url']) ?>" 
                 class="card-img-top" 
                 style="height:240px; object-fit:cover;"
                 alt="<?= htmlspecialchars($book['title']) ?>"
                 onerror="this.onerror=null; this.src='assets/images/books.png';">
            
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                <p class="card-text">
                    作者：<?= htmlspecialchars($book['author']) ?><br>
                    分类：<?= htmlspecialchars($book['category']) ?><br>
                    <strong>库存：<?= $book['available'] ?>/<?= $book['total'] ?></strong>
                </p>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($book['available'] > 0): ?>
                        <a href="borrow.php?book_id=<?= $book['id'] ?>" class="btn btn-primary w-100">借阅此书</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>已借完</button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary w-100">登录后借阅</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>