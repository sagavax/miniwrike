const dashboard = document.querySelector(".dashboard");

// tlačidlo + -> dialóg
const addDialogs = {
    add_new_bug: document.getElementById("add-bug-dialog"),
    add_new_idea: document.getElementById("add-idea-dialog")
};

dashboard.addEventListener("click", function(event){
    // klik na tlačidlo + (aj keď sa klikne priamo na ikonku <i> vo vnútri)
    const button = event.target.closest(".tile button");
    if(!button) return;

    const dialog = addDialogs[button.name];
    if(dialog){
        dialog.querySelector("form").reset();
        dialog.showModal();
    }
});


// ---------- nový bug ----------
const bugDialog = addDialogs.add_new_bug;

bugDialog.querySelector("button[name='cancel_bug']").addEventListener("click", function(){
    bugDialog.close();
});

bugDialog.querySelector("form").addEventListener("submit", function(event){
    event.preventDefault();
    const form = event.target;

    const data = new FormData();
    data.append("bug_title", form.bug_title.value.trim());
    data.append("bug_description", form.bug_text.value.trim()); // bugs_create.php číta bug_description
    data.append("bug_priority", form.bug_priority.value);
    data.append("bug_status", form.bug_status.value);

    saveItem("bugs_create.php", data, form, bugDialog);
});


// ---------- nový nápad ----------
const ideaDialog = addDialogs.add_new_idea;

ideaDialog.querySelector("button[name='cancel_idea']").addEventListener("click", function(){
    ideaDialog.close();
});

ideaDialog.querySelector("form").addEventListener("submit", function(event){
    event.preventDefault();
    const form = event.target;

    const data = new FormData();
    data.append("idea_title", form.idea_title.value.trim());
    data.append("idea_text", form.idea_text.value.trim());
    data.append("idea_priority", form.idea_priority.value);
    data.append("idea_status", form.idea_status.value);

    saveItem("ideas_create.php", data, form, ideaDialog);
});


// spoločné odoslanie na server
function saveItem(url, data, form, dialog){
    const submitBtn = form.querySelector("button[type='submit']");
    submitBtn.disabled = true;

    fetch(url, { method: "POST", body: data })
        .then(function(response){
            if(!response.ok){
                throw new Error("HTTP " + response.status);
            }
            return response.text();
        })
        .then(function(){
            form.reset();
            dialog.close();
        })
        .catch(function(error){
            alert("Uloženie zlyhalo: " + error.message);
        })
        .finally(function(){
            submitBtn.disabled = false;
        });
}
