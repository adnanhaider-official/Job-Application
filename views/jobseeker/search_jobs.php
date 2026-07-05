<?php include("../../config/db.php"); ?>

<div class="container py-4">

    <!-- SEARCH BAR -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <input type="text" id="searchBox" class="form-control form-control-lg"
                placeholder="Search jobs by title, location, company...">
        </div>
    </div>

    <!-- RESULTS -->
    <div class="row g-3" id="jobResults"></div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-4" id="pagination"></div>

</div>

<!-- ================= MODAL ================= -->
<div id="jobModal" class="modal-overlay" style="display:none;">

    <div class="modal-box">

        <!-- HEADER -->
        <div class="modal-header">
            <div>
                <h5 id="m_title" class="mb-0"></h5>
                <small class="text-muted" id="m_company"></small>
            </div>
        </div>

        <hr>

        <!-- INFO GRID -->
        <div class="modal-info">
            <div><b> Location: </b> <span id="m_location"></span></div>
            <div><b>Salary: </b> <span id="m_salary"></span></div>
            <div><b>Type: </b> <span id="m_type"></span></div>
        </div>

        <hr>

        <!-- DESCRIPTION (SCROLLABLE) -->
        <div class="modal-description">
            <h6 class="mb-2">Job Description</h6>
            <p id="m_description"></p>
        </div>

        <!-- APPLY BUTTON -->
        <button id="applyBtn" class="btn btn-success btn-sm w-100 mt-3">
            Apply Now
        </button>

        <button class="btn btn-light btn-sm w-100 mt-2 border" onclick="closeModal()">
            Close
        </button>

    </div>

</div>

<!-- ================= STYLE ================= -->
<style>

body {
    background: #f6f7fb;
}

/* CARDS */
.job-card{
    background:#fff;
    border-radius:12px;
    padding:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    transition:0.2s;
    height:100%;
    display:flex;
    flex-direction:column;
}

.job-card:hover{
    transform:translateY(-3px);
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.job-title{
    font-size:18px;
    font-weight:600;
}

.job-meta{
    font-size:13px;
    color:#666;
}

.badge-soft{
    display:inline-block;
    padding:5px 10px;
    font-size:12px;
    border-radius:20px;
    background:#eef2ff;
    color:#4f46e5;
    width:auto;   /* ⭐ FIX your issue */
}

.job-footer{
    margin-top:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* MODAL */
.modal-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.modal-box{
    background:#fff;
    width:450px;
    max-width:92%;
    padding:20px;
    border-radius:14px;

    /* ⭐ IMPORTANT FIX */
    max-height:85vh;
    display:flex;
    flex-direction:column;
    overflow:hidden;
}

.modal-header h5{
    font-weight:600;
}

.info{
    margin-bottom:6px;
}
.modal-description{
    flex:1;
    overflow-y:auto;
    max-height:45vh;
    padding-right:6px;
    font-size:14px;
    color:#555;
    line-height:1.5;
}

</style>

<script>

let selectedJob = null;

/* INIT */
document.addEventListener("DOMContentLoaded", function(){
    loadJobs(1, "");

    document.getElementById("searchBox").addEventListener("keyup", function(){
        loadJobs(1, this.value);
    });
});

/* LOAD JOBS */
function loadJobs(page, search){

    fetch("../../actions/jobseeker/live_search_jobs.php", {
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"page="+page+"&search="+encodeURIComponent(search)
    })
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("jobResults").innerHTML = data.html;
        document.getElementById("pagination").innerHTML = data.pagination;
    });
}

/* PAGINATION */
function goToPage(p){
    loadJobs(p, document.getElementById("searchBox").value);
}

/* OPEN MODAL */
function openJobModal(job){

    selectedJob = job;

    document.getElementById("m_title").innerText = job.title;
    document.getElementById("m_company").innerText = job.company_name;
    document.getElementById("m_location").innerText = job.location;
    document.getElementById("m_salary").innerText = job.salary;
    document.getElementById("m_type").innerText = job.job_type;
    document.getElementById("m_description").innerText = job.description;

    document.getElementById("jobModal").style.display = "flex";

    let btn = document.getElementById("applyBtn");
    btn.disabled = false;
    btn.innerText = "Apply Now";
    btn.className = "btn btn-success btn-sm w-100";
}

/* CLOSE MODAL */
function closeModal(){
    document.getElementById("jobModal").style.display = "none";
}

/* APPLY JOB */
document.getElementById("applyBtn").addEventListener("click", function(){

    if(!selectedJob){
        alert("No job selected");
        return;
    }

    let btn = this;
    btn.disabled = true;
    btn.innerText = "Applying...";

    fetch("../../actions/jobseeker/apply_job.php", {
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"job_id="+selectedJob.JobID
    })
    .then(res=>res.json())
    .then(data=>{

        showToast(data.message, data.status);

        if(data.status==="success"){
            btn.innerText="Applied ✓";
            btn.classList.remove("btn-success");
            btn.classList.add("btn-secondary");

            setTimeout(()=>closeModal(),800);
        } else {
            btn.disabled=false;
            btn.innerText="Apply Now";
        }
    });
});

/* TOAST */
function showToast(msg,type){

    let t=document.createElement("div");
    t.innerText=msg;
    t.style.position="fixed";
    t.style.top="20px";
    t.style.right="20px";
    t.style.padding="10px 15px";
    t.style.borderRadius="5px";
    t.style.color="#fff";
    t.style.zIndex="99999";
    t.style.background = type==="success" ? "#28a745" : "#dc3545";

    document.body.appendChild(t);
    setTimeout(()=>t.remove(),2000);
}

</script>