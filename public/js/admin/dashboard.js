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
    const ratingData = window.dashboardRatingData || {};

    new Chart(barCtx, {
        type: "bar",
        data: {
            labels: ["1 Star", "2 Stars", "3 Stars", "4 Stars", "5 Stars"],
            datasets: [
                {
                    label: "Reviews",
                    data: ratingData.distribution || [0, 0, 0, 0, 0],
                    backgroundColor: ["#ef4444", "#f97316", "#f59e0b", "#3b82f6", "#17395d"],
                    borderRadius: 7,
                    maxBarThickness: 72
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
}

// ===============================
// Area Chart
// ===============================
const areaCtx = document.getElementById("areaChart");
if (areaCtx) {
    const ratingData = window.dashboardRatingData || {};

    new Chart(areaCtx, {
        type: "line",
        data: {
            labels: ratingData.monthlyLabels || [],
            datasets: [
                {
                    label: "Total Reviews",
                    data: ratingData.monthlyReviewCounts || [],
                    fill: true,
                    tension: .4,
                    borderColor: "#17395d",
                    backgroundColor: "rgba(23,57,93,.16)",
                    yAxisID: "reviewCount"
                },
                {
                    label: "Average Rating",
                    data: ratingData.monthlyAverageRatings || [],
                    fill: false,
                    tension: .4,
                    borderColor: "#ff9800",
                    backgroundColor: "#ff9800",
                    yAxisID: "averageRating"
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: "top" }
            },
            scales: {
                reviewCount: {
                    beginAtZero: true,
                    position: "left",
                    ticks: { precision: 0 }
                },
                averageRating: {
                    beginAtZero: true,
                    max: 5,
                    position: "right",
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
}
