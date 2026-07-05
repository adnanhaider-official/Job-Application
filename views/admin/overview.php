<?php
include("../../config/db.php");

/* TOTAL USERS */
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")
    ->fetch_assoc()['total'];

/* JOBSEEKERS */
$jobseekers = $conn->query("SELECT COUNT(*) AS total FROM jobseeker")
    ->fetch_assoc()['total'];

/* RECRUITERS */
$recruiters = $conn->query("SELECT COUNT(*) AS total FROM recruiters")
    ->fetch_assoc()['total'];

/* JOBS */
$jobs = $conn->query("SELECT COUNT(*) AS total FROM jobs")
    ->fetch_assoc()['total'];

/* APPLICATIONS */
$applications = $conn->query("SELECT COUNT(*) AS total FROM applications")
    ->fetch_assoc()['total'];

/* ACTIVE USERS */
$activeUsers = $conn->query("
SELECT COUNT(*) AS total
FROM users
WHERE is_blocked = 0
")->fetch_assoc()['total'];

/* BLOCKED USERS */
$blockedUsers = $conn->query("
SELECT COUNT(*) AS total
FROM users
WHERE is_blocked = 1
")->fetch_assoc()['total'];

/* APPROVED JOBS */
$approvedJobs = $conn->query("
SELECT COUNT(*) AS total
FROM jobs
WHERE admin_status='approved'
")->fetch_assoc()['total'];

/* REJECTED JOBS */
$rejectedJobs = $conn->query("
SELECT COUNT(*) AS total
FROM jobs
WHERE admin_status='rejected'
")->fetch_assoc()['total'];
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Admin Dashboard</h3>
        <p class="text-muted">System overview and management control panel</p>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-3">

        <!-- USERS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Users</h6>
                    <h3 class="fw-bold"><?= $totalUsers ?></h3>
                </div>
            </div>
        </div>

        <!-- JOBSEEKERS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Jobseekers</h6>
                    <h3 class="fw-bold text-primary"><?= $jobseekers ?></h3>
                </div>
            </div>
        </div>

        <!-- RECRUITERS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Recruiters</h6>
                    <h3 class="fw-bold text-success"><?= $recruiters ?></h3>
                </div>
            </div>
        </div>

        <!-- JOBS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Jobs</h6>
                    <h3 class="fw-bold text-warning"><?= $jobs ?></h3>
                </div>
            </div>
        </div>

        <!-- APPLICATIONS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Applications</h6>
                    <h3 class="fw-bold text-danger"><?= $applications ?></h3>
                </div>
            </div>
        </div>

        <!-- ACTIVE USERS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Active Users</h6>
                    <h3 class="fw-bold text-success">
                        <?= $activeUsers ?>
                    </h3>
                </div>
            </div>
        </div>

        <!-- BLOCKED USERS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Blocked Users</h6>
                    <h3 class="fw-bold text-danger">
                        <?= $blockedUsers ?>
                    </h3>
                </div>
            </div>
        </div>

        <!-- APPROVED JOBS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Approved Jobs</h6>
                    <h3 class="fw-bold text-success">
                        <?= $approvedJobs ?>
                    </h3>
                </div>
            </div>
        </div>

        <!-- REJECTED JOBS -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Rejected Jobs</h6>
                    <h3 class="fw-bold text-danger">
                        <?= $rejectedJobs ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>

</div>