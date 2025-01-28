<div class="admin_sidebar">
    <div class="sidebar-title">
    </div>

    <div class="sidebar-ul">

        <div class="sidebar-li" onclick="location.href='?page=admin'">
            <i class="fas fa-home"></i>
            <a href="?page=admin">Home</a>
        </div>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin'): ?>
            <div class="sidebar-li" onclick="location.href='?page=adminManagement'">
                <i class="fas fa-calendar-alt"></i>
                <a href="?page=adminManagement">Event-request</a>
            </div>
        <?php endif; ?>

        <div class="sidebar-li" onclick="location.href='?page=orgsList'">
            <i class="fas fa-users"></i>
            <a href="?page=orgsList">Organization</a>
        </div>
        
        <div class="sidebar-li" onclick="location.href='?page=logout'">
            <i class="fas fa-sign-out-alt"></i>
            <a href="?page=logout">LogOut</a>
        </div>
    </div>
</div>
