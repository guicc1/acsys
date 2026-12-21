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




document.addEventListener("DOMContentLoaded", function () {
    const generateBtn = document.querySelector(".generatebtn");
    const passwordField = document.getElementById("bkeeper-password");
    const nameField = document.getElementById("bookkeeper-name");

    // generateBtn.addEventListener("click", function () {
    //     passwordField.value = generatePassword(nameField.value);
    // });

    // function generatePassword(fullName) {
    //     const numbers = "0123456789";
    //     const specialChars = "@$";

    //     // Trim spaces from the full name
    //     fullName = fullName.trim();

    //     // Extract surname (last name)
    //     let surname = "User"; // Default if input is empty
    //     if (fullName.includes(",")) {
    //         surname = fullName.split(",")[0].trim(); // Take the first part before the comma
    //     } else if (fullName !== "") {
    //         surname = fullName.split(" ")[0].trim(); // If no comma, take the first word (as a fallback)
    //     }

    //     // Ensure the first letter is uppercase
    //     surname = surname.charAt(0).toUpperCase() + surname.slice(1).toLowerCase();

    //     // Pick a random special character (@ or $)
    //     let specialChar = specialChars[Math.floor(Math.random() * specialChars.length)];

    //     // Generate a random 3-digit number
    //     let randomNumber = "";
    //     for (let i = 0; i < 3; i++) {
    //         randomNumber += numbers[Math.floor(Math.random() * numbers.length)];
    //     }

    //     return surname + specialChar + randomNumber;
    // }
});

// Add Bookkeeper Form Fields Function
document.addEventListener("DOMContentLoaded", function () {
    const newBtn = document.querySelector(".bkeepnewbtn");
    const saveBtn = document.querySelector(".savebtn");
    const saveNewBtn = document.querySelector(".bkeepsavebtn");
    const cancelBtn = document.querySelector(".bkeepcancelbtn");
    const passinput = document.querySelector(".password");
    const inputFields = document.querySelectorAll("input:not(#disabled-search-input)[type='text'], input[type='password'], input[type='email']");
    const tableBody = document.querySelector(".bkeeper-table"); // Adjust this selector based on your actual HTML structure

    let isNewButtonClicked = false; // Flag to track if "New" button was clicked
    passinput.style.display = "none";

    // "New" button click event
    newBtn.addEventListener("click", function () {
        isNewButtonClicked = true; // Set flag to true
        newBtn.style.display = "none";
        saveBtn.style.display = "none";
        disable.style.display = "none";
        saveNewBtn.style.display = "inline-block";
        cancelBtn.style.display = "inline-block";
        passinput.style.display = "flex";

        // Clear all input fields and make them editable
        inputFields.forEach(input => {
            input.value = "";
            input.disabled = false; // Enable input fields
        });

        console.log("New mode activated: isNewButtonClicked = ", isNewButtonClicked);
    });

    // "Cancel" button click event
    cancelBtn.addEventListener("click", function () {
        isNewButtonClicked = false; // Reset flag
        newBtn.style.display = "inline-block";
        saveBtn.style.display = "inline-block";
        saveNewBtn.style.display = "none";
        cancelBtn.style.display = "none";
        disable.style.display = "inline-block";
        passinput.style.display = "none";

        // Clear all input fields and disable them
        inputFields.forEach(input => {
            input.value = "";
            input.disabled = true; // Disable input fields again
        });

        console.log("Cancel clicked: Fields cleared and disabled.");
    });

    // Use event delegation to prevent row clicks when "New" mode is active
    if (tableBody) {
        tableBody.addEventListener("click", function (event) {
            const row = event.target.closest(".clickable-row-bkeeper");
            if (!row) return; // Ignore clicks outside rows

            if (isNewButtonClicked) {
                console.log("Row click ignored due to 'New' mode.");
                return; // Prevent row click action if "New" button was clicked
            }

            console.log("Row clicked: Populating fields...");
            // Populate the input fields if New button was NOT clicked
            document.getElementById("bkeep_id").value = row.getAttribute("data-id");
            document.getElementById("bookkeeper-name").value = row.getAttribute("data-name");
            document.getElementById("bkeeper-password").value = row.getAttribute("data-password");
            document.getElementById("bkeeper_pass_hidden").value = row.getAttribute("data-password");
            document.getElementById("bkeeper_email").value = row.getAttribute("data-email");
            document.getElementById("bkeeper_email_hidden").value = row.getAttribute("data-email");
            document.getElementById("bkeeperids").value = row.getAttribute("data-id");
        });
    }
});
// document.addEventListener("DOMContentLoaded", function () {
//     const verifyBtn = document.getElementById("verifybtn");
//     const emailInput = document.getElementById("bkeeper_email");

