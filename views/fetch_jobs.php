<?php
include("../config/db.php");

$limit = 6;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1)
    $page = 1;

$offset = ($page - 1) * $limit;

/* Filters */
$keyword = trim($_GET['keyword'] ?? '');
$location = trim($_GET['location'] ?? '');
$type = trim($_GET['type'] ?? '');

$where = "WHERE admin_status='approved' AND status='Active'";

/* Keyword */
if (!empty($keyword)) {
    $keyword = mysqli_real_escape_string($conn, strtolower($keyword));
    $where .= " AND LOWER(title) LIKE '%$keyword%'";
}

/* Location */
if (!empty($location)) {
    $location = mysqli_real_escape_string($conn, strtolower($location));
    $where .= " AND LOWER(location) LIKE '%$location%'";
}

/* Type */
if (!empty($type)) {
    $type = mysqli_real_escape_string($conn, $type);
    $where .= " AND job_type='$type'";
}

/* Count */
$countQuery = $conn->query("SELECT COUNT(*) as total FROM jobs $where");
$totalJobs = $countQuery->fetch_assoc()['total'];
$totalPages = ceil($totalJobs / $limit);

/* Jobs */
$result = $conn->query("
    SELECT *
    FROM jobs
    $where
    ORDER BY created_at DESC
    LIMIT $offset, $limit
");

$jobsHTML = "";

/* Jobs Cards */
if ($result->num_rows > 0) {
    while ($job = $result->fetch_assoc()) {

        $jobsHTML .= '
        <div class="rounded-xl border border-gray-200 bg-white p-5 hover:shadow-sm">

            <h3 class="text-lg font-semibold text-gray-900">' . htmlspecialchars($job["title"]) . '</h3>

            <p class="mt-1 text-sm text-gray-500">' . htmlspecialchars($job["company"]) . '</p>

            <div class="mt-4 flex justify-between text-xs text-gray-500">
                <span>' . htmlspecialchars($job["location"]) . '</span>
                <span>' . htmlspecialchars($job["salary"]) . '</span>
            </div>

            <div class="mt-4">
                <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-600">
                    ' . $job["job_type"] . '
                </span>
            </div>

            <button onclick="checkLogin()"
                class="mt-5 w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
                View Details
            </button>

        </div>';
    }
} else {
    $jobsHTML = '<p class="text-gray-500">No jobs found.</p>';
}

/* Pagination */
$paginationHTML = '';

if ($totalPages > 1) {

    $paginationHTML .= '<div class="flex gap-2">';

    /* Prev */
    if ($page > 1) {
        $paginationHTML .= '<button onclick="loadJobs(' . ($page - 1) . ')" class="px-3 py-1 border rounded-md">Prev</button>';
    }

    /* Pages */
    for ($i = 1; $i <= $totalPages; $i++) {

        $active = ($i == $page) ? 'bg-blue-600 text-white' : 'border';

        $paginationHTML .= '<button onclick="loadJobs(' . $i . ')" class="px-3 py-1 ' . $active . ' rounded-md">
            ' . $i . '
        </button>';
    }

    /* Next */
    if ($page < $totalPages) {
        $paginationHTML .= '<button onclick="loadJobs(' . ($page + 1) . ')" class="px-3 py-1 border rounded-md">Next</button>';
    }

    $paginationHTML .= '</div>';
}

/* Response JSON */
echo json_encode([
    "jobs" => $jobsHTML,
    "pagination" => $paginationHTML
]);