$( function(){

    var navLink = $("ul:first-child a#reports");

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



$(document).ready(function () {
    $(".report-button").click(function () {
        // Remove the highlight from all buttons
        $(".report-button").css("background-color", "#F5F5F5").css("color", "#000000");

        // Highlight the clicked button
        $(this).css("background-color", "#6DA06C").css("color", "white");
        
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const monthPicker = document.getElementById("monthPicker");

    // Get current date
    const today = new Date();

    // Calculate the last completed month
    today.setMonth(today.getMonth() - 1); // Move back one month
    const maxMonth = today.toISOString().slice(0, 7); // Format: YYYY-MM

    // Set max attribute to the last completed month
    monthPicker.setAttribute("max", maxMonth);
});



function updateBusinessTitle() {
    var businessSelect = document.getElementById("businessSelect");
    var datePicker = document.getElementById("monthPicker");
    
    var selectedBusiness = businessSelect.options[businessSelect.selectedIndex].value;
    var dates = datePicker.value; // Get selected month

    fetch("/partials/reports/fetch_data.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "businessName=" + encodeURIComponent(selectedBusiness) + "&dates=" + encodeURIComponent(dates),
    }).then(() => {
        // Reload iframe to reflect changes
        document.querySelector(".report-box iframe").contentWindow.location.reload();
    });
}


document.addEventListener("DOMContentLoaded", function () {
    loadBusinesses(); // Tawagin agad para ma-load ang businesses
});

function loadBusinesses() {
    const clientID = document.getElementById("clientSelect").value;
    const businessSelect = document.getElementById("businessSelect");

    // I-clear muna ang dropdown
    businessSelect.innerHTML = "<option value=''>Select Business</option>";

    if (!clientID) {
        console.error("ClientID is missing.");
        return;
    }

    // Gumamit ng Fetch API para mas maayos
    fetch("/partials/reports/fetch_data.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "clientID=" + encodeURIComponent(clientID)
    })
    .then(response => response.text())
    .then(data => {
        console.log("Fetched businesses:", data);
        businessSelect.innerHTML += data;
    })
    .catch(error => console.error("Error fetching businesses:", error));
}



























$(document).ready(function () {
    $(".report-button").click(function () {
        // Remove highlight from all buttons
        $(".report-button").css("background-color", "#F5F5F5").css("color", "#000000");

        // Highlight the clicked button
        $(this).css("background-color", "#6DA06C").css("color", "white");

        // Check which report button was clicked and load the corresponding content
        let reportName = $(this).text().trim();

        let reportPath = "";
        switch (reportName) {
            case "Balance Sheet":
                reportPath = "partials/reports/reports.php .balance-sheet-container";
                break;
            case "Statement of Cash Flow":
                reportPath = "partials/reports/reports.php .cash-flow-container";
                break;
            case "Income Statement":
                reportPath = "partials/reports/reports.php .income-statement-container";
                break;
            case "Statement of Changes in Equity":
                reportPath = "partials/reports/reports.php .changes-equity-container";
                break;
            case "General Journal":
                reportPath = "partials/reports/reports.php .general-journal-container";
                break;
            case "General Ledger":
                reportPath = "partials/reports/reports.php .general-ledger-container";
                break;
        }

        $.ajax({
            url: "/partials/reports/fetch_data.php",
            type: "POST",
            data: {}
        });

        // Load the content into report-box
        if (reportPath !== "") {
            $(".report-box").load(reportPath);
        }
    });
});




document.addEventListener("DOMContentLoaded", function () {
    const clientSelect = document.getElementById("clientSelect");
    const businessSelect = document.getElementById("businessSelect");
    const monthPicker = document.getElementById("monthPicker");
    const containerButton = document.querySelector(".containerbutton");

    function checkInputs() {
        if (clientSelect.value && businessSelect.value && monthPicker.value) {
            containerButton.classList.remove("disabled-buttons");
        } else {
            containerButton.classList.add("disabled-buttons");
        }
    }

    clientSelect.addEventListener("change", checkInputs);
    businessSelect.addEventListener("change", checkInputs);
    monthPicker.addEventListener("input", checkInputs);

    // Initially disable the buttons
    checkInputs();
});



document.addEventListener("DOMContentLoaded", function () {
    const clientSelect = document.getElementById("clientSelect");

    if (clientSelect.options.length === 1) {
        clientSelect.disabled = true; // Auto-disable kung iisa lang ang user
    }
});

















document.addEventListener("DOMContentLoaded", function () {
    const downloadBtn = document.querySelector(".download-button");
    const printBtn = document.querySelector(".print-button");
    const reportBox = document.querySelector(".report-box");
    const reportButtons = document.querySelectorAll(".report-button");

    // Hide buttons initially
    downloadBtn.style.display = "none";
    printBtn.style.display = "none";

    // Function to show buttons when a report is selected
    function showButtons() {
        downloadBtn.style.display = "block";
        printBtn.style.display = "block";
    }

    // Add click event to all report buttons
    reportButtons.forEach(button => {
        button.addEventListener("click", function () {
            showButtons(); // Show the download and print buttons
        });
    });

    function fetchCSS(filePath, callback) {
        fetch(filePath)
            .then(response => response.text())
            .then(css => callback(css))
            .catch(error => console.error("Error fetching CSS:", error));
    }

    downloadBtn.addEventListener("click", function () {
        fetchCSS("resources/styles/reports/reports.css", function (cssContent) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            const reportContent = reportBox.innerHTML;

            if (!reportContent.trim()) {
                alert("Report content is empty. Please load a report first.");
                return;
            }

            reportBox.style.height = "100%";
            reportBox.style.border = "none";

            html2canvas(reportBox, { 
                scale: 2,
                scrollY: window.scrollY,
                windowWidth: reportBox.scrollWidth,
                windowHeight: reportBox.scrollHeight,
            }).then((canvas) => {
                const imgData = canvas.toDataURL("image/png");
                doc.addImage(imgData, "PNG", 32, 10, 150, 0);
                doc.save("Report.pdf");

                reportBox.style.height = "";
                reportBox.style.border = "";
            });
        });
    });

    printBtn.addEventListener("click", function () {
        fetchCSS("resources/styles/reports/reports.css", function (cssContent) {
            const printWindow = window.open("", "", "width=800,height=600");
            printWindow.document.write(`
                <html>
                <head>
                    <title>Print Report</title>
                    <style>${cssContent}</style>
                </head>
                <body>${reportBox.innerHTML}</body>
                </html>
            `);
            printWindow.document.close();
            setTimeout(() => printWindow.print(), 500);
        });
    });
});