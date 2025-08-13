<?php
// header.php 顶部启动 session，确保在包含此文件的页面顶部无重复启动
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 获取登录状态和用户名
$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : '';
?>

<header class="header">
  <div class="container nav-container">
    <a href="index.php" class="logo">KINCTON</a>

    <!-- 主导航菜单 -->
    <nav class="main-nav">
      <ul class="nav-list">
        <!-- 达人招募 -->
        <li class="nav-item">
          <a href="recruitment.html" class="nav-link">
            <span data-zh="达人招募" data-en="Talent Recruitment"></span>
          </a>
        </li>

        <!-- 其他导航项 -->
        <li class="nav-item"><a href="source.php" class="nav-link" data-zh="采购代理" data-en="Sourcing agent">采购代理</a></li>
        <li class="nav-item"><a href="showcase.html" class="nav-link" data-zh="达人库" data-en="Talent Pool">达人库</a></li>
        <li class="nav-item"><a href="resources.html" class="nav-link" data-zh="内容资源中心" data-en="Resource Center">内容资源中心</a></li>
        <li class="nav-item"><a href="about.html" class="nav-link" data-zh="关于我们" data-en="About Us">关于我们</a></li>
        <li class="nav-item"><a href="contact.html" class="nav-link" data-zh="联系我们" data-en="Contact Us">联系我们</a></li>

        <!-- 登录/用户区域 -->
        <div class="nav-item">
          <?php if ($is_logged_in): ?>
            <span class="user-info" style="color:#fff; margin-right:10px;">
              <span data-zh="欢迎，" data-en="Welcome,"></span> <?php echo htmlspecialchars($username); ?>
            </span>
            <a href="dashboard.php" class="btn"><span data-zh="控制面板" data-en="Dashboard"></span></a>
            <a href="logout.php" class="btn"><span data-zh="退出" data-en="Logout"></span></a>
          <?php else: ?>
            <a href="login.php" class="btn"><span data-zh="登录" data-en="Login"></span></a>
            <a href="register.php" class="btn"><span data-zh="注册" data-en="Register"></span></a>
          <?php endif; ?>
        </div>

      </ul>
    </nav>

    <!-- 语言切换器 -->
    <div class="language-switcher">
      <button class="lang-btn active" data-lang="zh">中文</button>
      <button class="lang-btn" data-lang="en">EN</button>
    </div>

    <!-- 移动端菜单按钮 -->
    <button class="mobile-menu-btn">
      <i class="fas fa-bars"></i>
    </button>
  </div>
</header>

<!-- 移动端导航菜单 -->
<div class="mobile-nav">
  <button class="mobile-nav-close">
    <i class="fas fa-times"></i>
  </button>

  <ul class="mobile-nav-menu">
    <li class="mobile-nav-item">
      <a href="recruitment.html" class="mobile-nav-link" data-zh="达人招募" data-en="Talent Recruitment">达人招募</a>
    </li>
    <li class="mobile-nav-item">
      <a href="source.php" class="mobile-nav-link" data-zh="采购代理" data-en="Sourcing agent">采购代理</a>
    </li>
    <li class="mobile-nav-item"><a href="showcase.html" class="mobile-nav-link" data-zh="达人库" data-en="Talent Pool">达人库</a></li>
    <li class="mobile-nav-item"><a href="resources.html" class="mobile-nav-link" data-zh="内容资源中心" data-en="Resource Center">内容资源中心</a></li>
    <li class="mobile-nav-item"><a href="about.html" class="mobile-nav-link" data-zh="关于我们" data-en="About Us">关于我们</a></li>
    <li class="mobile-nav-item"><a href="contact.html" class="mobile-nav-link" data-zh="联系我们" data-en="Contact Us">联系我们</a></li>

    <!-- 移动端登录/用户区域 -->
    <li class="mobile-nav-item auth-mobile">
      <?php if ($is_logged_in): ?>
        <span class="user-info" style="color:#fff; padding: 10px 15px; display: block;">
          <span data-zh="欢迎，" data-en="Welcome,"></span> <?php echo htmlspecialchars($username); ?>
        </span>
        <a href="dashboard.php" class="mobile-nav-link btn" style="padding: 10px 15px;">
          <span data-zh="控制面板" data-en="Dashboard"></span>
        </a>
        <a href="logout.php" class="mobile-nav-link btn" style="padding: 10px 15px;">
          <span data-zh="退出" data-en="Logout"></span>
        </a>
      <?php else: ?>
        <a href="login.php" class="mobile-nav-link">
          <span data-zh="登录" data-en="Login"></span>
        </a>
        <a href="register.php" class="mobile-nav-link">
          <span data-zh="注册" data-en="Register"></span>
        </a>
      <?php endif; ?>
    </li>
  </ul>
</div>
