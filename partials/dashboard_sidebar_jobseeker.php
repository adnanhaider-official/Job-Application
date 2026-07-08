<?php
$current_page = $_GET['page'] ?? 'overview';
?>

<div class="col-md-3 col-lg-2 bg-white shadow-sm sidebar p-3">

    <div class="list-group list-group-flush">

        <a href="jobseeker.php?page=overview" class="list-group-item list-group-item-action <?= $current_page === 'overview' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="jobseeker.php?page=profile" class="list-group-item list-group-item-action <?= $current_page === 'profile' ? 'active' : '' ?>">
            My Profile
        </a>

        <a href="jobseeker.php?page=resume" class="list-group-item list-group-item-action <?= $current_page === 'resume' ? 'active' : '' ?>">
            Resume
        </a>

        <a href="jobseeker.php?page=search_jobs" class="list-group-item list-group-item-action <?= $current_page === 'search_jobs' ? 'active' : '' ?>">
            Search Jobs
        </a>

        <a href="jobseeker.php?page=view_applications" class="list-group-item list-group-item-action <?= $current_page === 'view_applications' ? 'active' : '' ?>">
            Applications
        </a>

    </div>

</div>