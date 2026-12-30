const statusColorMap = {
    "not-started": "status-red",
    "in-progress": "status-yellow",
    "completed": "status-green"
};

const statusLabels = {
    "not-started": "Not Started",
    "in-progress": "In Progress",
    "completed": "Completed"
};

document.addEventListener("DOMContentLoaded", async function () {
    const taskList = document.getElementById("task-list");
    const errorMessage = document.getElementById("task-load-error");
    if (!taskList) {
        return;
    }

    try {
        const response = await fetch("../study-snyc.php", { credentials: "same-origin" });
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.error || "Unable to load tasks.");
        }

        document.documentElement.setAttribute("data-theme", data.theme);
        renderTasks(taskList, data.tasks, taskList.dataset.view);
        document.dispatchEvent(new CustomEvent("tasksLoaded", { detail: data.tasks }));
    } catch (error) {
        if (errorMessage) {
            errorMessage.textContent = "Tasks could not be loaded. Please sign in again or try later.";
        }
        console.error("Error loading tasks:", error);
    }
});

function renderTasks(taskList, tasks, view) {
    taskList.innerHTML = "";

    if (view === "board") {
        const columns = {};
        Object.entries(statusLabels).forEach(([status, label]) => {
            const column = document.createElement("section");
            column.id = status;
            const heading = document.createElement("h2");
            heading.className = "font-bold";
            heading.textContent = label;
            column.appendChild(heading);
            columns[status] = column;
            taskList.appendChild(column);
        });

        tasks.forEach(task => {
            const column = columns[task.status];
            if (column) {
                column.appendChild(createTaskCard(task));
            }
        });
        return;
    }

    tasks.forEach(task => taskList.appendChild(createTaskCard(task)));
}

function createTaskCard(task) {
    const card = document.createElement("article");
    card.className = `task-card font-reg ${statusColorMap[task.status] || ""}`;
    card.dataset.taskId = task.id;
    card.dataset.status = task.status;

    if (task.due_date) {
        card.dataset.dueDate = task.due_date;
    }

    const title = document.createElement("span");
    title.className = "task-title font-bold";
    title.textContent = task.details || "Untitled task";
    card.appendChild(title);

    const status = document.createElement("span");
    status.className = "task-status";
    status.textContent = statusLabels[task.status] || "Unknown status";
    card.appendChild(status);

    if (task.due_date) {
        const dueDate = document.createElement("time");
        dueDate.dateTime = task.due_date;
        dueDate.textContent = `Due: ${task.due_date}`;
        card.appendChild(dueDate);
    }

    return card;
}
