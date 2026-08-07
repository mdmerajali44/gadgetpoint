// ===============================
// Sidebar Active Menu
// ===============================
const menuItems = document.querySelectorAll(".sidebar ul li");
menuItems.forEach(item => {
    item.addEventListener("click", () => {
        menuItems.forEach(i => i.classList.remove("active"));
        item.classList.add("active");
    });
});

// ===============================
// Card Counter Animation
// ===============================
const counters = document.querySelectorAll(".card h2, .index-card h2");
counters.forEach(counter => {
    const text = counter.innerText.trim();
    if (text) {
        counter.innerText = text;
    }
});

// ===============================
// Bar Chart
// ===============================
const barCtx = document.getElementById("barChart");
if (barCtx) {
    new Chart(barCtx, {
        type: "bar",
        data: {
            labels: ["JAN", "FEB", "MAR", "APR", "MAY", "JUNE", "JULY", "AUG", "SEP"],
            datasets: [
                {
                    label: "2019",
                    data: [20, 35, 18, 25, 40, 28, 37, 26, 32],
                    backgroundColor: "#ff9800"
                },
                {
                    label: "2020",
                    data: [42, 45, 33, 20, 31, 44, 24, 28, 18],
                    backgroundColor: "#17395d"
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: "right" }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

// ===============================
// Area Chart
// ===============================
const areaCtx = document.getElementById("areaChart");
if (areaCtx) {
    new Chart(areaCtx, {
        type: "line",
        data: {
            labels: ["1","2","3","4","5","6","7","8","9"],
            datasets: [
                {
                    label: "Lorem",
                    data: [10,25,20,35,15,30,18,28,22],
                    fill: true,
                    tension: .4,
                    borderColor: "#17395d",
                    backgroundColor: "rgba(23,57,93,.25)"
                },
                {
                    label: "Dolor",
                    data: [5,18,30,12,38,14,32,16,27],
                    fill: true,
                    tension: .4,
                    borderColor: "#ff9800",
                    backgroundColor: "rgba(255,152,0,.25)"
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: "top" }
            }
        }
    });
}

// ===============================
// Progress Circle Animation
// ===============================
const progress = document.getElementById("progress");
const number = document.querySelector(".number, .index-number");

if (progress && number) {
    const radius = 55;
    const circumference = 2 * Math.PI * radius;
    progress.style.strokeDasharray = circumference;

    let percent = 45;
    let current = 0;

    function animateProgress() {
        if (current <= percent) {
            number.innerHTML = current + "%";
            const offset = circumference - (current / 100) * circumference;
            progress.style.strokeDashoffset = offset;
            current++;
            requestAnimationFrame(animateProgress);
        }
    }
    animateProgress();
}

// ===============================
// Dynamic Calendar
// ===============================
const monthYear = document.getElementById("monthYear");
const calendarBody = document.getElementById("calendarBody");

if (monthYear && calendarBody) {
    const today = new Date();
    const currentMonth = today.getMonth();
    const currentYear = today.getFullYear();
    const currentDate = today.getDate();

    const months = [
        "January","February","March","April","May","June",
        "July","August","September","October","November","December"
    ];

    monthYear.innerHTML = `${months[currentMonth]} ${currentYear}`;

    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

    let date = 1;
    for (let i = 0; i < 6; i++) {
        let row = document.createElement("tr");

        for (let j = 0; j < 7; j++) {
            let cell = document.createElement("td");

            if (i === 0 && j < firstDay) {
                cell.innerHTML = "";
            } else if (date > totalDays) {
                break;
            } else {
                cell.innerHTML = date;
                if (date === currentDate) {
                    cell.classList.add("today");
                }
                date++;
            }
            row.appendChild(cell);
        }
        calendarBody.appendChild(row);

        if (date > totalDays) {
            break;
        }
    }
}