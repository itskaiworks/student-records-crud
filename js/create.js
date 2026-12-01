// Member 2: Create feature

class StudentFormController {
    constructor() {
        this.form = document.getElementById("student-form");
        this.idInput = document.getElementById("student-id");
        this.nameInput = document.getElementById("name");
        this.courseInput = document.getElementById("course");
        this.yearInput = document.getElementById("year");
        this.saveBtn = document.getElementById("save-btn");
        this.cancelBtn = document.getElementById("cancel-btn");
        this.messageEl = this.createMessageElement();

        if (this.form) {
            this.form.addEventListener("submit", (event) => this.handleSubmit(event));
        }
    }

    createMessageElement() {
        if (!this.form) return null;
        const el = document.createElement("p");
        el.id = "form-message";
        el.setAttribute("aria-live", "polite");
        el.hidden = true;
        this.form.insertAdjacentElement("afterend", el);
        return el;
    }

    showMessage(text, isError = false) {
        if (!this.messageEl) return;
        this.messageEl.textContent = text;
        this.messageEl.style.color = isError ? "#b91c1c" : "#15803d";
        this.messageEl.hidden = !text;
    }

    validate(student) {
        const name = typeof student?.name === "string" ? student.name.trim() : "";
        const course = typeof student?.course === "string" ? student.course.trim() : "";
        const rawYear = student?.year_level;
        const yearLevel =
            typeof rawYear === "boolean" || String(rawYear ?? "").trim() === ""
                ? NaN
                : Number(rawYear);

        if (!name) {
            return { valid: false, message: "Name is required." };
        }
        if (name.length > 100) {
            return { valid: false, message: "Name must be 100 characters or fewer." };
        }
        if (!course) {
            return { valid: false, message: "Course is required." };
        }
        if (course.length > 50) {
            return { valid: false, message: "Course must be 50 characters or fewer." };
        }
        if (!Number.isInteger(yearLevel) || yearLevel < 1 || yearLevel > 5) {
            return { valid: false, message: "Year level must be a whole number between 1 and 5." };
        }

        return {
            valid: true,
            data: { name, course, year_level: yearLevel },
        };
    }

    reset(clearMessage = true) {
        if (this.form) {
            this.form.reset();
        }
        if (this.idInput) {
            this.idInput.value = "";
        }
        if (this.saveBtn) {
            this.saveBtn.textContent = "Add Student";
        }
        if (this.cancelBtn) {
            this.cancelBtn.hidden = true;
        }
        if (clearMessage) {
            this.showMessage("");
        }
    }

    async submitNewStudent(student) {
        const validation = this.validate(student);
        if (!validation.valid) {
            this.showMessage(validation.message, true);
            return { success: false, message: validation.message };
        }

        try {
            const result = await apiRequest("create.php", "POST", validation.data);
            if (!result.success) {
                this.showMessage(result.message || "Failed to add student.", true);
                return result;
            }

            this.reset(false);
            this.showMessage(`Student added (ID #${result.id}).`, false);

            if (typeof renderTable === "function") {
                await renderTable();
            }

            return result;
        } catch (error) {
            const message = "Unable to reach server. Please try again.";
            this.showMessage(message, true);
            return { success: false, message };
        }
    }

    async handleSubmit(event) {
        event.preventDefault();

        const payload = {
            name: this.nameInput.value,
            course: this.courseInput.value,
            year_level: this.yearInput.value,
        };

        const validation = this.validate(payload);
        if (!validation.valid) {
            this.showMessage(validation.message, true);
            return;
        }

        const existingId = this.idInput ? this.idInput.value.trim() : "";
        if (existingId) {
            if (typeof updateStudent === "function") {
                this.showMessage("");
                await updateStudent(Number(existingId), validation.data);
            } else {
                this.showMessage("Update feature is not merged yet.", true);
            }
            return;
        }

        await this.submitNewStudent(validation.data);
    }
}

const studentFormController = new StudentFormController();

async function addStudent(student) {
    return studentFormController.submitNewStudent(student);
}

function resetForm() {
    studentFormController.reset(true);
}
