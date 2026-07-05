<?php

include("../../config/db.php");

$user_id = (int) ($_SESSION['user_id'] ?? 0);

$user = [];

if ($user_id > 0) {

    $stmt = $conn->prepare("SELECT * FROM recruiters WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
    }
}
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

<div class="col-12">

    <div class="card border rounded-3 shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-white border-bottom ">
            <h5 class="mb-2 fw-semibold">Company Info</h5>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <form id="recruiterForm">

                <div class="row g-3">

                    <!-- Company Name -->
                    <div class="col-12 ">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" placeholder="Company Name"
                            value="<?= htmlspecialchars($user['company_name'] ?? '') ?>">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Company Email"
                            value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Phone"
                            value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>

                    <!-- Website -->
                    <div class="col-md-6">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" placeholder="Website"
                            value="<?= htmlspecialchars($user['website'] ?? '') ?>">
                    </div>

                    <!-- Address -->
                    <div class="col-md-6">
                        <label class="form-label">Company Address</label>
                        <input type="text" name="company_address" class="form-control" placeholder="Address"
                            value="<?= htmlspecialchars($user['company_address'] ?? '') ?>">
                    </div>

                    <!-- About -->
                    <div class="col-12">
                        <label class="form-label">About Company</label>
                        <textarea name="about_company" class="form-control" rows="4"
                            placeholder="Write about company..."><?= htmlspecialchars($user['about_company'] ?? '') ?></textarea>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">
                        Save Profile
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<div id="toast"></div>


<script>
    document.getElementById("recruiterForm").addEventListener("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch("../../actions/recruiter/save_recruiter.php", {
            method: "POST",
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                showToast(data.message, data.status);

                if (data.status === "success") {
                    setTimeout(() => location.reload(), 1200);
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