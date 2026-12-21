$( function(){

    var navLink = $("ul:first-child a#bkeep");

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

    $("div.input-box span#bkeep-passfield img").on("click", function(){

        var passfield = $("div.input-box span#bkeep-passfield input[name=bkeeper-password]");

        if($("div.input-box span#bkeep-passfield img").attr("id") === "see"){
            $(this).removeAttr("id");
            passfield.attr("type", "text");
            $(this).attr("src", "/admin/assets/unsee.png");
        }else{
            $(this).attr("id", "see");
            passfield.attr("type", "password");
            $(this).attr("src", "/admin/assets/see.png");
        }
    });
});


// document.addEventListener("DOMContentLoaded", function () {
//     const generateBtn = document.querySelector(".generatebtn");
//     const passwordField = document.getElementById("bkeeper-password");
//     const nameField = document.getElementById("bookkeeper-name");

//     generateBtn.addEventListener("click", function () {
//         passwordField.value = generatePassword(nameField.value);
//     });

//     function generatePassword(fullName) {
//         const numbers = "0123456789";
//         const specialChars = "@$";

//         // Trim spaces from the full name
//         fullName = fullName.trim();

//         // Extract surname (last name)
//         let surname = "User"; // Default if input is empty
//         if (fullName.includes(",")) {
//             surname = fullName.split(",")[0].trim(); // Take the first part before the comma
//         } else if (fullName !== "") {
//             surname = fullName.split(" ")[0].trim(); // If no comma, take the first word (as a fallback)
//         }

//         // Ensure the first letter is uppercase
//         surname = surname.charAt(0).toUpperCase() + surname.slice(1).toLowerCase();

//         // Pick a random special character (@ or $)
//         let specialChar = specialChars[Math.floor(Math.random() * specialChars.length)];

//         // Generate a random 3-digit number
//         let randomNumber = "";
//         for (let i = 0; i < 3; i++) {
//             randomNumber += numbers[Math.floor(Math.random() * numbers.length)];
//         }

//         return surname + specialChar + randomNumber;
//     }
// });

