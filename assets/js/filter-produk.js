function filterTable() {
    const filter = document.getElementById("filterStatus").value;
    const rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        const statusCell = row.querySelector("td[data-status]");
        if (!statusCell) return;

        const status = statusCell.getAttribute("data-status");
        row.style.display = (filter === "all" || filter === status) ? "" : "none";
    });
}

setTimeout(() => {
    const alert = document.querySelector('.alert-success');
    if (alert) alert.style.display = 'none';
}, 3000);
