<?php
include("../../config/db.php");



$page = intval($_POST['page'] ?? 1);
$search = mysqli_real_escape_string($conn, $_POST['search'] ?? '');

$limit = 6;
$offset = ($page - 1) * $limit;

$where = "WHERE jobs.admin_status = 'approved'
          AND jobs.status = 'Active'";

if ($search != "") {
    $where .= " AND (
        jobs.title LIKE '%$search%' OR
        jobs.location LIKE '%$search%' OR
        recruiters.company_name LIKE '%$search%'
    )";
}

/* COUNT */
$count = $conn->query("
SELECT COUNT(*) as total
FROM jobs
JOIN recruiters ON jobs.recruiter_id = recruiters.RecruiterID
$where
")->fetch_assoc()['total'];

$pages = ceil($count / $limit);

/* DATA */
$sql = "
SELECT jobs.*, recruiters.company_name
FROM jobs
JOIN recruiters ON jobs.recruiter_id = recruiters.RecruiterID
$where
ORDER BY jobs.created_at DESC
LIMIT $limit OFFSET $offset
";

$res = $conn->query($sql);

$html = "";

while ($job = $res->fetch_assoc()) {

    $html .= '
<div class="col-md-6 d-flex">
<div class="job-card w-100">

    <div>
        <div class="job-title">' . $job['title'] . '</div>

        <div class="job-meta">
            ' . $job['company'] . ' -- ' . $job['location'] . '
        </div>

        <div class="mt-2">
            <span class="badge-soft">' . $job['job_type'] . '</span>
        </div>

        <p class="job-meta mt-2">' . substr($job['description'], 0, 90) . '...</p>
    </div>

    <div class="job-footer">
        <strong>' . $job['salary'] . '</strong>

        <button class="btn btn-outline-primary btn-sm"
        onclick=\'openJobModal(' . json_encode($job) . ')\'>
            View Details
        </button>
    </div>

</div>
</div>';
}

/* PAGINATION */
/* PAGINATION */
$pagination = "";

if ($pages > 1) {

    $pagination .= '<nav><ul class="pagination justify-content-center">';

    /* PREVIOUS */
    $prevDisabled = ($page <= 1) ? "disabled" : "";

    $pagination .= '
        <li class="page-item ' . $prevDisabled . '">
            <a href="javascript:void(0)" class="page-link"
               onclick="' . ($page > 1 ? "goToPage(" . ($page - 1) . ")" : "") . '">
                Previous
            </a>
        </li>
    ';

    /* PAGE NUMBERS */
    for ($i = 1; $i <= $pages; $i++) {

        $active = ($i == $page) ? "active" : "";

        $pagination .= '
            <li class="page-item ' . $active . '">
                <a href="javascript:void(0)"
                   class="page-link"
                   onclick="goToPage(' . $i . ')">
                    ' . $i . '
                </a>
            </li>
        ';
    }

    /* NEXT */
    $nextDisabled = ($page >= $pages) ? "disabled" : "";

    $pagination .= '
        <li class="page-item ' . $nextDisabled . '">
            <a href="javascript:void(0)" class="page-link"
               onclick="' . ($page < $pages ? "goToPage(" . ($page + 1) . ")" : "") . '">
                Next
            </a>
        </li>
    ';

    $pagination .= '</ul></nav>';
}

echo json_encode([
    "html" => $html,
    "pagination" => $pagination
]);
?>