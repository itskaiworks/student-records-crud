// DELETE STUDENT
async function deleteStudent(id) {
  const confirmDelete = confirm(
    "Are you sure you want to delete this student?",
  );

  if (!confirmDelete) {
    return;
  }

  try {
    const result = await apiRequest("delete.php", "DELETE", { id: id });

    alert(result.message);

    if (result.success) {
      renderTable();
    }
  } catch (error) {
    alert("Something went wrong while deleting the student.");
    console.error(error);
  }
}
