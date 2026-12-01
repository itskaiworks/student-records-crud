// Member 3: Read & Search feature
let students = [];

const tableBody = document.querySelector("#student-table tbody");
const searchInput = document.getElementById("search");

async function renderTable(search = "") {
  const trimmed = search.trim();
  const query = trimmed ? `?search=${encodeURIComponent(trimmed)}` : "";

  try {
    const result = await apiRequest(`read.php${query}`, "GET");

    if (!result.success) {
      students = [];
      renderEmptyRow(result.message || "Failed to load records");
      return;
    }

    students = Array.isArray(result.data) ? result.data : [];
    tableBody.textContent = "";

    if (students.length === 0) {
      renderEmptyRow("No records yet");
      return;
    }

    for (const student of students) {
      const row = document.createElement("tr");

      const nameCell = document.createElement("td");
      nameCell.textContent = student.name;

      const courseCell = document.createElement("td");
      courseCell.textContent = student.course;

      const yearCell = document.createElement("td");
      yearCell.textContent = student.year_level;

      const actionsCell = document.createElement("td");

      const editBtn = document.createElement("button");
      editBtn.type = "button";
      editBtn.textContent = "Edit";
      editBtn.addEventListener("click", () => {
        if (typeof startEdit === "function") {
          startEdit(student.id);
        }
      });

      const deleteBtn = document.createElement("button");
      deleteBtn.type = "button";
      deleteBtn.textContent = "Delete";
      deleteBtn.addEventListener("click", () => {
        if (typeof deleteStudent === "function") {
          deleteStudent(student.id);
        }
      });

      actionsCell.append(editBtn, " ", deleteBtn);
      row.append(nameCell, courseCell, yearCell, actionsCell);
      tableBody.appendChild(row);
    }
  } catch (error) {
    students = [];
    renderEmptyRow("Unable to load records");
    console.error("Error rendering student table:", error);
  }
}

function renderEmptyRow(message) {
  tableBody.textContent = "";
  const row = document.createElement("tr");
  const cell = document.createElement("td");
  cell.colSpan = 4;
  cell.textContent = message;
  row.appendChild(cell);
  tableBody.appendChild(row);
}

if (searchInput) {
  searchInput.addEventListener("input", (event) => {
    renderTable(event.target.value);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderTable();
});