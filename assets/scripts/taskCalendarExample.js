const today = new Date();
let currentYear = today.getFullYear();
let currentMonth = today.getMonth();
let tasks = [];

const formatDate = (year, month, day) => {
    return `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
};

let selectedDate = formatDate(currentYear, currentMonth, today.getDate());

const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

document.addEventListener("DOMContentLoaded", () => {
    const calendarBody = document.getElementById("calendar-body");
    const monthLabel = document.getElementById("month-label");
    if (!calendarBody || !monthLabel) {
        return;
    }

    function renderCalendar() {
        calendarBody.innerHTML = "";
        monthLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;
        const dueDates = new Set(tasks.map(task => task.due_date).filter(Boolean));
        const firstDay = (new Date(currentYear, currentMonth, 1).getDay() + 6) % 7;
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        let row = document.createElement("tr");

        for (let i = 0; i < firstDay; i++) {
            row.appendChild(document.createElement("td"));
        }

        for (let day = 1; day <= daysInMonth; day++) {
            if ((firstDay + day - 1) % 7 === 0 && day !== 1) {
                calendarBody.appendChild(row);
                row = document.createElement("tr");
            }

            const cell = document.createElement("td");
            const date = formatDate(currentYear, currentMonth, day);
            const button = document.createElement("button");
            button.type = "button";
            button.textContent = day;
            button.dataset.date = date;
            button.setAttribute("aria-label", date);

            if (date === selectedDate) {
                button.classList.add("active");
                button.setAttribute("aria-pressed", "true");
            }
            if (dueDates.has(date)) {
                button.classList.add("has-tasks");
            }

            button.addEventListener("click", () => {
                selectedDate = date;
                renderCalendar();
                document.dispatchEvent(new CustomEvent("dateSelected", { detail: { date } }));
            });

            cell.appendChild(button);
            row.appendChild(cell);
        }

        while (row.children.length < 7) {
            row.appendChild(document.createElement("td"));
        }
        calendarBody.appendChild(row);
        renderSelectedDateTasks();
    }

    function renderSelectedDateTasks() {
        const list = document.getElementById("calendar-task-list");
        if (!list) {
            return;
        }

        list.innerHTML = "";
        const matchingTasks = tasks.filter(task => task.due_date === selectedDate);
        if (matchingTasks.length === 0) {
            const emptyMessage = document.createElement("li");
            emptyMessage.textContent = "No tasks due on this date.";
            list.appendChild(emptyMessage);
            return;
        }

        matchingTasks.forEach(task => {
            const item = document.createElement("li");
            item.textContent = task.details || "Untitled task";
            list.appendChild(item);
        });
    }

    document.addEventListener("tasksLoaded", event => {
        tasks = Array.isArray(event.detail) ? event.detail : [];
        renderCalendar();
    });

    document.getElementById("prev-month")?.addEventListener("click", () => {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar();
    });

    document.getElementById("next-month")?.addEventListener("click", () => {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    });

    renderCalendar();
});
