<?php
$current_page = $_GET['page'] ?? 'overview';
?>
<div class="col-md-3 col-lg-2 bg-white shadow-sm sidebar p-3">

    <div class="list-group list-group-flush">

        <a href="recruiter.php?page=overview" class="list-group-item list-group-item-action <?= $current_page === 'overview' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="recruiter.php?page=company_info" class="list-group-item list-group-item-action <?= $current_page === 'company_info' ? 'active' : '' ?>">
            Company Info
        </a>

        <a href="recruiter.php?page=post_jobs" class="list-group-item list-group-item-action <?= $current_page === 'post_jobs' ? 'active' : '' ?>">
            Post jobs
        </a>

        <a href="recruiter.php?page=manage_jobs" class="list-group-item list-group-item-action <?= $current_page === 'manage_jobs' ? 'active' : '' ?>">
            Manage jobs
        </a>



        <a href="recruiter.php?page=view_applications" class="list-group-item list-group-item-action <?= $current_page === 'view_applications' ? 'active' : '' ?>">
            View Applications
        </a>

        <a href="recruiter.php?page=shortlisted" class="list-group-item list-group-item-action <?= $current_page === 'shortlisted' ? 'active' : '' ?>">
            Shortlisted & Contact Applicants
        </a>

    </div>

</div>