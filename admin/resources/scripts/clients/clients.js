
document.addEventListener("DOMContentLoaded", function () {
    const addBusinessBtn = document.getElementById("addbusiness-btn"); 
    const addBusinessModal = document.querySelector(".addbusiness-modal-overlay-clients"); 
    const addBusinessModalContainer = document.querySelector(".addbusiness-cont-modal"); 

    // Open "Add Business" Modal
    addBusinessBtn.addEventListener("click", function () {
        addBusinessModal.style.display = "flex"; 
        setTimeout(() => {
            addBusinessModal.style.opacity = "1";
        }, 10); 
    });

    // Close "Add Business" Modal when clicking outside content
    addBusinessModal.addEventListener("click", function (event) {
        if (!addBusinessModalContainer.contains(event.target)) {
            addBusinessModal.style.opacity = "0";
            setTimeout(() => {
                addBusinessModal.style.display = "none";
            }, 300); 
        }
    });
});
$( function(){

var navLink = $("ul:first-child a#clients");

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


$(document).ready(function() {
$("#client-search").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#clients-data-filteration tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});
});


//For showing hidden input field of business tin
document.addEventListener("DOMContentLoaded", function () {
function handleTINSelection() {
    const tinSelect = document.getElementById("addbusiness-tin");
    const tinInputContainer = document.getElementById("tin-input-container");
    const tinInputField = document.getElementById("addbusiness-tin-value");

    tinSelect.addEventListener("change", function () {
        if (this.value === "nonvat" || this.value === "vat") {
            tinInputContainer.style.display = "block";
            tinInputField.required = true;
        } else {
            tinInputContainer.style.display = "none";
            tinInputField.required = false;
            tinInputField.value = "";
        }
    });
}

// Initialize function
handleTINSelection();
});

document.addEventListener("DOMContentLoaded", function () {
let addButton = document.getElementById("add-business");

if (addButton) {
    addButton.addEventListener("click", function (event) {
        let businessName = document.getElementById("add-business-name").value.trim();
        let businessAddress = document.getElementById("add-business-address").value.trim();
        let branchCode = document.getElementById("add-branch-code").value.trim();
        let category = document.getElementById("addbusiness-category").value.trim();
        let businessTIN = document.getElementById("addbusiness-tin-value").value.trim();

        if (businessName === "" || businessAddress === "" || branchCode === "" || category === "" || businessTIN === "") {
            event.preventDefault();
            showRemind("Please fill up all fields.");
            return;
        }


        let tinDigits = businessTIN.replace(/\D/g, "");
        if (tinDigits.length !== 12) {
            event.preventDefault();
            showRemind("TIN must have exactly 12 digits (e.g., 1234-5678-9012).");
            return;
        }

       
    });
}


function showRemind(message) {
    $("div.remind span#message").html(message);
    $("div.remind").fadeIn(1000).fadeOut(3000);
}
});

// Update Button Validation
document.addEventListener("DOMContentLoaded", function () {
// === Auto-calculate Date End + Validity (keeping functionality but removing validation) ===
const dateStartInput = document.getElementById("modal-dateStart");
const dateEndInput = document.getElementById("modal-dateEnd");
const hiddenDateEndInput = document.getElementById("hidden-modal-dateEnd");
const validityInput = document.getElementById("modal-validity");

dateStartInput.addEventListener("change", function () {
    const startDate = new Date(this.value);

    if (!isNaN(startDate)) {
        const endDate = new Date(startDate);
        endDate.setFullYear(endDate.getFullYear() + 3);

        const yyyy = endDate.getFullYear();
        const mm = String(endDate.getMonth() + 1).padStart(2, '0');
        const dd = String(endDate.getDate()).padStart(2, '0');
        const formattedEndDate = `${yyyy}-${mm}-${dd}`;

        dateEndInput.value = formattedEndDate;
        hiddenDateEndInput.value = formattedEndDate;
        validityInput.value = "3 Years";
    }
});

// === TIN Formatter ===
const tinInputs = [
    document.getElementById("modal-prof-tin"),
    document.getElementById("modal-businessTIN"),
    document.getElementById("addbusiness-tin-value")
];

tinInputs.forEach(input => {
    if (input) {
        input.addEventListener("input", function () {
            let value = this.value.replace(/\D/g, "").substring(0, 12); // Digits only, max 12
            if (value.length > 4 && value.length <= 8) {
                this.value = value.substring(0, 4) + '-' + value.substring(4);
            } else if (value.length > 8) {
                this.value = value.substring(0, 4) + '-' + value.substring(4, 8) + '-' + value.substring(8);
            } else {
                this.value = value;
            }
        });
    }
});

// === Form Validation on Update Button (removed date and validity requirements) ===
const updateButton = document.getElementById("update-btn");

if (updateButton) {
    updateButton.addEventListener("click", function (event) {
        const businessName = document.getElementById("modal-businessName").value.trim();
        const branchAddress = document.getElementById("modal-branchAddress").value.trim();
        const category = document.getElementById("modal-category").value.trim();
        const branchCode = document.getElementById("modal-branchCode").value.trim();
        const businessTIN = document.getElementById("modal-businessTIN").value.trim();

        // Check for empty fields
        if (
            businessName === "" ||
            branchAddress === "" ||
            category === "" ||
            branchCode === "" ||
            businessTIN === ""
        ) {
            event.preventDefault();
            showRemind("Please fill up all required business fields before updating.");
            return;
        }

        // TIN digit count validation (12 digits required)
        const businessTINDigits = businessTIN.replace(/\D/g, "");
        if (businessTINDigits.length !== 12) {
            event.preventDefault();
            showRemind("TIN must have exactly 12 digits (e.g., 1234-5678-9012).");
            return;
        }

        // All good, allow form submission
    });
}


// === Message Function (Simple Fade Reminder) ===
function showRemind(message) {
    $("div.remind span#message").html(message);
    $("div.remind").fadeIn(1000).fadeOut(3000);
}
});

// Clients Modal Function
function openModal(clientData) {
document.getElementById("modal").style.display = "flex";

document.getElementById("modal-prof-tin").value  = clientData.TIN || "";

document.getElementById("modal-firstname").textContent = clientData.Firstname || "";
document.getElementById("modal-middlename").textContent = clientData.Middlename || "";
document.getElementById("modal-lastname").textContent = clientData.Lastname || "";
document.getElementById("modal-suffix").textContent = clientData.Suffix || "";
document.getElementById("modal-contact").textContent = clientData.Contact || "";
document.getElementById("modal-email").textContent = clientData.Email || "";

document.getElementById("modal-dateStart").value = clientData.DateStart || "";
document.getElementById("modal-dateEnd").value = clientData.DateEnd || "";
document.getElementById("hidden-modal-dateEnd").value = clientData.DateEnd || "";
document.getElementById("modal-validity").value = clientData.Validity || "";
document.getElementById("modal-businessName").value = clientData.BusinessName || "";
document.getElementById("modal-branchAddress").value = clientData.BranchAddress || "";
document.getElementById("modal-category").value = clientData.Category || "";
document.getElementById("modal-branchCode").value = clientData.BranchCode || "";
document.getElementById("modal-businessTIN").value = clientData.BusinessTIN || "";

// Set clientsID value
document.getElementById("clientsID").value = clientData.ClientID || "";
document.getElementById("client-ids").value = clientData.ClientID || "";
document.getElementById("bussID").value = clientData.BusinessID || "";  

// Display the client picture (clientpic)
var clientAvatar = document.getElementById("client-avatar-img");
if (clientData.clientpic) {
    var imagePath = "/" + clientData.clientpic;
    console.log("Image Path: ", imagePath); // Log the image path to the console for debugging
    clientAvatar.src = imagePath;  
    clientAvatar.style.display = "block"; 
} else {
    clientAvatar.src = ''; 
    clientAvatar.style.display = "none";  
}

var categorySelect = document.getElementById("modal-category");
var categoryValue = clientData.Category; 
console.log("Category from database:", categoryValue); 
console.log("Category from database:", clientData.Category);
console.log("Available options:", Array.from(categorySelect.options).map(opt => opt.value));
for (var i = 0; i < categorySelect.options.length; i++) {
    if (categorySelect.options[i].value.trim().toLowerCase() === categoryValue.trim().toLowerCase()) {
        categorySelect.options[i].selected = true;
        break;
    }
}
// Show edit button, hide update & cancel buttons
document.getElementById("edit-btn").style.display = "inline-block";
document.getElementById("update-btn").style.display = "none";
document.getElementById("cancel-btn").style.display = "none";
document.getElementById("client-disablebtn").style.display = "inline-block"; // Show the disable button again

// Disable input fields
toggleInputs(false);
}

function closeModal() {
document.getElementById("modal").style.display = "none";
}

// Function to enable or disable input fields
function toggleInputs(enable) {
let inputs = document.querySelectorAll(".business-info-cont input, .business-info-cont select, .profile-info-cont input, .info-item.tin-info input");
inputs.forEach(input => input.disabled = !enable);
}

// Function to enable editing
function enableEdit() {
toggleInputs(true);
document.getElementById("edit-btn").style.display = "none";
document.getElementById("update-btn").style.display = "inline-block";
document.getElementById("cancel-btn").style.display = "inline-block";
document.getElementById("client-disablebtn").style.display = "none"; // Hide the disable button when editing
}

// Function to cancel editing
function cancelEdit() {
toggleInputs(false);
document.getElementById("edit-btn").style.display = "inline-block";
document.getElementById("update-btn").style.display = "none";
document.getElementById("cancel-btn").style.display = "none";
document.getElementById("client-disablebtn").style.display = "inline-block"; // Show the disable button again
}