<?php

include("../../config/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

$jobs = null;
$recruiter_id = 0;
$totalPages = 0;
$page = 1;

if ($user_id) {

    $stmt = $conn->prepare("SELECT RecruiterID FROM recruiters WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $rec = $stmt->get_result();

    if ($rec && $rec->num_rows > 0) {
        $recruiter_id = $rec->fetch_assoc()['RecruiterID'];
    }
    $stmt->close();

    /* ================= PAGINATION ================= */
    $limit = 5;

    $page = isset($_GET['p']) ? (int) $_GET['p'] : 1;
    $page = max(1, $page);

    $offset = ($page - 1) * $limit;

    /* TOTAL COUNT */
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM jobs WHERE recruiter_id = ?");
    $stmt->bind_param("i", $recruiter_id);
    $stmt->execute();
    $totalRow = $stmt->get_result()->fetch_assoc();
    $totalJobs = $totalRow['total'];
    $stmt->close();

    $totalPages = ceil($totalJobs / $limit);

    /* PAGINATED DATA */
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE recruiter_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $recruiter_id, $limit, $offset);
    $stmt->execute();
    $jobs = $stmt->get_result();
}
?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold">Manage Jobs</h3>
        <p class="text-muted">View, edit and manage your posted jobs</p>
    </div>

    <!-- CARD WRAPPER -->
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <!-- HEADER ROW -->
            <div class="p-3 border-bottom fw-bold d-flex bg-light">
                <div class="col">Job Title</div>
                <div class="col">Company</div>
                <div class="col">Type</div>
                <div class="col">Salary</div>
                <div class="col">Status</div>
                <div class="col text-end">Action</div>
            </div>

            <!-- DATA ROWS -->
            <?php if ($jobs && $jobs->num_rows > 0): ?>

                <?php while ($job = $jobs->fetch_assoc()): ?>

                    <div class="p-3 border-bottom d-flex align-items-center" id="job-<?= $job['JobID'] ?>">

                        <!-- TITLE -->
                        <div class="col">
                            <h6 class="mb-0"><?= htmlspecialchars($job['title']) ?></h6>
                        </div>

                        <!-- COMPANY -->
                        <div class="col">
                            <?= htmlspecialchars($job['company']) ?>
                        </div>

                        <!-- TYPE -->
                        <div class="col">
                            <?= htmlspecialchars($job['job_type']) ?>
                        </div>

                        <!-- SALARY -->
                        <div class="col">
                            <?= htmlspecialchars($job['salary']) ?>
                        </div>

                        <!-- STATUS -->
                        <div class="col">

                            <?php
                            $status = $job['admin_status'] ?? 'pending';
                            ?>

                            <?php if ($status == 'pending'): ?>

                                <span class="badge bg-warning">Pending</span>

                            <?php elseif ($status == 'approved'): ?>

                                <span class="badge bg-success">Approved</span>

                            <?php elseif ($status == 'rejected'): ?>

                                <span class="badge bg-danger">Rejected</span>

                            <?php else: ?>

                                <span class="badge bg-secondary">Unknown</span>

                            <?php endif; ?>

                        </div>

                        <!-- ACTION -->
                        <div class="col text-end">

                            <!-- EDIT -->
                            <button class="btn btn-sm btn-outline-primary me-1" onclick='openEdit(<?= json_encode($job) ?>)'>
                                Edit
                            </button>

                            <!-- DELETE -->
                            <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?= $job['JobID'] ?>)">
                                Delete
                            </button>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="text-center py-5 text-muted">
                    <h5>No Jobs Found</h5>
                    <p>Create your first job from Post Job module</p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<!-- PAGINATION -->
<?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-center mt-3">

        <nav>
            <ul class="pagination">

                <!-- PREVIOUS -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="recruiter.php?page=manage_jobs&p=<?= $page - 1 ?>">
                        Previous
                    </a>
                </li>

                <!-- NUMBERS -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">

                        <a class="page-link" href="recruiter.php?page=manage_jobs&p=<?= $i ?>">
                            <?= $i ?>
                        </a>

                    </li>

                <?php endfor; ?>

                <!-- NEXT -->
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="recruiter.php?page=manage_jobs&p=<?= $page + 1 ?>">
                        Next
                    </a>
                </li>

            </ul>
        </nav>

    </div>
<?php endif; ?>