//     verifyBtn.addEventListener("click", function () {
//         if (verifyBtn.innerText === "Verify") {
//             verifyBtn.innerText = "Confirm";
//             verifyBtn.style.backgroundColor = "#6DA06C"; // Confirm button color
//             verifyBtn.style.color = "#fff"; // Text color
//         } else if (verifyBtn.innerText === "Confirm") {
//             verifyBtn.innerText = "Change";
//             verifyBtn.style.backgroundColor = "#A7A7A7"; // Change button color
//             emailInput.disabled = true; // Disable email input
//         } else if (verifyBtn.innerText === "Change") {
//             verifyBtn.innerText = "Verify";
//             verifyBtn.style.backgroundColor = ""; // Reset to default
//             emailInput.disabled = false; // Enable email input
//         }
//     });

//     // Add hover effects using event listeners
//     verifyBtn.addEventListener("mouseenter", function () {
//         if (verifyBtn.innerText === "Confirm") {
//             verifyBtn.style.backgroundColor = "#94DA94"; // Confirm hover color
//         } else if (verifyBtn.innerText === "Change") {
//             verifyBtn.style.backgroundColor = "#1F1F1F"; // Change hover color
//         }
//     });

//     verifyBtn.addEventListener("mouseleave", function () {
//         if (verifyBtn.innerText === "Confirm") {
//             verifyBtn.style.backgroundColor = "#6DA06C"; // Reset Confirm color
//         } else if (verifyBtn.innerText === "Change") {
//             verifyBtn.style.backgroundColor = "#A7A7A7"; // Reset Change color
//         }
//     });
// });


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
    const rows = document.querySelectorAll(".clickable-row-bkeeper");
    const businessTableRows = document.querySelectorAll(".business-table-wrapper tbody tr");

    rows.forEach(row => {
        row.addEventListener("click", function () {
            document.getElementById("bookkeeper-name").value = this.getAttribute("data-name");
            document.getElementById("bkeeper_email").value = this.getAttribute("data-email");
            document.getElementById("bkeeper_email_hidden").value = this.getAttribute("data-email");
            document.getElementById("bkeep_id").value = this.getAttribute("data-id");
            document.getElementById("bkeeperids").value = this.getAttribute("data-id");

            const selectedBookkeeperId = this.getAttribute("data-id");

            // Track if any matching rows are found
            let hasValidData = false;
            businessTableRows.forEach(businessRow => {
                const businessRowId = businessRow.getAttribute("data-id");
                const businessRowBusinessId = businessRow.getAttribute("data-business-id");

                if (businessRowId === selectedBookkeeperId && businessRowBusinessId) {
                    businessRow.style.display = "table-row"; // Show valid rows
                    hasValidData = true;
                } else {
                    businessRow.style.display = "none"; // Hide non-matching rows
                }
            });

            // If no matching rows, show a "No data found" row
            const noDataRow = document.querySelector(".business-table-wrapper tbody .no-data");
            if (noDataRow) {
                noDataRow.style.display = hasValidData ? "none" : "table-row";
            }
        });

        row.addEventListener("dblclick", function () {
            document.getElementById("bookkeeper-name").value = "";
            document.getElementById("bkeeper_email").value = "";
            document.getElementById("bkeeper_email_hidden").value = "";
            document.getElementById("bkeep_id").value = "";
            document.getElementById("bkeeperids").value = "";

            // Show all rows again
            businessTableRows.forEach(businessRow => businessRow.style.display = "table-row");

            const noDataRow = document.querySelector(".business-table-wrapper tbody .no-data");
            if (noDataRow) {
                noDataRow.style.display = "none";
            }
        });
    });
});

