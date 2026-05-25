<?php 
session_start();
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>绿知书苑 - 学校图书管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../BookManageSys/index.php">📚 绿知书苑</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../BookManageSys/books.php">图书浏览</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a class="nav-link" href="../BookManageSys/borrow.php">我的借阅</a>
                
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link" href="../BookManageSys/admin/index.php">⚙️ 管理后台</a>
                <?php endif; ?>
                
                <span class="nav-link">欢迎，<?= htmlspecialchars($_SESSION['realname']) ?></span>
                <a class="nav-link" href="../BookManageSys/logout.php">退出</a>
            <?php else: ?>
                <a class="nav-link" href="../BookManageSys/login.php">登录</a>
                <a class="nav-link" href="../BookManageSys/register.php">注册</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mt-4">