document.addEventListener("DOMContentLoaded", function () {
    const saveBtn = document.querySelector(".savebtn");
    const saveNewBtn = document.querySelector(".bkeepsavebtn");
    const cancelBtn = document.querySelector(".bkeepcancelbtn");
    const verifyBtn = document.querySelector(".verifybtn"); 
    const inputFields = document.querySelectorAll("input[type='text'], input[type='password'], input[type='email']");
    
    let isNewButtonClicked = false; // Flag to track if "New" button was clicked

    if (verifyBtn) {
        verifyBtn.disabled = true;
    }

  

    // Modify the Bookkeeper click event to check the flag
    document.querySelectorAll(".clickable-row-bkeeper").forEach(row => {
        row.addEventListener("click", function () {
            if (isNewButtonClicked) {
                return; // Do nothing if "New" button was clicked
            }

            // Populate the input fields if New button was NOT clicked
            document.getElementById("bkeep_id").value = this.getAttribute("data-id");
            document.getElementById("bookkeeper-name").value = this.getAttribute("data-name");
            // document.getElementById("bkeeper-password").value = this.getAttribute("data-password");
            // document.getElementById("bkeeper_pass_hidden").value = this.getAttribute("data-password");
            document.getElementById("bkeeper_email").value = this.getAttribute("data-email");
            document.getElementById("bkeeper_email_hidden").value = this.getAttribute("data-email");
            document.getElementById("bkeeperids").value = this.getAttribute("data-id");
            document.getElementById("bclientids").value = this.getAttribute("data-client-id");

            const clientId = this.getAttribute("data-client-id");
            document.getElementById("bclientids").value = clientId;
            
            if (clientId) {
                fetchBusinesses(clientId);
            }
        });
    });

    function fetchBusinesses(clientId) {
        fetch("bkeep.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `bclientids=${clientId}`
        })
        .then(response => response.json())
        .then(data => {
            const businessSelect = document.getElementById("business-names");
            businessSelect.innerHTML = "<option value=''>Choose Business</option>";

            data.forEach(business => {
                const option = document.createElement("option");
                option.value = business.BusinessID;
                option.textContent = business.BusinessName;
                option.setAttribute("data-branch", business.BranchAddress);
                businessSelect.appendChild(option);
            });
        })
        .catch(error => console.error("Error fetching businesses:", error));
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const emailField = document.getElementById("bkeeper_email");
    const passwordField = document.getElementById("bkeeper-password");
    const hiddenPassField = document.getElementById("bkeeper_pass_hidden");

    emailField.addEventListener("input", function () {
        if (emailField.value.trim() !== "") {
            const generatedPassword = generatePassword();
            passwordField.value = generatedPassword;
            hiddenPassField.value = generatedPassword;
        }
    });

    function generatePassword() {
        const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*";
        let password = "";
        for (let i = 0; i < 8; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return password;
    }
});

$(document).ready(function () { 
    const verifyBtn = $("#verifybtn");
    const emailInput = $("#bkeeper_email");
    const hiddenEmail = $("#bkeeper_email_hidden");
    let isVerifying = false;
    let storedEmail = "";

    verifyBtn.on("click", function () {
        let email = emailInput.val().trim();

        if (!isVerifying && verifyBtn.text() === "Verify") {
            storedEmail = email;
            sendOTP(email);
        } else if (isVerifying && verifyBtn.text() === "Confirm") {
            verifyOTP();
        } else if (verifyBtn.text() === "Change") {
            resetVerification();
        }
    });

    function sendOTP(email) {
        if (!validateEmail(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        $.ajax({
            url: "bkeep.php",
            type: "POST",
            data: { action: "send_otp", bkeeper_email: email },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    isVerifying = true;
                    emailInput.attr("placeholder", "Enter OTP").val("").attr("type", "text");
                    verifyBtn.text("Confirm").css({ backgroundColor: "#6DA06C", color: "#fff" });
                    alert("OTP has been sent successfully to " + email);
                } else {
                    alert(response.message);
                }
            },
            error: function () {
                alert("An error occurred. Please try again.");
            }
        });
    }

    function verifyOTP() {
        const otpCode = emailInput.val().trim();
        if (!otpCode) {
            alert("Please enter the OTP.");
            return;
        }

        $.ajax({
            url: "bkeep.php",
            type: "POST",
            data: { action: "verify_otp", otp_code: otpCode },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    isVerifying = false;
                    emailInput.attr("type", "text").val(storedEmail).prop("disabled", true);
                    hiddenEmail.val(storedEmail); // ✅ Store verified email
                    verifyBtn.text("Change").css("backgroundColor", "#A7A7A7");
                    alert("Email " + storedEmail + " has been verified successfully!");
                } else {
                    alert(response.message);
                }
            },
            error: function () {
                alert("An error occurred. Please try again.");
            }
        });
    }

    function resetVerification() {
        isVerifying = false;
        emailInput.attr("type", "text").val("").attr("placeholder", "Email Address").prop("disabled", false);
        verifyBtn.text("Verify").css("backgroundColor", "");
    }

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const clientRows = document.querySelectorAll(".clickable-row-client");
    const bookkeeperRows = document.querySelectorAll(".clickable-row-bkeeper");
    const businessTableRows = document.querySelectorAll(".business-table-wrapper tbody tr");

    const bookkeeperIDInput = document.getElementById("bkeep_id");
    const bookkeeperNameInput = document.getElementById("bookkeeper-name");
    const bookkeeperPasswordInput = document.getElementById("bkeeper-password");
    const bookkeeperPasswordHidden = document.getElementById("bkeeper_pass_hidden");
    const bookkeeperEmailInput = document.getElementById("bkeeper_email");
    const bookkeeperEmailHidden = document.getElementById("bkeeper_email_hidden");

    const businessIDInput = document.getElementById("bkeep-business");
    const bookkeeperIDsInput = document.getElementById("bkeeperids");
    const clientIDInput = document.getElementById("bclient_id");

    let isNewButtonClicked = false;

    const newBtn = document.querySelector(".bkeepnewbtn");
    const cancelBtn = document.querySelector(".bkeepcancelbtn");

    if (newBtn) {
        newBtn.addEventListener("click", function () {
            isNewButtonClicked = true;
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener("click", function () {
            isNewButtonClicked = false;
        });
    }

    // **Initially Hide Bookkeeper and Business Table Rows**
    bookkeeperRows.forEach(row => row.style.display = "none");
    businessTableRows.forEach(row => row.style.display = "none");

    // Ensure "No Data" message is visible in the Business Table if present
    const noDataRow = document.querySelector(".business-table-wrapper tbody .no-data");
    if (noDataRow) {
        noDataRow.style.display = "table-row";
    }

    function removeActiveClass(rows) {
        rows.forEach(row => row.classList.remove("active-row"));
    }

    // Click Event for Client Rows
    clientRows.forEach(row => {
        row.addEventListener("click", function () {
            removeActiveClass(clientRows);
            this.classList.add("active-row");

            const clientID = row.getAttribute("data-clientid");

            if (clientID) {
                clientIDInput.value = clientID;

                bookkeeperRows.forEach(bkeeperRow => {
                    if (bkeeperRow.getAttribute("data-client-id") === clientID) {
                        bkeeperRow.style.display = ""; // Show matching bookkeeper rows
                    } else {
                        bkeeperRow.style.display = "none"; // Hide non-matching rows
                    }
                });
            }
        });
    });

    // Click Event for Bookkeeper Rows
    bookkeeperRows.forEach(row => {
        row.addEventListener("click", function () {
            if (isNewButtonClicked) return;

            removeActiveClass(bookkeeperRows);
            this.classList.add("active-row");

            const bookkeeperID = this.getAttribute("data-id");
            const bookkeeperName = this.getAttribute("data-name");
            const bookkeeperPassword = this.getAttribute("data-password");
            const bookkeeperEmail = this.getAttribute("data-email");

            bookkeeperIDInput.value = bookkeeperID;
            bookkeeperNameInput.value = bookkeeperName;
            // bookkeeperPasswordInput.value = bookkeeperPassword;
            // bookkeeperPasswordHidden.value = bookkeeperPassword;
            bookkeeperEmailInput.value = bookkeeperEmail;
            bookkeeperEmailHidden.value = bookkeeperEmail;
            bookkeeperIDsInput.value = bookkeeperID;

            let hasValidData = false;
            businessTableRows.forEach(businessRow => {
                if (businessRow.getAttribute("data-id") === bookkeeperID && businessRow.getAttribute("data-business-id")) {
                    businessRow.style.display = "table-row";
                    hasValidData = true;
                } else {
                    businessRow.style.display = "none";
                }
            });

            // Show "No Data" message if no valid business rows
            if (noDataRow) {
                noDataRow.style.display = hasValidData ? "none" : "table-row";
            }
        });
    });

    // **Double Click Event to Reset Everything**
    document.addEventListener("dblclick", function () {
        // Clear input fields
        bookkeeperIDInput.value = "";
        bookkeeperNameInput.value = "";
        bookkeeperPasswordInput.value = "";
        bookkeeperPasswordHidden.value = "";
        bookkeeperEmailInput.value = "";
        bookkeeperEmailHidden.value = "";
        bookkeeperIDsInput.value = "";
        businessIDInput.value = "";
        clientIDInput.value = "";

        // Reset table rows visibility
        clientRows.forEach(row => row.style.display = "table-row");
        bookkeeperRows.forEach(row => row.style.display = "none");
        businessTableRows.forEach(row => row.style.display = "none");

        // Remove active class from all rows
        removeActiveClass(clientRows);
        removeActiveClass(bookkeeperRows);

        // Ensure "No Data" message is shown in Business Table
        if (noDataRow) {
            noDataRow.style.display = "table-row";
        }
    });
});
    function updateBusinessInfo() {
        const businessSelect = document.getElementById('business-names');
        const branchSelect = document.getElementById('business-branches');
        const hiddenInput = document.getElementById('bkeep-business');
        
        // Get selected values
        const selectedBusiness = businessSelect.options[businessSelect.selectedIndex];

        // If "Choose Business" is selected, reset everything
        if (selectedBusiness.value === "") {
            hiddenInput.value = ""; // Clear hidden Business ID
            branchSelect.innerHTML = "<option value=''>Choose Branch</option>"; // Reset Branch dropdown
            return; // Stop further execution
        }

        // If a business is selected (other than "Choose Business")
        if (selectedBusiness.value) {
            const businessName = selectedBusiness.getAttribute('data-name');
            const branchAddress = selectedBusiness.getAttribute('data-branch');
            
            // Set the hidden input to Business ID
            hiddenInput.value = selectedBusiness.value;

            // Clear existing branch options
            branchSelect.innerHTML = "<option value=''>Choose Branch</option>";
            
            // Create a new branch option dynamically based on the selected business
            const branchOption = document.createElement("option");
            branchOption.value = selectedBusiness.value;
            branchOption.textContent = branchAddress;
            branchSelect.appendChild(branchOption);

            // Optionally, set the branch select value to the corresponding branch
            branchSelect.value = selectedBusiness.value;
        }
    }


//DISABLED PEOPLE MODAL

/* Modal for Disabled People  */
document.addEventListener("DOMContentLoaded", function () {
    const modalTrigger = document.getElementById("disabled-acc-bkeep"); // Correct selector
    const modal = document.getElementById("disabledAccountModal"); // Ensure this ID exists in your HTML
    const closeButton = document.querySelector(".disable-modal-header button");

    // Function to open modal
    function openModal() {
        if (modal) {
            modal.style.display = "flex";
        } else {
            console.error("Modal with ID 'disabledAccountModal' not found.");
        }
    }

    // Function to close modal
    function closeModal() {
        if (modal) {
            modal.style.display = "none";
        }
    }

    // Add event listener to the trigger link
    if (modalTrigger) {
        modalTrigger.addEventListener("click", function (event) {
            event.preventDefault(); // Prevent default anchor behavior
            openModal();
        });
    } else {
        console.error("Element with ID 'disabled-acc-bkeep' not found.");
    }

    // Close modal when clicking the close button
    if (closeButton) {
        closeButton.addEventListener("click", function () {
            closeModal();
        });
    } else {
        console.error("Close button inside '.disable-modal-header' not found.");
    }
});


$(document).ready(function() {
    function filterTable() {
        var searchValue = $("#disabled-search-input").val().toLowerCase();
        var roleValue = $("#roleFilter").val().toLowerCase();

        $("#disableddatafilteration tr").each(function() {
            var name = $(this).find("td:eq(0)").text().toLowerCase();
            var email = $(this).find("td:eq(1)").text().toLowerCase();
            var role = $(this).find("td:eq(2)").text().toLowerCase();

            var matchesSearch = (name.includes(searchValue) || email.includes(searchValue));
            var matchesRole = (roleValue === "" || role === roleValue);

            $(this).toggle(matchesSearch && matchesRole);
        });
    }

    $("#disabled-search-input, #roleFilter").on("keyup change", filterTable);
});


function updateBusinessInfo() {
    const businessSelect = document.getElementById('business-names');
    const branchSelect = document.getElementById('business-branches');
    const hiddenInput = document.getElementById('bkeep-business');
    
    // Get selected values
    const selectedBusiness = businessSelect.options[businessSelect.selectedIndex];

    // If "Choose Business" is selected, reset everything
    if (selectedBusiness.value === "") {
        hiddenInput.value = ""; // Clear hidden Business ID
        branchSelect.innerHTML = "<option value=''>Choose Branch</option>"; // Reset Branch dropdown
        return; // Stop further execution
    }

    // If a business is selected (other than "Choose Business")
    if (selectedBusiness.value) {
        const businessName = selectedBusiness.getAttribute('data-name');
        const branchAddress = selectedBusiness.getAttribute('data-branch');
        
        // Set the hidden input to Business ID
        hiddenInput.value = selectedBusiness.value;

        // Clear existing branch options
        branchSelect.innerHTML = "<option value=''>Choose Branch</option>";
        
        // Create a new branch option dynamically based on the selected business
        const branchOption = document.createElement("option");
        branchOption.value = selectedBusiness.value;
        branchOption.textContent = branchAddress;
        branchSelect.appendChild(branchOption);

        // Optionally, set the branch select value to the corresponding branch
        branchSelect.value = selectedBusiness.value;
    }
}



document.addEventListener("DOMContentLoaded", function () {
    let selectedEmail = null;

    // Use event delegation to handle row selection
    document.getElementById("disableddatafilteration").addEventListener("click", function (event) {
        let row = event.target.closest(".clickable-rows");
        if (row) {
            selectedEmail = row.getAttribute("data-email"); // Store email from clicked row
            console.log("Selected email:", selectedEmail); // Debugging output
        }
    });

    // Enable Button Click
    document.getElementById("accbtn-enable").addEventListener("click", function () {
        if (!selectedEmail) {
            alert("Please select a user to enable.");
            return;
        }

        if (!confirm("Are you sure you want to enable this user?")) {
            return;
        }

        fetch("bkeep.php",  {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "enable_email=" + encodeURIComponent(selectedEmail)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert("Failed to enable user: " + (data.error || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred while enabling the user.");
        });
    });

    // Delete Button Click
    document.getElementById("accbtn-delete").addEventListener("click", function () {
        console.log("Delete button clicked!");

        if (!selectedEmail) {
            alert("Please select a user to delete.");
            return;
        }

        if (!confirm("Are you sure you want to delete this user?")) {
            return;
        }

         fetch("bkeep.php",  {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "delete_email=" + encodeURIComponent(selectedEmail)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert("Failed to delete user: " + (data.error || "Unknown error"));
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("An error occurred while deleting the user.");
        });
    });
});


//Populate the hidden email
    document.addEventListener("DOMContentLoaded", function () {
        const bookkeeperEmailInput = document.getElementById("bkeeper_email");
        const bookkeeperEmailHidden = document.getElementById("bkeeper_email_hidden");

        if (bookkeeperEmailInput && bookkeeperEmailHidden) {
            bookkeeperEmailInput.addEventListener("input", function () {
                bookkeeperEmailHidden.value = this.value;
            });
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        let passwordField = document.getElementById("bkeeper-password");
        let emailField = document.getElementById("bkeeper_email_hidden");
        let clientField = document.getElementById("bclient_id");
        let bkeepname = document.getElementById("bookkeeper-name");
        let submitButtons = [document.getElementById("bkeep-savebtn"), document.getElementById("save")];
    
        submitButtons.forEach(button => {
            if (button) {
                button.addEventListener("click", function (event) {
                    let passwordValue = passwordField.value.trim();
                    let emailValue = emailField.value.trim();
                    let clientValue = clientField.value.trim();
                    let bkeepValue = bkeepname.value.trim();
    
                    if (clientValue === "") {
                        event.preventDefault();
                        showRemind("Please select a client in the client table before adding a bookkeeper.");
                        return;
                    }
    
                    if (bkeepValue === "") {
                        event.preventDefault();
                        showRemind("Please input the bookkeeper name.");
                        return;
                    }
    
                    if (emailValue === "") {
                        event.preventDefault();
                        showRemind("Email cannot be empty.");
                        return;
                    }
    
                    if (passwordValue === "") {
                        event.preventDefault();
                        showRemind("Password cannot be empty.");
                        return;
                    }
    
                    // If all fields are filled, submit the form
                    document.getElementById("BkeepForm").submit();
                });
            }
        });
    
        // Function to show validation messages using .remind
        function showRemind(message) {
            $("div.remind span#message").html(message);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        let clientField = document.getElementById("bclient_id");
        let submitButtons = [document.getElementById("disable")];
    
        submitButtons.forEach(button => {
            if (button) {
                button.addEventListener("click", function (event) {
                    let clientValue = clientField.value.trim();
               
    
                    if (clientValue === "") {
                        event.preventDefault();
                        showRemind("Please select a client in the client table before adding a bookkeeper.");
                        return;
                    }
              
                    // If all fields are filled, submit the form
                    document.getElementById("BkeepForm").submit();
                });
            }
        });
    
        // Function to show validation messages using .remind
        function showRemind(message) {
            $("div.remind span#message").html(message);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });


    document.addEventListener("DOMContentLoaded", function () {
        let bookkeeperField = document.getElementById("bkeeperids");
        let clientIDsField = document.getElementById("bclientids");
        let submitButtons = [document.getElementById("bkeepsave")];
    
        submitButtons.forEach(button => {
            if (button) {
                button.addEventListener("click", function (event) {
                    let bookkeeperValue = bookkeeperField.value.trim();
                    let clientIDsValue = clientIDsField.value.trim();
    
    
                    if (bookkeeperValue === "" || clientIDsValue === "") {
                        event.preventDefault();
                        showRemind("Please select a bookkeeper");
                        return;
                    }
    
                    // If all fields are filled, submit the form
                    document.getElementById("BusinessForm").submit();
                });
            }
        });
    
        // Function to show validation messages using .remind
        function showRemind(message) {
            $("div.remind span#message").html(message);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });

