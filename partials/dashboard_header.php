<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top px-3">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold text-primary fs-5" href="#">
            JobDashboard
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                Welcome,
                <?php echo $_SESSION['name'] ?? 'User'; ?>
            </span>

            <a href="../../logout.php" class="btn btn-sm btn-outline-danger">
                Logout
            </a>
        </div>

    </div>
</nav>