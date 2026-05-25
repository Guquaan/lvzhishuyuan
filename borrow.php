<?php 
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-warning'>请先 <a href='login.php'>登录</a> 后再借阅图书。</div>";
    include 'includes/footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];

// 处理借阅请求
if (isset($_GET['book_id'])) {
    $book_id = (int)$_GET['book_id'];
    
    $check = $conn->query("SELECT available FROM books WHERE id=$book_id")->fetch_assoc();
    
    if ($check && $check['available'] > 0) {
        $conn->query("UPDATE books SET available = available - 1 WHERE id=$book_id");
        $conn->query("INSERT INTO borrow_records (user_id, book_id) VALUES ($user_id, $book_id)");
        echo "<div class='alert alert-success'>✅ 借阅成功！请在30天内归还。</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ 借阅失败，库存不足。</div>";
    }
}

// 显示我的借阅记录
$result = $conn->query("SELECT b.*, r.id as record_id, r.borrow_date, r.due_date 
                       FROM borrow_records r 
                       JOIN books b ON r.book_id = b.id 
                       WHERE r.user_id = $user_id AND r.status='borrowed'");
?>
<h2>📖 我的借阅记录</h2>

<?php if($result->num_rows == 0): ?>
    <div class="alert alert-info">暂无借阅记录，快去借书吧！</div>
<?php else: ?>
    <table class="table table-striped">
        <thead><tr><th>书名</th><th>借阅日期</th><th>应还日期</th><th>操作</th></tr></thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= $row['borrow_date'] ?></td>
                <td><?= $row['due_date'] ?></td>
                <td><a href="return.php?record_id=<?= $row['record_id'] ?>" class="btn btn-sm btn-success">归还</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>