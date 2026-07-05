<?php

include("../../config/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

/* GET RECRUITER (safe) */
$stmt = $conn->prepare("SELECT RecruiterID FROM recruiters WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rec = $stmt->get_result()->fetch_assoc();
$rid = $rec['RecruiterID'] ?? 0;
$stmt->close();

$limit = 5;

$page = isset($_GET['app_page']) ? (int) $_GET['app_page'] : 1;
$page = max(1, $page);

$offset = ($page - 1) * $limit;

/* TOTAL RECORDS */
$stmt = $conn->prepare("
    SELECT COUNT(*) as total
    FROM applications
    JOIN jobs ON jobs.JobID = applications.job_id
    WHERE jobs.recruiter_id = ?
");
$stmt->bind_param("i", $rid);
$stmt->execute();
$totalApplications = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$totalPages = ceil($totalApplications / $limit);

/* GET APPLICATIONS */
$stmt = $conn->prepare("
    SELECT
        applications.ApplicationID,
        applications.status,
        applications.applied_at,
        applications.resume_snapshot,
        jobseeker.first_name,
        jobseeker.email,
        jobs.title AS job_title
    FROM applications
    JOIN jobseeker ON jobseeker.JobSeekerID = applications.jobseeker_id
    JOIN jobs ON jobs.JobID = applications.job_id
    WHERE jobs.recruiter_id = ?
    ORDER BY applications.applied_at DESC
    LIMIT ? OFFSET ?
");
$stmt->bind_param("iii", $rid, $limit, $offset);
$stmt->execute();
$applications = $stmt->get_result();
?>

<div class="container mt-4">

    <div class="mb-4">
        <h3 class="fw-bold">View Applications</h3>
        <p class="text-muted">
            View and manage applications received for your jobs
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

            <?php if ($applications->num_rows === 0): ?>

                <div class="text-center py-5 text-muted">
                    <h5>No Applications Yet</h5>
                </div>

            <?php else: ?>

                <?php while ($app = $applications->fetch_assoc()): ?>

                    <div class="p-3 border-bottom d-flex align-items-center">

                        <div class="col">
                            <div class="fw-semibold"><?= htmlspecialchars($app['first_name']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($app['email']) ?></small>
                        </div>

                        <div class="col">
                            <?= htmlspecialchars($app['job_title']) ?>
                        </div>

                        <div class="col" id="status-<?= $app['ApplicationID'] ?>">
                            <span class="badge bg-secondary">
                                <?= ucfirst(htmlspecialchars($app['status'])) ?>
                            </span>
                        </div>

                        <div class="col text-end d-flex justify-content-end flex-nowrap gap-2">

                            <button class="btn btn-sm btn-outline-primary"
                                onclick="viewCandidate(<?= $app['ApplicationID'] ?>)">
                                View
                            </button>

                            <button class="btn btn-sm btn-outline-success "
                                onclick="updateStatus(<?= $app['ApplicationID'] ?>,'shortlisted')">
                                Shortlist
                            </button>

                            <button class="btn btn-sm btn-outline-danger"
                                onclick="updateStatus(<?= $app['ApplicationID'] ?>,'rejected')">
                                Reject
                            </button>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php endif; ?>

        </div>
    </div>


<?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-center mt-4">

        <nav>
            <ul class="pagination">

                <!-- PREVIOUS -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=view_applications&app_page=<?= $page - 1 ?>">
                        Previous
                    </a>
                </li>

                <!-- PAGE NUMBERS -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=view_applications&app_page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>

                <?php endfor; ?>

                <!-- NEXT -->
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=view_applications&app_page=<?= $page + 1 ?>">
                        Next
                    </a>
                </li>

            </ul>
        </nav>

    </div>
<?php endif; ?>

<div id="toastBox"></div>

<style>
    #toastBox {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
    }

    .toast {
        padding: 10px 15px;
        margin-bottom: 10px;
        color: #fff;
        border-radius: 6px;
        font-size: 14px;
    }

    .toast.success {
        background: #28a745;
    }

    .toast.error {
        background: #dc3545;
    }
</style>

<div class="modal fade" id="candidateModal">

    <div class="modal-dialog modal-dialog-scrollable" style="max-width:550px;">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Candidate Profile</h5>

                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div id="candidateData">
                    Loading...
                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function updateStatus(id, status) {

        fetch("../../actions/recruiter/update_application_status.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "ApplicationID=" + id + "&status=" + status
        })
            .then(res => res.json())
            .then(data => {

                showToast(data.message, data.status);

                if (data.status === "success") {

                    let el = document.getElementById("status-" + id);

                    el.innerHTML =
                        `<span class="badge ${status === 'shortlisted' ? 'bg-success' : 'bg-danger'}">
                    ${status}
                </span>`;
                }
            })
            .catch(err => {
                showToast("Request failed", "error");
            });
    }

    function viewCandidate(id) {

        fetch("../../actions/recruiter/get_candidate.php?id=" + id)
            .then(res => res.json())
            .then(data => {

                if (data.status === "error") {
                    showToast(data.message, "error");
                    return;
                }

                let html = `

        <h4>
            ${data.user.first_name}
            ${data.user.last_name}
        </h4>

        <hr>

        <p><b>Email:</b> ${data.user.email}</p>
        <p><b>Phone:</b> ${data.user.phone ?? ''}</p>
        <p><b>Address:</b> ${data.user.address ?? ''}</p>

        <hr>

        <h5>Education</h5>
        `;

                data.education.forEach(e => {

                    html += `
            <div class="border rounded p-2 mb-2">

                <b>${e.degree}</b><br>

                ${e.institute}<br>

                Year: ${e.edu_year}<br>

                CGPA: ${e.cgpa}

            </div>
            `;
                });

                html += `<h5 class="mt-3">Experience</h5>`;

                data.experience.forEach(exp => {

                    html += `
            <div class="border rounded p-2 mb-2">

                <b>${exp.role}</b><br>

                ${exp.company}<br>

                ${exp.from_date}
                -
                ${exp.to_date}

                <p class="mb-0 mt-2">
                    ${exp.job_description}
                </p>

            </div>
            `;
                });

                if (data.user.resume_snapshot) {
                    html += `

                <hr>

                <div class="d-flex gap-2">

                    <a href="../../uploads/resumes/${data.user.resume_snapshot}"
                    target="_blank"
                    class="btn btn-primary">

                        View Resume

                    </a>

                    <a href="../../uploads/resumes/${data.user.resume_snapshot}"
                    download
                    class="btn btn-success">

                        Download Resume

                    </a>

                </div>
                `;
                }

                document.getElementById("candidateData").innerHTML = html;

                new bootstrap.Modal(
                    document.getElementById("candidateModal")
                ).show();

            });
    }

    /* SAFE TOAST */
    function showToast(message, type = "success") {

        let box = document.getElementById("toastBox");

        if (!box) {
            box = document.createElement("div");
            box.id = "toastBox";
            document.body.appendChild(box);
        }

        let toast = document.createElement("div");

        toast.innerText = message;
        toast.style.padding = "10px 15px";
        toast.style.marginTop = "10px";
        toast.style.color = "#fff";
        toast.style.borderRadius = "6px";
        toast.style.fontSize = "14px";

        toast.style.background = (type === "success") ? "#28a745" : "#dc3545";

        box.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 2500);
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>