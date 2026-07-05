<?php
include("../../config/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

$jobs = 0;
$active = 0;
$applicants = 0;
$shortlisted = 0;

$recQuery = $conn->query("
    SELECT RecruiterID
    FROM recruiters
    WHERE user_id='$user_id'
");

if ($recQuery && $recQuery->num_rows > 0) {

    $rec = $recQuery->fetch_assoc();
    $rid = (int) $rec['RecruiterID'];

    /* TOTAL JOBS */
    $jobs = $conn->query("
        SELECT COUNT(*) AS total
        FROM jobs
        WHERE recruiter_id=$rid
    ")->fetch_assoc()['total'];

    /* ACTIVE JOBS */
    $active = $conn->query("
        SELECT COUNT(*) AS total
        FROM jobs
        WHERE recruiter_id=$rid AND status='Active'
    ")->fetch_assoc()['total'];

    /* APPLICANTS */
    $applicants = $conn->query("
        SELECT COUNT(*) AS total
        FROM applications a
        JOIN jobs j ON j.JobID = a.job_id
        WHERE j.recruiter_id=$rid
    ")->fetch_assoc()['total'];

    /* SHORTLISTED */
    $shortlisted = $conn->query("
        SELECT COUNT(*) AS total
        FROM applications a
        JOIN jobs j ON j.JobID = a.job_id
        WHERE j.recruiter_id=$rid
        AND a.status='shortlisted'
    ")->fetch_assoc()['total'];
}
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Recruiter Dashboard</h3>
        <p class="text-muted">Manage your jobs and applications easily</p>
    </div>

    <!-- STATS -->
    <div class="row g-3 mb-3">

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Jobs</h6>
                    <h4 class="fw-bold"><?= $jobs ?></h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Active</h6>
                    <h4 class="fw-bold text-success"><?= $active ?></h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Applicants</h6>
                    <h4 class="fw-bold text-warning"><?= $applicants ?></h4>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Shortlisted</h6>
                    <h4 class="fw-bold text-primary"><?= $shortlisted ?></h4>
                </div>
            </div>
        </div>

    </div>




</div>