<div class="modal fade" id="editJobModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit Job</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="edit_job_id">

                <input type="text" id="edit_title" class="form-control mb-2" placeholder="Title">
                <input type="text" id="edit_company" class="form-control mb-2" placeholder="Company">
                <input type="text" id="edit_location" class="form-control mb-2" placeholder="Location">
                <input type="text" id="edit_salary" class="form-control mb-2" placeholder="Salary">

                <select id="edit_job_type" class="form-control mb-2">
                    <option>Full Time</option>
                    <option>Part Time</option>
                    <option>Remote</option>
                    <option>Internship</option>
                </select>

                <select id="edit_status" class="form-control mb-2">
                    <option value="Active">Active</option>
                    <option value="Closed">Closed</option>
                </select>

                <textarea id="edit_description" class="form-control" placeholder="Description"></textarea>

            </div>

            <div class="modal-footer">
                <button class="btn btn-primary w-100" onclick="updateJob()">
                    Update Job
                </button>
            </div>

        </div>
    </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal fade" id="deleteJobModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Job</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <p class="mb-0">
                    Are you sure you want to delete this job?
                </p>

                <small class="text-danger">
                    This action cannot be undone.
                </small>

            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button class="btn btn-danger" onclick="deleteJobConfirmed()">
                    Delete
                </button>

            </div>

        </div>
    </div>
</div>

<div id="toastBox"></div>

<style>
    .toast-box {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 18px;
        border-radius: 8px;
        color: #fff;
        display: none;
        z-index: 9999;
    }

    .toast-success {
        background: #28a745;
    }

    .toast-error {
        background: #dc3545;
    }
</style>

<script>

    function openEdit(job) {

        document.getElementById("edit_job_id").value = job.JobID;
        document.getElementById("edit_title").value = job.title || "";
        document.getElementById("edit_company").value = job.company || "";
        document.getElementById("edit_location").value = job.location || "";
        document.getElementById("edit_salary").value = job.salary || "";
        document.getElementById("edit_status").value = job.status || "Active";
        document.getElementById("edit_description").value = job.description || "";

        // SAFE job type match
        let select = document.getElementById("edit_job_type");

        let match = Array.from(select.options).find(opt =>
            opt.value.toLowerCase().trim() === (job.job_type || "").toLowerCase().trim()
        );

        select.value = match ? match.value : "Full Time";

        new bootstrap.Modal(document.getElementById("editJobModal")).show();
    }




    /* UPDATE */
    function updateJob() {

        let formData = new FormData();

        formData.append("JobID", document.getElementById("edit_job_id").value);
        formData.append("title", document.getElementById("edit_title").value);
        formData.append("company", document.getElementById("edit_company").value);
        formData.append("location", document.getElementById("edit_location").value);
        formData.append("salary", document.getElementById("edit_salary").value);
        formData.append("job_type", document.getElementById("edit_job_type").value);
        formData.append("status", document.getElementById("edit_status").value);
        formData.append("description", document.getElementById("edit_description").value);

        fetch("../../actions/recruiter/update_job.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                showToast(data.message, data.status);

                if (data.status === "success") {
                    setTimeout(() => location.reload(), 800);
                }

            })
            .catch(err => {
                showToast("Update failed", "error");
            });
    }


    /* DELETE */

    let deleteJobId = null;
    let deleteModal = null;

    document.addEventListener("DOMContentLoaded", function () {
        deleteModal = new bootstrap.Modal(
            document.getElementById("deleteJobModal")
        );
    });

    function confirmDelete(id) {

        deleteJobId = id;
        if (deleteModal) {
            deleteModal.show();
        }

    }

    function deleteJobConfirmed() {

        fetch("../../actions/recruiter/delete_job.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "JobID=" + deleteJobId
        })
            .then(res => res.json())
            .then(data => {

                deleteModal.hide();

                showToast(data.message, data.status);

                if (data.status === "success") {

                    let row = document.getElementById("job-" + deleteJobId);

                    if (row) {
                        row.remove();
                    }

                    setTimeout(() => {
                        location.reload();
                    }, 500);
                }

            });

    }


    /* TOAST */
    function showToast(msg, type = "success") {

        let box = document.createElement("div");

        box.innerText = msg;
        box.style.position = "fixed";
        box.style.top = "20px";
        box.style.right = "20px";
        box.style.padding = "12px 18px";
        box.style.color = "#fff";
        box.style.borderRadius = "8px";
        box.style.zIndex = "9999";
        box.style.background = (type === "success") ? "#28a745" : "#dc3545";

        document.body.appendChild(box);

        setTimeout(() => box.remove(), 2000);
    }

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>