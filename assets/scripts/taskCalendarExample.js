// GOOGLE GEMINI GENERATED CODE FOR DEMONSTRATION PURPOSES ONLY!!!

const today = new Date();
let currentYear = today.getFullYear();
let currentMonth = today.getMonth();

// Format today's date as YYYY-MM-DD for the initial active state
const formatDate = (year, month, day) => {
    return `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
};

let selectedDate = formatDate(currentYear, currentMonth, today.getDate());

const monthNames = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];

const calendarBody = document.getElementById("calendar-body");
const monthLabel = document.getElementById("month-label");

function renderCalendar() {
    calendarBody.innerHTML = "";
    monthLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;

    // Convert Sunday (0) to 6 so Monday is the first column (0)
    const firstDay = (new Date(currentYear, currentMonth, 1).getDay() + 6) % 7;
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

    let row = document.createElement("tr");

    // Leading empty cells
    for (let i = 0; i < firstDay; i++) {
        row.appendChild(document.createElement("td"));
    }

    // Dynamic day cells
    for (let day = 1; day <= daysInMonth; day++) {
        if ((firstDay + day - 1) % 7 === 0 && day !== 1) {
            calendarBody.appendChild(row);
            row = document.createElement("tr");
        }

        const cell = document.createElement("td");
        const dateStr = formatDate(currentYear, currentMonth, day);

        cell.textContent = day;
        cell.dataset.date = dateStr;

        if (dateStr === selectedDate) {
            cell.classList.add("active"); // CSS hook for the red circle
            cell.style.fontWeight = "bold"; // Temporary visual indicator
        }

        cell.addEventListener("click", () => {
            selectedDate = dateStr;
            renderCalendar();

            // Custom event for the backend / front-end team to listen for
            document.dispatchEvent(new CustomEvent("dateSelected", { detail: { date: selectedDate } }));
        });

        row.appendChild(cell);
    }

    // Trailing empty cells to keep the 7-column table structure uniform
    while (row.children.length < 7) {
        row.appendChild(document.createElement("td"));
    }
    calendarBody.appendChild(row);
}

document.getElementById("prev-month").addEventListener("click", () => {
    currentMonth--;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
    }
    renderCalendar();
});

document.getElementById("next-month").addEventListener("click", () => {
    currentMonth++;
    if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
    }
    renderCalendar();
});

renderCalendar();
