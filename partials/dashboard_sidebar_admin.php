<?php
$current_page = $_GET['page'] ?? 'overview';
?>
<div class="col-md-3 col-lg-2 bg-white shadow-sm sidebar p-3">

    <div class="list-group list-group-flush">

        <a href="admin.php?page=overview" class="list-group-item list-group-item-action <?= $current_page === 'overview' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="admin.php?page=manage_users" class="list-group-item list-group-item-action <?= $current_page === 'manage_users' ? 'active' : '' ?>">
            Manage Users
        </a>

        <a href="admin.php?page=manage_jobs" class="list-group-item list-group-item-action <?= $current_page === 'manage_jobs' ? 'active' : '' ?>">
            Manage Jobs
        </a>

        <!-- <a href="admin.php?page=monitor_system" class="list-group-item list-group-item-action">
            Monitor System
        </a> -->

    </div>

</div>