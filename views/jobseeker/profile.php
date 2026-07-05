<?php
include("../../config/db.php");

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    die("User not logged in");
}

$user = [
    "first_name" => "",
    "last_name" => "",
    "email" => "",
    "phone" => "",
    "city" => "",
    "address" => "",
    "skills" => ""
];

$jobseeker_id = 0;
$education_list = [];
$experience_list = [];

/* =========================
   GET JOBSEEKER (prepared statement)
========================= */
$stmt = $conn->prepare("SELECT * FROM jobseeker WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$sql = $stmt->get_result();

if ($sql && $sql->num_rows > 0) {

    $user = $sql->fetch_assoc();
    $jobseeker_id = (int) $user["JobSeekerID"];

    /* =========================
       LOAD EXISTING EDUCATION
    ========================= */
    $eduStmt = $conn->prepare("SELECT * FROM education WHERE jobseeker_id = ? ORDER BY id ASC");
    $eduStmt->bind_param("i", $jobseeker_id);
    $eduStmt->execute();
    $eduResult = $eduStmt->get_result();

    while ($row = $eduResult->fetch_assoc()) {
        $education_list[] = $row;
    }

    /* =========================
       LOAD EXISTING EXPERIENCE
    ========================= */
    $expStmt = $conn->prepare("SELECT * FROM experience WHERE jobseeker_id = ? ORDER BY id ASC");
    $expStmt->bind_param("i", $jobseeker_id);
    $expStmt->execute();
    $expResult = $expStmt->get_result();

    while ($row = $expResult->fetch_assoc()) {
        $experience_list[] = $row;
    }
}
?>

<style>
    .profile-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
    }

    .hidden {
        display: none;
    }

    .item-card {
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        background: #fff;
    }

    /* ===== Toast Notification ===== */
    #toastContainer {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .toast-box {
        min-width: 260px;
        max-width: 340px;
        padding: 14px 18px;
        border-radius: 10px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .18);
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transform: translateX(40px);
        transition: opacity .3s ease, transform .3s ease;
    }

    .toast-box.show {
        opacity: 1;
        transform: translateX(0);
    }

    .toast-box.success {
        background: #28a745;
    }

    .toast-box.error {
        background: #dc3545;
    }

    .toast-icon {
        font-size: 18px;
        line-height: 1;
    }
</style>

