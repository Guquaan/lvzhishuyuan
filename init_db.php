require_once 'config/db.php';
<?php
$servername = "localhost";
$username = "root";
$password = "123456";
$dbname = "library_db";

$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) die("连接失败");

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbname);

$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        realname VARCHAR(50),
        role ENUM('student','admin') DEFAULT 'student',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        isbn VARCHAR(20) UNIQUE,
        title VARCHAR(200) NOT NULL,
        author VARCHAR(100),
        publisher VARCHAR(100),
        category VARCHAR(50),
        total INT DEFAULT 1,
        available INT DEFAULT 1,
        cover_url VARCHAR(255) DEFAULT 'images/books.png'
    )",
    "CREATE TABLE IF NOT EXISTS borrow_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        book_id INT,
        borrow_date DATE DEFAULT (CURDATE()),
        due_date DATE DEFAULT (DATE_ADD(CURDATE(), INTERVAL 30 DAY)),
        return_date DATE NULL,
        status ENUM('borrowed','returned') DEFAULT 'borrowed',
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
    )"
];

foreach ($tables as $sql) $conn->query($sql);

// 初始化数据
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (username, password, realname, role) VALUES 
    ('admin', '$admin_pass', '系统管理员', 'admin'),
    ('student1', '".password_hash('123456', PASSWORD_DEFAULT)."', '张同学', 'student')");

$conn->query("INSERT IGNORE INTO books (isbn, title, author, publisher, category, total, available) VALUES 
    ('9787121345678', 'PHP与MySQL Web开发', 'Luke Welling', '电子工业出版社', '计算机', 5, 5),
    ('9787302567890', '数据结构与算法分析', 'Mark Allen Weiss', '清华大学出版社', '计算机', 3, 3),
    ('9787020167890', '活着', '余华', '人民文学出版社', '文学', 10, 8),
    ('9787100189012', '高等数学', '同济大学数学系', '高等教育出版社', '数学', 6, 6),
    ('9787512390123', 'Python编程从入门到实践', 'Eric Matthes', '人民邮电出版社', '计算机', 4, 4)");

echo "<h2 style='color:#00BFA5; text-align:center; margin-top:50px;'>✅ 数据库初始化成功！</h2>";
echo "<p style='text-align:center;'>管理员：admin / admin123<br>学生：student1 / 123456</p>";
echo "<a href='index.php' style='display:block; text-align:center; margin-top:20px;'>进入首页</a>";
?>