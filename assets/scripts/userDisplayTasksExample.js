// GOOGLE GEMINI GENERATED CODE FOR DEMONSTRATION PURPOSES ONLY!!!

const statusColorMap = {
    "not-started": "status-red",
    "in-progress": "status-yellow",
    "completed": "status-green"
};

document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const currentUser = urlParams.get("user") || "30271234";

    fetch(`../assets/data/user-${currentUser}.json`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Could not load tasks for user ${currentUser}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.theme) {
                document.documentElement.setAttribute("data-theme", data.theme);
            }
            const tasks = Array.isArray(data) ? data : data.tasks;
            renderTasks(tasks || []);
        })
        .catch(error => {
            console.error("Error loading demo tasks:", error);
        });
});

function renderTasks(tasks) {
    const taskList = document.getElementById("task-list");
    if (!taskList) return;

    taskList.innerHTML = "";

    tasks.forEach(task => {
        const statusClass = statusColorMap[task.status] || "status-red";

        const taskPill = document.createElement("div");
        taskPill.classList.add("task-pill");
        taskPill.dataset.taskId = task.id;
        if (task.due_date) {
            taskPill.title = `Due: ${task.due_date}`;
        }

        taskPill.innerHTML = `
            <span class="status-dot ${statusClass}"></span>
            <span class="task-title font-bold">${task.details}</span>
        `;

        taskList.appendChild(taskPill);
    });
}