function updateBusinessInfo() {
    const businessSelect = document.getElementById('business-names');
    const branchSelect = document.getElementById('business-branches');
    const branchCodeSelect = document.getElementById('business-branch-code');
    const hiddenInput = document.getElementById('bkeep-business');

    // Get selected values
    const selectedBusiness = businessSelect.options[businessSelect.selectedIndex];

    // If "Choose Business" is selected, reset everything
    if (selectedBusiness.value === "") {
        hiddenInput.value = ""; // Clear hidden Business ID
        branchSelect.innerHTML = "<option value=''>Choose Branch</option>"; // Reset Branch dropdown
        branchCodeSelect.innerHTML = "<option value=''>Choose Branch Code</option>"; // Reset Branch Code dropdown
        return; // Stop further execution
    }

    // If a business is selected (other than "Choose Business")
    if (selectedBusiness.value) {
        const businessName = selectedBusiness.getAttribute('data-name');
        const branchAddress = selectedBusiness.getAttribute('data-branch');
        const branchCode = selectedBusiness.getAttribute('data-branch-code'); // Retrieve branch code

        // Set the hidden input to Business ID
        hiddenInput.value = selectedBusiness.value;

        // Clear existing branch and branch code options
        branchSelect.innerHTML = "<option value=''>Choose Branch</option>";
        branchCodeSelect.innerHTML = "<option value=''>Choose Branch Code</option>";

        // Populate Branch dropdown
        const branchOption = document.createElement("option");
        branchOption.value = selectedBusiness.value;
        branchOption.textContent = branchAddress;
        branchSelect.appendChild(branchOption);
        branchSelect.value = selectedBusiness.value;

        // Populate Branch Code dropdown
        const branchCodeOption = document.createElement("option");
        branchCodeOption.value = branchCode;
        branchCodeOption.textContent = branchCode;
        branchCodeSelect.appendChild(branchCodeOption);
        branchCodeSelect.value = branchCode;
    }
}
// Bookkeepeer Email Input = Bookkeeper Hidden Email Value
document.addEventListener("DOMContentLoaded", function () {
    const bookkeeperEmailInput = document.getElementById("bkeeper_email");
    const bookkeeperEmailHidden = document.getElementById("bkeeper_email_hidden");

    if (bookkeeperEmailInput && bookkeeperEmailHidden) {
        bookkeeperEmailInput.addEventListener("input", function () {
            bookkeeperEmailHidden.value = this.value;
        });
    }
});

//Auto Generate Password By Name
document.addEventListener("DOMContentLoaded", function () {
    const nameField = document.getElementById("bookkeeper-name");
    const emailField = document.getElementById("bkeeper_email");
    const passwordField = document.getElementById("bkeeper-password");
    const hiddenPassField = document.getElementById("bkeeper_pass_hidden");

    emailField.addEventListener("input", function () {
        if (emailField.value.trim() !== "" && nameField.value.trim() !== "") {
            const generatedPassword = generatePassword(nameField.value);
            passwordField.value = generatedPassword;
            hiddenPassField.value = generatedPassword;
        }
    });

    function generatePassword(fullName) {
        let lastName = extractLastName(fullName);
        const specialChar = "@";
        const randomNumber = Math.floor(10 + Math.random() * 90); // Generates a two-digit number (10-99)

        return lastName + specialChar + randomNumber;
    }

    function extractLastName(fullName) {
        // Remove extra spaces and split by comma (if exists) or space
        fullName = fullName.trim();
        let lastName = "";

        if (fullName.includes(",")) {
            // Format: "LastName, FirstName MiddleInitial."
            let parts = fullName.split(",");
            lastName = parts[0].trim(); // Get last name
        } else {
            // Format: "FirstName MiddleInitial LastName"
            let parts = fullName.split(" ");
            if (parts.length > 1) {
                lastName = parts[parts.length - 1]; // Get last word as last name
            }
        }

        return capitalizeFirstLetter(lastName);
    }

    function capitalizeFirstLetter(str) {
        return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }
});

