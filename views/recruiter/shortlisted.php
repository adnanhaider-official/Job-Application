<?php
include("../../config/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

$shortlisted = false;
$rid = 0;

/* PAGINATION */
$limit = 5;
$page = isset($_GET['short_page']) ? (int) $_GET['short_page'] : 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

$totalPages = 0;
$totalRecords = 0;

/* GET RECRUITER ID */
$stmt = $conn->prepare("
    SELECT RecruiterID
    FROM recruiters
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recQuery = $stmt->get_result();

if ($recQuery && $recQuery->num_rows > 0) {

    $rec = $recQuery->fetch_assoc();
    $rid = (int) $rec['RecruiterID'];

    /* TOTAL SHORTLISTED */
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM applications
        JOIN jobs
            ON jobs.JobID = applications.job_id
        WHERE jobs.recruiter_id = ?
        AND applications.status = 'shortlisted'
    ");
    $stmt->bind_param("i", $rid);
    $stmt->execute();

    $totalRecords = $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    $totalPages = ceil($totalRecords / $limit);

    /* SHORTLISTED CANDIDATES */
    $stmt = $conn->prepare("
        SELECT
            applications.ApplicationID,
            applications.applied_at,
            jobseeker.first_name,
            jobseeker.email,
            jobseeker.phone,
            jobs.title AS job_title

        FROM applications

        JOIN jobseeker
            ON jobseeker.JobSeekerID = applications.jobseeker_id

        JOIN jobs
            ON jobs.JobID = applications.job_id

        WHERE jobs.recruiter_id = ?
        AND applications.status = 'shortlisted'

        ORDER BY applications.applied_at DESC

        LIMIT ? OFFSET ?
    ");

    $stmt->bind_param("iii", $rid, $limit, $offset);
    $stmt->execute();
    $shortlisted = $stmt->get_result();
}
?>


<div class="container mt-4"></div>
<div class="mb-4">
    <h3 class="fw-bold">Shortlisted Candidates</h3>
    <p class="text-muted">
        Candidates selected for further consideration
    </p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">

        <div class="p-3 border-bottom fw-bold d-flex bg-light">
            <div class="col">Candidate</div>
            <div class="col">Job</div>
            <div class="col">Status</div>
            <div class="col text-end">Action</div>
        </div>

        <?php if ($shortlisted && $shortlisted->num_rows > 0): ?>

            <?php while ($row = $shortlisted->fetch_assoc()): ?>

                <div class="p-3 border-bottom d-flex align-items-center" id="row-<?= $row['ApplicationID'] ?>">

                    <div class="col">
                        <div class="fw-semibold">
                            <?= htmlspecialchars($row['first_name']) ?>
                        </div>

                        <small class="text-muted">
                            <?= htmlspecialchars($row['email']) ?>
                        </small>
                    </div>

                    <div class="col">
                        <?= htmlspecialchars($row['job_title']) ?>
                    </div>

                    <div class="col">
                        <span class="badge bg-success">
                            Shortlisted
                        </span>
                    </div>

                    <div class="col text-end d-flex justify-content-end align-items-center gap-2">

                        <?php
                        $phone = preg_replace('/[^0-9]/', '', $row['phone']);
                        $phone = ltrim($phone, '0');
                        ?>

                        <a class="btn btn-sm btn-success" target="_blank"
                            href="https://wa.me/92<?= $phone ?>?text=Hello%20<?= rawurlencode($row['first_name']) ?>,%20you%20are%20shortlisted%20for%20<?= rawurlencode($row['job_title']) ?>">
                            Contact
                        </a>

                        <button class="btn btn-sm btn-outline-danger px-2 py-1"
                            onclick="confirmRemove(<?= $row['ApplicationID'] ?>)">
                            Remove
                        </button>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="text-center py-5">
                <h6 class="text-muted">
                    No shortlisted candidates found
                </h6>
            </div>

        <?php endif; ?>

    </div>

</div>

<!-- REMOVE SHORTLIST CONFIRM MODAL -->
<div class="modal fade" id="removeShortlistModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Remove Candidate</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="mb-1">
                    Are you sure you want to remove this candidate from the shortlist?
                </p>

                <small class="text-danger">
                    The candidate will be moved back to Pending.
                </small>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button id="removeBtn" class="btn btn-danger" onclick="removeShortlistConfirmed()">
                    Remove
                </button>
            </div>

        </div>
    </div>
</div>

<!-- TOAST CONTAINER -->
<div id="toastBox"></div>

<style>
    #toastBox {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    .custom-toast {
        min-width: 250px;
        color: #fff;
        padding: 12px 18px;
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .2);
    }

    .toast-success {
        background: #28a745;
    }

    .toast-error {
        background: #dc3545;
    }
</style>

<?php if ($totalPages > 1): ?>

    <div class="d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination">

                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=shortlisted&short_page=<?= $page - 1 ?>">
                        Previous
                    </a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=shortlisted&short_page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>

                <?php endfor; ?>

                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=shortlisted&short_page=<?= $page + 1 ?>">
                        Next
                    </a>
                </li>

            </ul>
        </nav>
    </div>

<?php endif; ?>

<script>
    let applicationId = null;
    let removeModal = null;

    document.addEventListener("DOMContentLoaded", function () {

        removeModal = new bootstrap.Modal(
            document.getElementById("removeShortlistModal")
        );

    });

    function confirmRemove(id) {

        applicationId = id;

        let btn = document.getElementById("removeBtn");
        btn.disabled = false;
        btn.innerText = "Remove";

        if (removeModal) {
            removeModal.show();
        }

    }

    function removeShortlistConfirmed() {

        let btn = document.getElementById("removeBtn");

        btn.disabled = true;
        btn.innerText = "Removing...";

        fetch("../../actions/recruiter/update_application_status.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "ApplicationID=" + applicationId + "&status=pending"
        })
            .then(res => res.json())
            .then(data => {

                removeModal.hide();

                showToast(data.message, data.status);

                if (data.status === "success") {

                    let row = document.getElementById("row-" + applicationId);

                    if (row) {
                        row.remove();
                    }

                    setTimeout(() => {
                        location.reload();
                    }, 500);

                } else {

                    btn.disabled = false;
                    btn.innerText = "Remove";

                }

            })
            .catch(() => {

                removeModal.hide();

                btn.disabled = false;
                btn.innerText = "Remove";

                showToast("Failed to remove shortlist", "error");

            });

    }

    function showToast(message, type = "success") {

        let toast = document.createElement("div");

        toast.className = "custom-toast " + (type === "success" ? "toast-success" : "toast-error");

        toast.innerHTML = message;

        document.getElementById("toastBox").appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 2500);

    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>