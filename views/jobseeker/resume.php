<?php

include("../../config/db.php");

$user_id = (int) ($_SESSION['user_id'] ?? 0);

if (!$user_id) {
    die("User not logged in");
}

$resume = '';

$stmt = $conn->prepare("SELECT resume_file FROM jobseeker WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $row = $res->fetch_assoc()) {
    $resume = $row['resume_file'] ?? '';
}

$path = "../../uploads/resumes/" . $resume;

$hasResume = (!empty($resume) && file_exists($path));
?>

<style>
    .toast-box {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        font-size: 14px;
        display: none;
        z-index: 9999;
    }

    .toast-box.error {
        background: #dc3545;
    }

    .toast-box.show {
        display: block;
    }
</style>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Resume</h5>

        <!-- ================= CURRENT RESUME ================= -->
        <?php if ($hasResume) { ?>

            <div class="alert alert-light border d-flex justify-content-between align-items-center">

                <div>
                    <strong>Current Resume:</strong>
                    <span class="text-muted"><?= htmlspecialchars($resume) ?></span>
                </div>

                <div class="d-flex gap-2">

                    <a href="<?= htmlspecialchars($path) ?>" target="_blank" class="btn btn-sm btn-primary">
                        View
                    </a>

                    <a href="<?= htmlspecialchars($path) ?>" download class="btn btn-sm btn-success">
                        Download
                    </a>

                </div>
            </div>

        <?php } else { ?>

            <div class="alert alert-warning">
                No resume uploaded yet
            </div>

        <?php } ?>

        <!-- ================= UPLOAD FORM ================= -->
        <form id="resumeForm" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <?= $hasResume ? "Replace Resume" : "Upload Resume" ?>
                </label>

                <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
            </div>

            <button type="submit" class="btn btn-dark">
                Save Resume
            </button>

        </form>

    </div>
</div>

<div id="toast" class="toast-box"></div>

<script>
    document.getElementById("resumeForm").addEventListener("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch("../../actions/jobseeker/save_resume.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                if (data.status === "success") {
                    showToast(data.message, "success");

                    setTimeout(() => {
                        location.reload();
                    }, 1000);

                } else {
                    showToast(data.message, "error");
                }

            })
            .catch(() => showToast("Server error", "error"));
    });

    function showToast(msg, type = "success") {
        let toast = document.getElementById("toast");

        toast.innerText = msg;
        toast.className = "toast-box show";

        if (type === "error") {
            toast.style.background = "#dc3545";
        } else {
            toast.style.background = "#28a745";
        }

        setTimeout(() => {
            toast.className = "toast-box";
        }, 2000);
    }
</script>