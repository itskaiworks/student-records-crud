// Member 4: Update feature
// Talks to the other files only through the names in the frontend contract:
// apiRequest (api.js), resetForm (create.js), students and renderTable (read.js).

// Show a message under the form, in the same spot create.js uses.
function showUpdateMessage(text, isError) {
    if (typeof studentFormController !== "undefined") {
        studentFormController.showMessage(text, isError);
    } else if (isError) {
        alert(text);
    }
}

// Fill the form with a student's details and switch it to edit mode.
function startEdit(id) {
    const list = typeof students !== "undefined" ? students : [];
    const student = list.find((s) => Number(s.id) === Number(id));
    if (!student) {
        showUpdateMessage("Student not found. Refresh the list and try again.", true);
        return;
    }

    document.getElementById("student-id").value = student.id;
    document.getElementById("name").value = student.name;
    document.getElementById("course").value = student.course;
    document.getElementById("year").value = student.year_level;
    document.getElementById("save-btn").textContent = "Update Student";
    document.getElementById("cancel-btn").hidden = false;
    showUpdateMessage("", false);
    document.getElementById("name").focus();
}

// Save the edited student. create.js calls this on submit when #student-id has a value.
async function updateStudent(id, data) {
    try {
        const result = await apiRequest("update.php", "PUT", { ...data, id: Number(id) });
        if (!result.success) {
            showUpdateMessage(result.message || "Failed to update student.", true);
            return result;
        }

        resetForm();
        showUpdateMessage("Student updated.", false);

        if (typeof renderTable === "function") {
            // Keep whatever search is active so the list doesn't jump back to everyone.
            const search = document.getElementById("search");
            await renderTable(search ? search.value : "");
        }
        return result;
    } catch (error) {
        const message = "Unable to reach server. Please try again.";
        showUpdateMessage(message, true);
        return { success: false, message };
    }
}

// Cancel leaves edit mode. resetForm() clears the fields and #student-id,
// puts the button back to "Add Student" and hides Cancel again.
document.getElementById("cancel-btn").addEventListener("click", () => {
    resetForm();
});
