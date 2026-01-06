<?php 
   if (isset($key) && $key == "hhdsfs1263z") {
       // Lấy tên file hiện tại để highlight menu
       $current_page = basename($_SERVER['PHP_SELF']);
?>
<input type="checkbox" id="checkbox" hidden>

<div class="admin-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa fa-cutlery"></i>
            <span>Food<b>Review</b></span>
        </div>

        <ul class="sidebar-menu">
            <li class="<?= ($current_page == 'users.php') ? 'active' : '' ?>">
                <a href="users.php">
                    <i class="fa fa-users"></i>
                    <span>Reviewers</span>
                </a>
            </li>

            <li class="<?= ($current_page == 'Post.php') ? 'active' : '' ?>">
                <a href="Post.php">
                    <i class="fa fa-map-marker"></i>
                    <span>Manage Reviews</span>
                </a>
            </li>

            <li class="<?= ($current_page == 'category-manage.php') ? 'active' : '' ?>">
                <a href="category-manage.php">
                    <i class="fa fa-list-alt"></i>
                    <span>Cuisines</span>
                </a>
            </li>

            <li class="<?= ($current_page == 'comment-manage.php') ? 'active' : '' ?>">
                <a href="comment-manage.php">
                    <i class="fa fa-star"></i>
                    <span>Ratings</span>
                </a>
            </li>
            
            <div class="menu-divider"></div>
            
            <li class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>">
                <a href="profile.php">
                    <i class="fa fa-user-circle"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li class="logout-item">
                <a href="../logout.php">
                    <i class="fa fa-power-off"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="header-left">
                <label for="checkbox" class="menu-toggle">
                    <i class="fa fa-bars"></i>
                </label>
                <span class="page-title">Hệ thống Quản trị</span>
            </div>
            
            <div class="header-right">
                <div class="admin-profile">
                    <a href="profile.php" style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span class="admin-name">@<?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></span>
                        <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username'] ?? 'Admin'; ?>&background=127b8e&color=fff" alt="avatar" class="avatar">
                    </a>
                </div>
            </div>
        </header>

        <section class="content-body">
<?php 
   } 
?>