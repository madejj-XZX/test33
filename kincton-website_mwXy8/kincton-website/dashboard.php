<?php
session_start();
require 'config.php'; // 数据库连接

// 未登录跳转
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// 从数据库读取用户信息
$stmt = $pdo->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "用户信息不存在";
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>控制面板 - KINCTON</title>
  <link rel="stylesheet" href="css/styles.css" />
  <style>
    /* 页面主体布局 */
    .dashboard-container {
      max-width: 1200px;
      margin: 100px auto 50px;
      padding: 20px;
    }
    .dashboard-header {
      margin-bottom: 30px;
      text-align: center;
    }
    .dashboard-header h1 {
      font-size: 2rem;
      margin-bottom: 10px;
    }
    .dashboard-header p {
      font-size: 1.1rem;
      color: #555;
    }
    .dashboard-sections {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .dashboard-card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .dashboard-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.12);
    }
    .dashboard-card h2 {
      font-size: 1.4rem;
      margin-bottom: 10px;
      color: #000;
    }
    .dashboard-card p {
      color: #666;
      line-height: 1.5;
    }
    .btn-logout {
      display: inline-block;
      padding: 8px 15px;
      background-color: #d9534f;
      color: white;
      border-radius: 4px;
      text-decoration: none;
      margin-top: 15px;
    }
    .btn-logout:hover {
      background-color: #c9302c;
    }
  </style>
</head>
<body>

<!-- 头部组件 -->
<div data-component="header"></div>

<main class="dashboard-container">
  <div class="dashboard-header">
    <h1>控制面板</h1>
    <p>欢迎您，<strong><?php echo htmlspecialchars($user['username']); ?></strong>！</p>
    <a href="logout.php" class="btn-logout">退出登录</a>
  </div>

  <div class="dashboard-sections">
    <div class="dashboard-card">
      <h2>账户信息</h2>
      <p><strong>用户名：</strong> <?php echo htmlspecialchars($user['username']); ?></p>
      <p><strong>邮箱：</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>注册时间：</strong> <?php echo date('Y-m-d H:i:s', strtotime($user['created_at'])); ?></p>
    </div>

    <div class="dashboard-card">
      <h2>我的功能</h2>
    <p>inginginginging</p>  <!--这里可以放置控制面板相关的功能入口，比如个人资料编辑、我的订单、消息通知等-->
    </div>

    <div class="dashboard-card">
      <h2>系统公告</h2>
      <p>inginginginging</p><!--这里可以显示一些最新公告、活动信息或重要提示。-->
    </div>
  </div>
</main>

<!-- 页脚组件 -->
<div data-component="footer"></div>

<script src="js/main.js"></script>
</body>
</html>
