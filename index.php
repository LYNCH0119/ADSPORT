<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Portfolio | CRUD Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background: #f8f9fa; }
    .card { box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
    .modal-header { background-color: #0d6efd; color: white; }
  </style>
</head>
<body>
<div class="container py-5">
  <h1 class="text-center mb-4">My Online Portfolio</h1>

  <!-- ===================== SKILLS SECTION ===================== -->
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Skills</h5>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#skillModal" onclick="openSkillModal()">Add Skill</button>
    </div>
    <div class="card-body">
      <ul id="skill-list" class="list-group"></ul>
    </div>
  </div>

  <!-- ===================== PROJECTS SECTION ===================== -->
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Projects</h5>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#projectModal" onclick="openProjectModal()">Add Project</button>
    </div>
    <div class="card-body">
      <div id="project-list" class="row"></div>
    </div>
  </div>

  <!-- ===================== HOBBIES SECTION ===================== -->
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Hobbies</h5>
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#hobbyModal" onclick="openHobbyModal()">Add Hobby</button>
    </div>
    <div class="card-body">
      <ul id="hobby-list" class="list-group"></ul>
    </div>
  </div>
</div>

<!-- ===================== SKILL MODAL ===================== -->
<div class="modal fade" id="skillModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="skillForm" class="modal-content">
      <div class="modal-header">
        <h5 id="skillModalLabel">Add Skill</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="skill_id">
        <div class="mb-3">
          <label>Skill Name</label>
          <input type="text" id="skills" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================== PROJECT MODAL ===================== -->
<div class="modal fade" id="projectModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="projectForm" class="modal-content">
      <div class="modal-header">
        <h5 id="projectModalLabel">Add Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="proj_id">
        <div class="mb-3">
          <label>Project Name</label>
          <input type="text" id="project" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Title</label>
          <input type="text" id="title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Description</label>
          <textarea id="desciption" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================== HOBBY MODAL ===================== -->
<div class="modal fade" id="hobbyModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="hobbyForm" class="modal-content">
      <div class="modal-header">
        <h5 id="hobbyModalLabel">Add Hobby</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="hob_id">
        <div class="mb-3">
          <label>Hobby Name</label>
          <input type="text" id="hobName" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Description</label>
          <textarea id="descript" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const info_id = 1; // for now, static user

// ------------------ LOAD DATA ------------------
async function loadAll() {
  await Promise.all([loadSkills(), loadProjects(), loadHobbies()]);
}

async function loadSkills() {
  const res = await fetch(`api/skill_api.php?action=read&info_id=${info_id}`);
  const data = await res.json();
  const list = document.getElementById("skill-list");
  list.innerHTML = "";
  data.forEach(s => {
    list.innerHTML += `
      <li class="list-group-item d-flex justify-content-between">
        ${s.skills}
        <span>
          <button class="btn btn-sm btn-warning me-1" onclick='editSkill(${s.skill_id},"${s.skills}")'>Edit</button>
          <button class="btn btn-sm btn-danger" onclick='deleteSkill(${s.skill_id})'>Del</button>
        </span>
      </li>`;
  });
}

async function loadProjects() {
  const res = await fetch(`api/project_api.php?action=read&info_id=${info_id}`);
  const data = await res.json();
  const list = document.getElementById("project-list");
  list.innerHTML = "";
  data.forEach(p => {
    list.innerHTML += `
      <div class="col-md-4 mb-3">
        <div class="card p-3">
          <h5>${p.title}</h5>
          <p>${p.desciption}</p>
          <button class="btn btn-sm btn-warning" onclick='editProject(${p.proj_id},"${p.project}","${p.title}","${p.desciption.replace(/'/g, "\\'")}")'>Edit</button>
          <button class="btn btn-sm btn-danger" onclick='deleteProject(${p.proj_id})'>Delete</button>
        </div>
      </div>`;
  });
}

async function loadHobbies() {
  const res = await fetch(`api/hobbies_api.php?action=read&info_id=${info_id}`);
  const data = await res.json();
  const list = document.getElementById("hobby-list");
  list.innerHTML = "";
  data.forEach(h => {
    list.innerHTML += `
      <li class="list-group-item d-flex justify-content-between">
        <div><strong>${h.hobName}</strong>: ${h.descript}</div>
        <span>
          <button class="btn btn-sm btn-warning me-1" onclick='editHobby(${h.hob_id},"${h.hobName}","${h.descript.replace(/'/g,"\\'")}")'>Edit</button>
          <button class="btn btn-sm btn-danger" onclick='deleteHobby(${h.hob_id})'>Del</button>
        </span>
      </li>`;
  });
}

// ------------------ CREATE / UPDATE ------------------
document.getElementById("skillForm").onsubmit = async e => {
  e.preventDefault();
  const id = document.getElementById("skill_id").value;
  const payload = { info_id, skills: document.getElementById("skills").value };
  const url = `api/skill_api.php?action=${id ? "update&id="+id : "create"}`;
  await fetch(url, { method:"POST", headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) });
  bootstrap.Modal.getInstance(document.getElementById("skillModal")).hide();
  loadSkills();
};

document.getElementById("projectForm").onsubmit = async e => {
  e.preventDefault();
  const id = document.getElementById("proj_id").value;
  const payload = {
    info_id,
    project: project.value,
    title: title.value,
    desciption: desciption.value
  };
  const url = `api/project_api.php?action=${id ? "update&id="+id : "create"}`;
  await fetch(url, { method:"POST", headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) });
  bootstrap.Modal.getInstance(document.getElementById("projectModal")).hide();
  loadProjects();
};

document.getElementById("hobbyForm").onsubmit = async e => {
  e.preventDefault();
  const id = document.getElementById("hob_id").value;
  const payload = {
    info_id,
    hobName: hobName.value,
    descript: descript.value
  };
  const url = `api/hobbies_api.php?action=${id ? "update&id="+id : "create"}`;
  await fetch(url, { method:"POST", headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload) });
  bootstrap.Modal.getInstance(document.getElementById("hobbyModal")).hide();
  loadHobbies();
};

// ------------------ EDIT + DELETE ------------------
function openSkillModal(){ skill_id.value=""; skills.value=""; }
function openProjectModal(){ proj_id.value=""; project.value=""; title.value=""; desciption.value=""; }
function openHobbyModal(){ hob_id.value=""; hobName.value=""; descript.value=""; }

function editSkill(id, skill) {
  skill_id.value = id; skills.value = skill;
  new bootstrap.Modal('#skillModal').show();
}
async function deleteSkill(id){
  if(confirm("Delete this skill?")){
    await fetch(`api/skill_api.php?action=delete&id=${id}`);
    loadSkills();
  }
}

function editProject(id, projectName, titleText, desc) {
  proj_id.value = id; project.value = projectName; title.value = titleText; desciption.value = desc;
  new bootstrap.Modal('#projectModal').show();
}
async function deleteProject(id){
  if(confirm("Delete this project?")){
    await fetch(`api/project_api.php?action=delete&id=${id}`);
    loadProjects();
  }
}

function editHobby(id, name, desc){
  hob_id.value = id; hobName.value = name; descript.value = desc;
  new bootstrap.Modal('#hobbyModal').show();
}
async function deleteHobby(id){
  if(confirm("Delete this hobby?")){
    await fetch(`api/hobbies_api.php?action=delete&id=${id}`);
    loadHobbies();
  }
}

// ------------------ INIT ------------------
loadAll();
</script>
</body>
</html>
