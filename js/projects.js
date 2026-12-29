const addButton = document.querySelector(".add_project button"); //add new project button
const projects = document.getElementById("projects_grid"); // list of projects
const create_new_project = document.getElementById("create_new_project"); //create new project_dialog
const project_name = document.getElementById("project_name"); //project title
const project_code = document.getElementById("project_code"); //project title
const project_action = document.querySelector(".project_action"); //project action bar


project_name.addEventListener("keyup", function(){
  var modifiedString = project_name.value.replace(/ /g, "_").slice(0, project_code.maxLength);
  project_code.value = modifiedString;

})


projects.addEventListener("click", function(event){
  var project_id = event.target.closest(".project").getAttribute("project-id");
  if(event.target.closest("button[name='close_project']")){
    if(confirm("Cancel this project?")){
      updateProjectStatus(project_id);
    }
    return; //do not open the project
  }
  localStorage.setItem('project_id',project_id);
  localStorage.setItem('current_project',project_id);
  window.location.href="project.php?project_id="+project_id;
})



addButton.addEventListener("click", function(){
  create_new_project.showModal();
  //window.location.href="project_add.php";
})


const search_input = document.querySelector(".search input");

search_input.addEventListener("keyup", function(){
  const xhttp = new XMLHttpRequest();
   xhttp.onload = function() {
        if (xhttp.status >= 200 && xhttp.status < 300) {
           document.querySelector("#projects_grid").innerHTML=this.responseText;
        }
      }   
   
   xhttp.open("GET", "projects_search.php?q="+search_input.value, true);
        xhttp.send();
})

sortButtonsWrap = document.querySelector(".projects_sort");
sortButtonsWrap.addEventListener("click",function(event){
  if(event.target.tagName="BUTTON"){
    buttonName = event.target.name;
    console.log(buttonName);
  }
})

project_action.addEventListener("click", function(event){
  if(event.target.tagName==="BUTTON"){
    if(event.target.name==="new_project"){
        if(project_name.value===""){
          alert("project name can not be empty!!!!");
          project_name.focus();
        } else {
            createNewProject();  
        }
        
    } 
    if(event.target.name==="history_back"){
      create_new_project.close();
    }
  }
})


function createNewProject(){
  const data = new URLSearchParams({
    project_name: project_name.value,
    project_code: project_code.value,
    project_customer: create_new_project.querySelector("[name='customer']").value,
    project_category: document.getElementById("project_category").value,
    project_description: document.getElementById("project_description").value
  });

  const xhttp = new XMLHttpRequest();
  xhttp.onload = function() {
    if (xhttp.status >= 200 && xhttp.status < 300) {
      const bugbuster_messages = {
        created: "\nThe application has been created in BugBuster too.",
        exists: "\nThe application already exists in BugBuster.",
        failed: "\nThe application could not be created in BugBuster!"
      };
      const result = JSON.parse(xhttp.responseText);
      alert("Project has been created successfully!" + (bugbuster_messages[result.bugbuster] || ""));
      window.location.reload(); //show the new project in the list
    } else {
      alert("Project could not be created: " + xhttp.responseText);
    }
  };
  xhttp.onerror = function() {
    alert("Project could not be created");
  };

  xhttp.open("POST", "project_create.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send(data.toString());
}


function updateProjectStatus(projectID){
   const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
    if (xhttp.status >= 200 && xhttp.status < 300) {
        const response = JSON.parse(xhttp.responseText);
        if(response.project_status==="cancelled") {
          alert("Project has been cancelled");
          document.querySelector(".project[project-id='"+projectID+"']").remove(); //remove the project from the list
          return;
        }
        
    } else {
      alert("Project could not be cancelled: " + xhttp.responseText);
    }
  }
   xhttp.open("POST", "projects_status_update.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  const data = "project_id="+projectID;
  xhttp.send(data.toString());
}