// Bookkeeper Form Fields Validation 

document.addEventListener("DOMContentLoaded", function () {
    let passwordField = document.getElementById("bkeeper-password");
    let emailField = document.getElementById("bkeeper_email_hidden");
    let bkeepname = document.getElementById("bookkeeper-name");
    let form = document.getElementById("BkeepForm");

    let submitButtons = [
        document.getElementById("bkeep-savebtn"), 
        document.getElementById("save")
    ];

    submitButtons.forEach(button => {
        if (button) {
            button.addEventListener("click", function (event) {
                let passwordValue = passwordField.value.trim();
                let emailValue = emailField.value.trim();
                let bkeepValue = bkeepname.value.trim();

                // Email validation regex pattern
                let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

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

                if (!emailPattern.test(emailValue)) {
                    event.preventDefault();
                    showRemind("Invalid email format. Example: Juan@gmail.com");
                    return;
                }

                if (passwordValue === "") {
                    event.preventDefault();
                    showRemind("Password cannot be empty.");
                    return;
                }

                form.submit();
            });
        }
    });

    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }
});

document.addEventListener("DOMContentLoaded", function () {
    let bookField = document.getElementById("bkeep_id");
    let submitButtons = [document.getElementById("disable")];

    submitButtons.forEach(button => {
        if (button) {
            button.addEventListener("click", function (event) {
                let clientValue = bookField.value.trim();
           

                if (clientValue === "") {
                    event.preventDefault();
                    showRemind("Please select a bookkeeper before disabling.");
                    return;
                }
          
            
                document.getElementById("BkeepForm").submit();
            });
        }
    });


    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }
});


//Assign Business Form Fields

document.addEventListener("DOMContentLoaded", function () {
    let bookkeeperField = document.getElementById("bkeep-business");
    let bkeeperuseridField = document.getElementById("bkeeperids");
    let submitButtons = [document.getElementById("bkeepsave")];

    submitButtons.forEach(button => {
        if (button) {
            button.addEventListener("click", function (event) {
                let bookkeeperValue = bookkeeperField.value.trim();
                let bkeeperuserValue = bkeeperuseridField.value.trim();



                if (bookkeeperValue === "" || bkeeperuserValue === "") {
                    event.preventDefault();
                    showRemind("Please select a bookkeeper");
                    return;
                }

               
                document.getElementById("BusinessForm").submit();
            });
        }
    });

   
    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }
});



// Bookkeeper disabled people 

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
                alert("Bookkeeper enabled successfully!");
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
                alert("Bookkeeper deleted successfully!");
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



// Disable Modal Functionality 

document.addEventListener("DOMContentLoaded", function () {
    const modalTrigger = document.getElementById("bkeep-disaccount-link"); // Correct selector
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
        var searchValue = $("#disabled-search-input").val().toLowerCase(); // Get the search value

        $("#disableddatafilteration tr").each(function() {
            var name = $(this).find("td:eq(0)").text().toLowerCase(); // Get the name in the first column
            var email = $(this).find("td:eq(1)").text().toLowerCase(); // Get the email in the second column

            // Check if the name or email includes the search value
            var matchesSearch = (name.includes(searchValue) || email.includes(searchValue));

            // Toggle the row visibility based on whether it matches the search
            $(this).toggle(matchesSearch);
        });
    }

    // Bind the filterTable function to the keyup event on the search input
    $("#disabled-search-input").on("keyup", filterTable);
});