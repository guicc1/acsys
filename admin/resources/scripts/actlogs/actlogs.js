$( function(){

    $("div.page-title span:last-child").load("/admin/partials/datetime.php");

    setInterval( function(){
        $("div.page-title span:last-child").load("/admin/partials/datetime.php");
    }, 1000)

    var navLink = $("ul:first-child a#actlogs");

    navLink.click( function(){

        var index = 2
        actives = index

        $("li", navLink).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", this).addClass("active");

    });

    navLink.click();
 
    setTimeout(function () {

        if(actives == 1 || actives == 0){
            $("div.navs").css("border-radius", "16px 5px 30px 30px");
        }else{
            $("div.navs").css("border-radius", "30px 30px");
        }
        
    }, 0);
});

// SEARCH FOR ACTLOGS
$(document).ready(function() {
    $("#actlogs-search").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        var rows = $("#actlogs-data-filteration tr").filter(function() {
            return $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });

        // Remove any previous "No data found" row
        $("#no-data-row").remove();

        // If no rows are visible, show "No data found"
        if ($("#actlogs-data-filteration tr:visible").length === 0) {
            $("#actlogs-data-filteration").append(
                `<tr id="no-data-row"><td colspan="100%" style="text-align: center;">No data found.</td></tr>`
            );
        }
    });
});

//Sort Ascending and Descending

function sortTable(columnIndex) {
    var table = document.getElementById("activityLogsTable");
    var tbody = table.querySelector("tbody");
    var rows = Array.from(tbody.querySelectorAll("tr"));
    
    var isAscending = table.getAttribute("data-sort") === "asc";
    table.setAttribute("data-sort", isAscending ? "desc" : "asc");

    rows.sort((rowA, rowB) => {
        let cellA = rowA.cells[columnIndex].innerText.toLowerCase();
        let cellB = rowB.cells[columnIndex].innerText.toLowerCase();

        if (columnIndex === 4) { // Sorting the Date column
            cellA = new Date(cellA);
            cellB = new Date(cellB);
        }

        return isAscending ? (cellA > cellB ? 1 : -1) : (cellA < cellB ? 1 : -1);
    });

    rows.forEach(row => tbody.appendChild(row));
}


// VIEW FUNCTION
document.addEventListener("DOMContentLoaded", function () {
    let selectedRow = null;
    let selectedRowData = {}; // Stores selected row data

    // Add event listener to all clickable rows
    document.querySelectorAll(".clickable-row").forEach(row => {
        row.addEventListener("click", function () {
            // If the same row is clicked again, deselect it
            if (selectedRow === this) {
                this.classList.remove("selected");
                selectedRow = null;
                selectedRowData = {}; // Clear stored data
                return;
            }

            // Clear previous selection and remove highlight
            document.querySelectorAll(".clickable-row").forEach(r => r.classList.remove("selected"));

            // Store selected row
            selectedRow = this;
            selectedRowData = {
                userId: this.getAttribute("data-userid"),
                fullName: this.getAttribute("data-fullname"),
                email: this.getAttribute("data-email"),
                role: this.getAttribute("data-role"),
                location: this.getAttribute("data-location"),
                action: this.getAttribute("data-action"),
                changes: this.getAttribute("data-changes"),
                date: this.getAttribute("data-date"),
            };

            // Highlight the selected row
            this.classList.add("selected");
        });
    });

    // Add event listener to all View buttons
    document.querySelectorAll(".viewbtn").forEach(button => {
        button.addEventListener("click", function () {
            if (!selectedRow) {
                 $("div.remind span#message").html("Please select a row first.");
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                return;
            }

            // Populate modal fields
            document.getElementById("Editoruser").textContent = "User ID: " + selectedRowData.userId;
            document.getElementById("Editorname").textContent = "Name: " + selectedRowData.fullName;
            document.getElementById("Editoremail").textContent = "Email: " + selectedRowData.email;
            document.getElementById("Editorrole").textContent = "Role: " + selectedRowData.role;
            document.getElementById("Editloc").textContent = "Location: " + selectedRowData.location;
            document.getElementById("Editoract").innerHTML = "Action: <span style='color: black;'>" + selectedRowData.action + "</span>";
            document.getElementById("Editdate").textContent = "Date: " + selectedRowData.date.split(" ")[0];
            document.getElementById("Edittime").textContent = "Time: " + selectedRowData.date.split(" ")[1] + " " + selectedRowData.date.split(" ")[2];
            document.getElementById("changesmade").textContent = selectedRowData.changes;

            // Show modal
            document.querySelector(".actlogs-modal-overlay").style.display = "flex";
        });
    });

    // Close modal when clicking outside
    document.querySelector(".actlogs-modal-overlay").addEventListener("click", function (event) {
        if (event.target === this) {
            this.style.display = "none";
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const printBtn = document.getElementById("printbtn");

    if (printBtn) {
        printBtn.addEventListener("click", function () {
            const { jsPDF } = window.jspdf;
            let pdf = new jsPDF('p', 'mm', 'a4'); // Portrait, millimeters, A4 size

            let table = document.getElementById("activityLogsTable"); // Target the table only

            html2canvas(table, {
                scale: 2, // Improves quality
                scrollY: -window.scrollY, // Ensures all content is captured
                windowWidth: table.scrollWidth, // Captures full width
            }).then(canvas => {
                let imgData = canvas.toDataURL("image/png");
                let imgWidth = 190; // A4 width
                let imgHeight = (canvas.height * imgWidth) / canvas.width;

                pdf.addImage(imgData, 'PNG', 10, 10, imgWidth, imgHeight);
                pdf.save("ActivityLogs.pdf"); // Save as PDF
            });
        });
    } else {
        console.error("Print button not found!");
    }
});



document.addEventListener("DOMContentLoaded", function () {
    let selectedLogId = null;

    // Event delegation for selecting a row
    document.getElementById("activityLogsTable").addEventListener("click", function (event) {
        let row = event.target.closest(".clickable-row");
        if (row) {
            // Toggle selection
            if (selectedLogId === row.getAttribute("data-logid")) {
                row.classList.remove("selected");
                selectedLogId = null;
            } else {
                // Remove selection from previous row
                document.querySelectorAll(".clickable-row").forEach(r => r.classList.remove("selected"));
                
                row.classList.add("selected");
                selectedLogId = row.getAttribute("data-logid"); // Store selected LogID
            }
        }
    });

    // Handle delete button click
    document.getElementById("actdeletebtn").addEventListener("click", function () {
        if (!selectedLogId) {
            alert("Please select a log to delete.");
            return;
        }

        if (!confirm("Are you sure you want to delete this record?")) {
            return;
        }

        // Send AJAX request to delete log entry
        fetch("actlogs.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "delete_log=" + encodeURIComponent(selectedLogId)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Log deleted successfully!");
                location.reload(); // ✅ Reload the page after deletion
            } else {
                alert("Failed to delete log: " + (data.error || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred while deleting the log.");
        });
    });
});