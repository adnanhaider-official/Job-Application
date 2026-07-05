<?php

include("../../config/db.php");

$user_id = (int) ($_SESSION['user_id'] ?? 0);

/* default counts */
$total = 0;
$pending = 0;
$shortlisted = 0;
$rejected = 0;

if ($user_id > 0) {

    /* get jobseeker id */
    $stmt = $conn->prepare("SELECT JobSeekerID FROM jobseeker WHERE user_id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $q = $stmt->get_result();

    if ($q && $q->num_rows > 0) {

        $row = $q->fetch_assoc();
        $jobseeker_id = (int) $row['JobSeekerID'];

        /* single aggregate query instead of 4 separate ones */
        $stmt = $conn->prepare("
            SELECT
                COUNT(*) AS total,
                SUM(status = 'pending')     AS pending,
                SUM(status = 'shortlisted') AS shortlisted,
                SUM(status = 'rejected')    AS rejected
            FROM applications
            WHERE jobseeker_id = ?
        ");
        $stmt->bind_param("i", $jobseeker_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        $total = (int) ($res['total'] ?? 0);
        $pending = (int) ($res['pending'] ?? 0);
        $shortlisted = (int) ($res['shortlisted'] ?? 0);
        $rejected = (int) ($res['rejected'] ?? 0);
    }
}
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Overview</h3>
        <p class="text-muted">Track your job applications and progress</p>
    </div>

    <!-- STATS -->
    <div class="row g-3">

        <!-- TOTAL -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted mb-1">Total</h6>
                        <h4 class="fw-bold mb-0"><?= $total ?></h4>
                    </div>

                    <div class="fs-3 text-primary"></div>

                </div>
            </div>
        </div>

        <!-- PENDING -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted mb-1">Pending</h6>
                        <h4 class="fw-bold text-warning mb-0"><?= $pending ?></h4>
                    </div>

                    <div class="fs-3"></div>

                </div>
            </div>
        </div>

        <!-- SHORTLISTED -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted mb-1">Shortlisted</h6>
                        <h4 class="fw-bold text-success mb-0"><?= $shortlisted ?></h4>
                    </div>

                    <div class="fs-3"></div>

                </div>
            </div>
        </div>

        <!-- REJECTED -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted mb-1">Rejected</h6>
                        <h4 class="fw-bold text-danger mb-0"><?= $rejected ?></h4>
                    </div>

                    <div class="fs-3"></div>

                </div>
            </div>
        </div>

    </div>

</div>