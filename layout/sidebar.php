<!-- Sidebar Wrapper -->
<div class="sidebar-wrapper" id="sidebarWrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="mt-1">
                <div class="d-flex align-items-center">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-user fs-2"></i>
                    </div>
                    <div class="me-2">
                        <div class="text-white fs-5 fw-bold">عبدالولی آرین</div>
                        <div class="text-white small badge bg-success">مدیر</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-content">
            <!-- Searching Section -->
            <div class="menu-item">
                <div class="row">
                    <form action="" method="post">
                        <div class="input-group input-group-lg">
                            <input type="text" name="sidebar-search" id="sidebar-search" class="form-control form-control-search">
                            <label for="sidebar-search" class="input-group-text input-group-text-search">
                                <i class="fa-solid fa-search"></i>
                            </label>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Dashboard -->
            <div class="menu-item">
                <a href="dashboard.php" class="menu-link active">
                    <div class="menu-icon">
                        <i class="fa-solid fa-gauge"></i>
                    </div>
                    <div class="menu-text">داشبورد اصلی</div>
                </a>
            </div>
            
            <!-- Reports with Submenu -->
            <div class="menu-item">
                <a href="#reportsSubmenu" class="menu-link" data-toggle="submenu">
                    <div class="menu-icon">
                        <i class="fa-solid fa-bar-chart"></i>
                    </div>
                    <div class="menu-text">آمار و گزارشات</div>
                    <div class="menu-arrow">
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </a>
                <div class="submenu" id="reportsSubmenu">
                    <a href="#" class="submenu-link" data-page="monthly-report">
                        گزارش ماهانه
                        <span class="badge bg-primary">جدید</span>
                    </a>
                    <a href="#" class="submenu-link" data-page="annual-report">
                        گزارش سالانه
                    </a>
                    <a href="#" class="submenu-link" data-page="custom-report">
                        گزارش سفارشی
                        <span class="badge bg-warning">2</span>
                    </a>
                    <a href="#" class="submenu-link" data-page="financial-report">
                        گزارش مالی
                    </a>
                    <a href="#" class="submenu-link" data-page="performance-report">
                        گزارش عملکرد
                    </a>
                </div>
            </div>
            
            <!-- Settings with Submenu -->
            <div class="menu-item">
                <a href="#settingsSubmenu" class="menu-link" data-toggle="submenu">
                    <div class="menu-icon">
                        <i class="fa-solid fa-gear"></i>
                    </div>
                    <div class="menu-text">تنظیمات</div>
                    <div class="menu-arrow">
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </a>
                <div class="submenu" id="settingsSubmenu">
                    <a href="#" class="submenu-link" data-page="user-settings">
                        تنظیمات کاربر
                    </a>
                    <a href="#" class="submenu-link" data-page="system-settings">
                        تنظیمات سیستم
                    </a>
                    <a href="#" class="submenu-link" data-page="notification-settings">
                        تنظیمات اعلان‌ها
                        <span class="badge bg-success">فعال</span>
                    </a>
                    <a href="#" class="submenu-link" data-page="security-settings">
                        تنظیمات امنیتی
                    </a>
                    <a href="#" class="submenu-link" data-page="backup-settings">
                        پشتیبان‌گیری
                    </a>
                </div>
            </div>
            
            <!-- Users with Submenu -->
            <div class="menu-item">
                <a href="#usersSubmenu" class="menu-link" data-toggle="submenu">
                    <div class="menu-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="menu-text">مدیریت کاربران</div>
                    <div class="menu-arrow">
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </a>
                <div class="submenu" id="usersSubmenu">
                    <a href="#" class="submenu-link" data-page="users-list">
                        لیست کاربران
                    </a>
                    <a href="#" class="submenu-link" data-page="user-roles">
                        نقش‌های کاربری
                    </a>
                    <a href="#" class="submenu-link" data-page="permissions">
                        دسترسی‌ها
                    </a>
                    <a href="#" class="submenu-link" data-page="user-activity">
                        فعالیت کاربران
                    </a>
                </div>
            </div>
            
            <!-- Profile -->
            <div class="menu-item">
                <a href="#" class="menu-link" data-page="profile">
                    <div class="menu-icon">
                        <i class="fa-solid fa-user-circle"></i>
                    </div>
                    <div class="menu-text">پروفایل کاربری</div>
                </a>
            </div>
            
            <!-- Logout -->
            <div class="menu-item">
                <a href="logout.php" class="menu-link" data-page="logout" onclick="return confirm('عبدالولی آرین! آیا مطمئن هستید، از سیستم خارج شوید؟');">
                    <div class="menu-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <div class="menu-text">خروج از سیستم</div>
                </a>
            </div>
        </div>
        
    </div>
</div>