<div id="toastContainer"></div>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Build Your Profile
            </h2>

            <p class="text-muted">
                Complete your profile to apply for jobs.
            </p>

        </div>

    </div>

    <form id="profileForm" method="POST">

        <div class="card profile-card mb-4">

            <div class="card-body">

                <h4 class="section-title mb-4">
                    Personal Information
                </h4>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>First Name</label>
                        <input type="text" class="form-control" name="first_name"
                            value="<?= htmlspecialchars($user['first_name']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Last Name</label>
                        <input type="text" class="form-control" name="last_name"
                            value="<?= htmlspecialchars($user['last_name']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email"
                            value="<?= htmlspecialchars($user['email']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone"
                            value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>City</label>
                        <input type="text" class="form-control" name="city"
                            value="<?= htmlspecialchars($user['city']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Address</label>
                        <input type="text" class="form-control" name="address"
                            value="<?= htmlspecialchars($user['address']) ?>">
                    </div>

                    <div class="col-12">
                        <label>Skills</label>
                        <textarea class="form-control" rows="4"
                            name="skills"><?= htmlspecialchars($user['skills']) ?></textarea>
                    </div>

                </div>

            </div>

        </div>

        <!-- ===================== EDUCATION ===================== -->

        <div class="card profile-card mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="section-title mb-0">
                        Education
                    </h4>

                    <button type="button" class="btn btn-primary btn-sm" onclick="toggleEducationForm()">
                        + Add Education
                    </button>

                </div>

                <!-- Education Form -->

                <div id="educationForm" class="hidden">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Degree</label>
                            <input type="text" id="degree" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Institute</label>
                            <input type="text" id="institute" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Marks</label>
                            <input type="text" id="marks" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>CGPA</label>
                            <input type="text" id="cgpa" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Year</label>
                            <input type="number" id="year" class="form-control">
                        </div>

                    </div>

                    <div class="text-end">
                        <button class="btn btn-success" type="button" onclick="saveEducation()">
                            Save Education
                        </button>
                    </div>

                    <hr>

                </div>

                <!-- Education Cards (existing + newly added) -->

                <div id="educationList">

                    <?php foreach ($education_list as $edu): ?>
                        <div class="item-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <h5><?= htmlspecialchars($edu['degree']) ?></h5>
                                    <p class="mb-1"><?= htmlspecialchars($edu['institute']) ?></p>
                                    <small>
                                        Marks : <?= htmlspecialchars($edu['marks']) ?>
                                        |
                                        CGPA : <?= htmlspecialchars($edu['cgpa']) ?>
                                        |
                                        Year : <?= htmlspecialchars($edu['edu_year']) ?>
                                    </small>
                                </div>

                                <div>
                                    <button class="btn btn-warning btn-sm" onclick="editEducation(this)">Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteEducation(this)">Delete</button>
                                </div>

                            </div>

                            <input type="hidden" name="degree[]" value="<?= htmlspecialchars($edu['degree']) ?>">
                            <input type="hidden" name="institute[]" value="<?= htmlspecialchars($edu['institute']) ?>">
                            <input type="hidden" name="marks[]" value="<?= htmlspecialchars($edu['marks']) ?>">
                            <input type="hidden" name="cgpa[]" value="<?= htmlspecialchars($edu['cgpa']) ?>">
                            <input type="hidden" name="edu_year[]" value="<?= htmlspecialchars($edu['edu_year']) ?>">

                        </div>
                    <?php endforeach; ?>

                </div>

            </div>

        </div>

        <!-- ================= EXPERIENCE ================= -->

        <div class="card profile-card mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4 class="section-title mb-0">
                        Experience
                    </h4>

                    <button type="button" class="btn btn-primary btn-sm" onclick="toggleExperienceForm()">
                        + Add Experience
                    </button>

                </div>

                <!-- Experience Form -->

                <div id="experienceForm" class="hidden">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Company</label>
                            <input type="text" id="company" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Role</label>
                            <input type="text" id="role" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>From Date</label>
                            <input type="date" id="from" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>To Date</label>
                            <input type="date" id="to" class="form-control">
                        </div>

                        <div class="col-12 mb-3">
                            <label>Description</label>
                            <textarea id="description" class="form-control" rows="4"></textarea>
                        </div>

                    </div>

                    <div class="text-end">
                        <button class="btn btn-success" type="button" onclick="saveExperience()">
                            Save Experience
                        </button>
                    </div>

                    <hr>

                </div>

                <!-- Experience Cards (existing + newly added) -->

                <div id="experienceList">

                    <?php foreach ($experience_list as $exp): ?>
                        <div class="item-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <h5><?= htmlspecialchars($exp['role']) ?></h5>
                                    <p class="mb-1"><?= htmlspecialchars($exp['company']) ?></p>
                                    <small>
                                        <?= htmlspecialchars($exp['from_date']) ?> - <?= htmlspecialchars($exp['to_date']) ?>
                                    </small>
                                    <p class="mt-2"><?= htmlspecialchars($exp['job_description']) ?></p>
                                </div>

                                <div>
                                    <button class="btn btn-warning btn-sm" onclick="editExperience(this)">Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteExperience(this)">Delete</button>
                                </div>

                            </div>

                            <input type="hidden" name="company[]" value="<?= htmlspecialchars($exp['company']) ?>">
                            <input type="hidden" name="role[]" value="<?= htmlspecialchars($exp['role']) ?>">
                            <input type="hidden" name="from_date[]" value="<?= htmlspecialchars($exp['from_date']) ?>">
                            <input type="hidden" name="to_date[]" value="<?= htmlspecialchars($exp['to_date']) ?>">
                            <input type="hidden" name="job_description[]" value="<?= htmlspecialchars($exp['job_description']) ?>">

                        </div>
                    <?php endforeach; ?>

                </div>

            </div>

        </div>

        <button type="submit" class="btn btn-success" id="saveProfile">
            Save Profile
        </button>

    </form>

    <script>

        /* ===== Toast helper ===== */
        function showToast(message, type = "success") {

            const container = document.getElementById("toastContainer");

            const toast = document.createElement("div");
            toast.className = "toast-box " + type;

            const icon = type === "success" ? "✔" : "✖";

            toast.innerHTML = `<span class="toast-icon">${icon}</span><span>${message}</span>`;

            container.appendChild(toast);

            // trigger enter animation
            requestAnimationFrame(() => {
                toast.classList.add("show");
            });

            // auto remove after 3 seconds
            setTimeout(() => {
                toast.classList.remove("show");
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function toggleEducationForm() {
            document.getElementById("educationForm").classList.toggle("hidden");
        }

        function saveEducation() {

            let degree = document.getElementById("degree").value.trim();
            let institute = document.getElementById("institute").value.trim();
            let marks = document.getElementById("marks").value.trim();
            let cgpa = document.getElementById("cgpa").value.trim();
            let year = document.getElementById("year").value.trim();

            if (degree == "" || institute == "") {
                showToast("Degree and Institute are required", "error");
                return;
            }

            let html = `
    <div class="item-card">
        <div class="d-flex justify-content-between">
            <div>
                <h5>${degree}</h5>
                <p class="mb-1">${institute}</p>
                <small>Marks : ${marks} | CGPA : ${cgpa} | Year : ${year}</small>
            </div>
            <div>
                <button class="btn btn-warning btn-sm" onclick="editEducation(this)">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="deleteEducation(this)">Delete</button>
            </div>
        </div>
        <input type="hidden" name="degree[]" value="${degree}">
        <input type="hidden" name="institute[]" value="${institute}">
        <input type="hidden" name="marks[]" value="${marks}">
        <input type="hidden" name="cgpa[]" value="${cgpa}">
        <input type="hidden" name="edu_year[]" value="${year}">
    </div>
    `;

            document.getElementById("educationList").insertAdjacentHTML("beforeend", html);
            clearEducation();
            document.getElementById("educationForm").classList.add("hidden");
        }

        function editEducation(btn) {

            let card = btn.closest(".item-card");

            document.getElementById("degree").value = card.querySelector("input[name='degree[]']").value;
            document.getElementById("institute").value = card.querySelector("input[name='institute[]']").value;
            document.getElementById("marks").value = card.querySelector("input[name='marks[]']").value;
            document.getElementById("cgpa").value = card.querySelector("input[name='cgpa[]']").value;
            document.getElementById("year").value = card.querySelector("input[name='edu_year[]']").value;

            card.remove();

            document.getElementById("educationForm").classList.remove("hidden");
        }

        function deleteEducation(btn) {
            btn.closest(".item-card").remove();
        }

        function clearEducation() {
            document.getElementById("degree").value = "";
            document.getElementById("institute").value = "";
            document.getElementById("marks").value = "";
            document.getElementById("cgpa").value = "";
            document.getElementById("year").value = "";
        }

        function toggleExperienceForm() {
            document.getElementById("experienceForm").classList.toggle("hidden");
        }

        function saveExperience() {

            let company = document.getElementById("company").value.trim();
            let role = document.getElementById("role").value.trim();
            let from = document.getElementById("from").value;
            let to = document.getElementById("to").value;
            let description = document.getElementById("description").value.trim();

            if (company == "" || role == "") {
                showToast("Company and Role are required", "error");
                return;
            }

            let html = `
    <div class="item-card">
        <div class="d-flex justify-content-between">
            <div>
                <h5>${role}</h5>
                <p class="mb-1">${company}</p>
                <small>${from} - ${to}</small>
                <p class="mt-2">${description}</p>
            </div>
            <div>
                <button class="btn btn-warning btn-sm" onclick="editExperience(this)">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="deleteExperience(this)">Delete</button>
            </div>
        </div>
        <input type="hidden" name="company[]" value="${company}">
        <input type="hidden" name="role[]" value="${role}">
        <input type="hidden" name="from_date[]" value="${from}">
        <input type="hidden" name="to_date[]" value="${to}">
        <input type="hidden" name="job_description[]" value="${description}">
    </div>
    `;

            document.getElementById("experienceList").insertAdjacentHTML("beforeend", html);
            clearExperience();
            document.getElementById("experienceForm").classList.add("hidden");
        }

        function editExperience(btn) {

            let card = btn.closest(".item-card");

            document.getElementById("company").value = card.querySelector("input[name='company[]']").value;
            document.getElementById("role").value = card.querySelector("input[name='role[]']").value;
            document.getElementById("from").value = card.querySelector("input[name='from_date[]']").value;
            document.getElementById("to").value = card.querySelector("input[name='to_date[]']").value;
            document.getElementById("description").value = card.querySelector("input[name='job_description[]']").value;

            card.remove();

            document.getElementById("experienceForm").classList.remove("hidden");
        }

        function deleteExperience(btn) {
            btn.closest(".item-card").remove();
        }

        function clearExperience() {
            document.getElementById("company").value = "";
            document.getElementById("role").value = "";
            document.getElementById("from").value = "";
            document.getElementById("to").value = "";
            document.getElementById("description").value = "";
        }

        document.getElementById("profileForm").addEventListener("submit", function (e) {

            e.preventDefault();

            let formData = new FormData(this);

            fetch("../../actions/jobseeker/save_profile.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {

                    showToast(data.message, data.status === "success" ? "success" : "error");

                    if (data.status === "success") {
                        setTimeout(() => location.reload(), 1200);
                    }

                })
                .catch(err => {
                    console.log(err);
                    showToast("Server Error", "error");
                });

        });

    </script>

</div>