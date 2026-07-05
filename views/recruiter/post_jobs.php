<?php include("../../config/db.php"); ?>

<div class="container-fluid">

    <div class="card border rounded-3 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5>Post New Job</h5>
        </div>

        <div class="card-body">

            <form id="jobForm">

                <input type="hidden" name="JobID" id="JobID">

                <div class="row g-3">

                    <div class="col-12">
                        <input type="text" name="title" class="form-control" placeholder="Job Title">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="company" class="form-control" placeholder="Company">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="location" class="form-control" placeholder="Location">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="salary" class="form-control" placeholder="Salary">
                    </div>

                    <div class="col-md-6">
                        <select name="job_type" class="form-control">
                            <option>Full Time</option>
                            <option>Part Time</option>
                            <option>Remote</option>
                            <option>Internship</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <textarea name="description" class="form-control" placeholder="Description"></textarea>
                    </div>

                </div>

                <button class="btn btn-primary mt-3">Save Job</button>

            </form>

        </div>
    </div>

</div>

<!-- TOAST -->
<div id="toastBox"></div>

<!-- STYLE -->
<style>
.toast-box{
    position:fixed;
    top:20px;
    right:20px;
    padding:12px 18px;
    border-radius:8px;
    color:#fff;
    font-size:14px;
    z-index:9999;
    display:none;
}

.toast-success{ background:#28a745; }
.toast-error{ background:#dc3545; }
</style>

<!-- SCRIPT -->
<script>

function showToast(message, type="success"){

    let box = document.getElementById("toastBox");

    box.innerText = message;
    box.className = "toast-box";

    box.classList.add(type === "success" ? "toast-success" : "toast-error");

    box.style.display = "block";

    setTimeout(()=>{
        box.style.display = "none";
    }, 2500);
}

document.getElementById("jobForm").addEventListener("submit", function(e){
    e.preventDefault();

    fetch("../../actions/recruiter/create_job.php", {
        method:"POST",
        body:new FormData(this)
    })
    .then(res=>res.json())
    .then(data=>{

        showToast(data.message, data.status);

        if(data.status === "success"){
            document.getElementById("jobForm").reset();
        }

    })
    .catch(()=>{
        showToast("Something went wrong", "error");
    });

});
</script>