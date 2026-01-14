document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".save-grade").forEach((btn) => {
        btn.addEventListener("click", async () => {
            const studentId = btn.dataset.student;
            const gradeInput = document.querySelector(
                `.grade-input[data-student="${studentId}"]`
            );
            const gradeValue = gradeInput.value;

            if (gradeValue === "") {
                alert("Please enter a grade first.");
                return;
            }

            const response = await fetch(`/teacher/grade/update/${studentId}`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({
                    grade: gradeValue,
                    teacher_subject_batch_id: gradeInput.dataset.tsb,
                }),
            });

            if (response.ok) {
                alert("Grade saved!");
            } else {
                alert("Error saving grade!");
            }
        });
    });
});
