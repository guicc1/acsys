$( function(){

    var navLink = $("ul:last-child a#profiles");
    var navLink1 = $("ul:first-child a");
    var switcher = $("span.switcher");

    var cont = $("div.nav-cont");

    navLink.click( function(){

        var index = 2
        actives = index

        $("li", navLink).removeClass("active");
        $("li", navLink1).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", navLink1).removeClass("active");
        $("li span", this).addClass("active");

        switcher.css({ display: "none" });
    });

    navLink.click();

    setTimeout(function () {

        if(actives == 1 || actives == 0){
            $("div.navs").css("border-radius", "30px 30px");
        }else{
            $("div.navs").css("border-radius", "30px 30px");
        }
        
    }, 0);

    cont.hover( function(){
        cont.addClass("open");

        switcher.css({ display: "none" });

        $("div.navs").css("border-radius", "30px 30px");

    }, function(){
        cont.removeClass("open");

        switcher.css({ display: "none" });

        setTimeout(function () {
            $("div.navs").css("border-radius", "30px 30px");
        }, 0);
    });
});

// FOR Clients Profile Container
document.addEventListener("DOMContentLoaded", function () {
    const editBtn = document.getElementById("editbtn-clients");
    const updateBtn = document.getElementById("update-clientsbtn");
    const cancelBtn = document.getElementById("cancelbtn-clients");
    const avatarUpload = document.getElementById("avatar-upload");
    const avatarPreview = document.getElementById("avatar-preview");
    const inputs = document.querySelectorAll(".edit-input, .client-tins");
    const clientDeInput = document.getElementById("clientde"); // Date input field

    // Store initial input values for cancel functionality
    let initialValues = {};

    // Set initial styles for disabled input fields
    inputs.forEach(input => {
        input.style.backgroundColor = "white";  // Set white background
        input.style.border = "none";  // Remove border
        initialValues[input.name] = input.value; // Store initial values
    });

    // Function to enable editing (EXCEPT clientde)
    editBtn.addEventListener("click", function () {
        inputs.forEach(input => {
            if (input !== clientDeInput) { 
                clientDeInput.style.border = "1px solid #ccc";
                input.removeAttribute("disabled");
                input.style.backgroundColor = "";  // Reset background color
                input.style.border = "";  // Reset border
            }
        });

        // Enable avatar upload
        avatarUpload.removeAttribute("disabled");

        // Show Update and Cancel buttons, hide Edit button
        updateBtn.removeAttribute("hidden");
        cancelBtn.removeAttribute("hidden");
        editBtn.style.display = "none";
    });

    // Function to cancel editing
    cancelBtn.addEventListener("click", function () {
        inputs.forEach(input => {
            input.setAttribute("disabled", "true");
            input.style.backgroundColor = "white";  
            input.style.border = "none";
            input.value = initialValues[input.name]; // Reset values to initial state
        });

        // Keep clientde disabled
        clientDeInput.setAttribute("disabled", "true");

        // Disable avatar upload
        avatarUpload.setAttribute("disabled", "true");

        // Hide Update and Cancel buttons, show Edit button
        updateBtn.setAttribute("hidden", "true");
        cancelBtn.setAttribute("hidden", "true");
        editBtn.style.display = "inline-block";
    });

    // Function to update avatar preview when an image is selected
    avatarUpload.addEventListener("change", function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                avatarPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
});


// Business Profile Inable Input fields

// document.addEventListener("DOMContentLoaded", function () {
//     const editBtn = document.querySelector(".clientsideprof-editbtn");

//     editBtn.addEventListener("click", function () {
//         document.querySelectorAll(".business-info-item").forEach(item => {
//             const text = item.querySelector(".display-text");
//             const input = item.querySelector(".edit-input");

//             if (text.style.display !== "none") {
//                 text.style.display = "none";
//                 input.style.display = "block";
//                 input.removeAttribute("disabled");
//             } else {
//                 text.textContent = input.value;
//                 text.style.display = "block";
//                 input.style.display = "none";
//                 input.setAttribute("disabled", "true");
//             }
//         });
//     });
// })



// Business Profile Enable Input fields function
document.addEventListener("DOMContentLoaded", function () {
    // Select all rows
    document.querySelectorAll(".businessdata-container").forEach((container) => {
        const editButton = container.querySelector(".editbus-btn");
        const deleteButton = container.querySelector(".deletebus-btn");
        const cancelButton = container.querySelector(".cancelbtns-clients");
        const updateButton = container.querySelector(".busupdate-btn");

        if (editButton && cancelButton && updateButton && deleteButton) {
            let initialValues = {}; // Store initial input values

            // Ensure inputs start with a white background and no border
            container.querySelectorAll("input, select").forEach(input => {
                input.style.backgroundColor = "white"; // White background initially
                input.style.border = "none"; 
            });

            editButton.addEventListener("click", function () {
                console.log("Edit button clicked!");

                // Store initial values before enabling inputs
                const inputs = container.querySelectorAll("input, select");
                inputs.forEach(input => {
                    initialValues[input.name] = input.value; // Store original values
                });

                // Hide Edit & Delete buttons
                editButton.style.display = "none";
                deleteButton.style.display = "none";

                // Show Update & Cancel buttons
                updateButton.style.display = "inline-block"; 
                cancelButton.style.display = "inline-block"; 

                // Enable all inputs and selects
                inputs.forEach(input => {
                    input.removeAttribute("disabled");
                    input.style.backgroundColor = "white";  // Ensure background remains white
                    input.style.border = '1px solid #ccc';  // Add border on edit
                });
            });

            cancelButton.addEventListener("click", function () {
                console.log("Cancel button clicked!");

                // Disable all input fields and revert values
                const inputs = container.querySelectorAll("input, select");
                inputs.forEach(input => {
                    input.setAttribute("disabled", "true");
                    input.value = initialValues[input.name]; // Reset to initial values
                    input.style.backgroundColor = "white";  // White background on cancel
                    input.style.border = "none"; // Remove border again
                });

                // Hide Update & Cancel buttons
                updateButton.style.display = "none"; 
                cancelButton.style.display = "none"; 

                // Show Edit & Delete buttons again
                editButton.style.display = "inline-block"; 
                deleteButton.style.display = "inline-block"; 
            });
        } else {
            console.error("Buttons not found in this row!");
        }
    });
});


// Client Profile Form Validation
document.addEventListener("DOMContentLoaded", function () {
    let updateButton = document.getElementById("update-clientsbtn");
    let form = document.getElementById("CProfileForm");

    if (updateButton) {
        updateButton.addEventListener("click", function (event) {
            let requiredFields = [
                "clientlname", "clientfname", "clientcontact", "clienteml", "clientds", "hidden-clientde",
                "clienttin", "clientmname", "clsuffixes", "clientval"
            ];
            let isValid = true;
            let tinValid = true;
            let contactValid = true;

            requiredFields.forEach(fieldId => {
                let field = document.getElementById(fieldId);
                if (field && (field.value.trim() === "" || field.disabled)) {
                    isValid = false;
                }
            });

            // Validate TIN format (XXXX-XXXX-XXXX)
            let clientTinInput = document.getElementById("clienttin");
            if (clientTinInput) {
                let tinPattern = /^\d{4}-\d{4}-\d{4}$/;
                if (!tinPattern.test(clientTinInput.value)) {
                    tinValid = false;
                }
            }

            // Validate Contact Number (exactly 11 digits)
            let clientContactInput = document.getElementById("clientcontact");
            if (clientContactInput) {
                let contactPattern = /^\d{11}$/; // Ensures exactly 11 digits
                if (!contactPattern.test(clientContactInput.value.replace(/\D/g, ""))) {
                    contactValid = false;
                }
            }

            if (!isValid) {
                event.preventDefault();
                showRemind("Please ensure all required fields are filled and editable before submitting.");
                return false;
            }

            if (!tinValid) {
                event.preventDefault();
                showRemind("Invalid TIN format! Example: 1234-5678-9012");
                return false;
            }

            if (!contactValid) {
                event.preventDefault();
                showRemind("Invalid Contact Number! It must be exactly 11 digits.");
                return false;
            }

            // If all validations pass, submit the form
            form.submit();
        });
    }

    // Function to show validation messages
    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }

    // TIN Formatting and Real-Time Validation
    const clientTinInput = document.getElementById("clienttin");
    if (clientTinInput) {
        clientTinInput.addEventListener("input", function () {
            let value = this.value.replace(/\D/g, ""); // Remove non-digits
            if (value.length > 12) value = value.slice(0, 12); // Limit to 12 digits

            // Format as XXXX-XXXX-XXXX
            let formatted = value.replace(/(\d{4})(\d{0,4})(\d{0,4})/, (match, p1, p2, p3) => {
                return [p1, p2, p3].filter(Boolean).join("-");
            });

            this.value = formatted;
        });
    }

    // Contact Number Formatting (Allow Only Numbers)
    const clientContactInput = document.getElementById("clientcontact");
    if (clientContactInput) {
        clientContactInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 11); // Only digits, max 11
        });
    }
});


// Business Profile & 
document.addEventListener("DOMContentLoaded", function () {
    const updateButtons = document.querySelectorAll(".busupdate-btn");
    const businessTINInputs = document.querySelectorAll("input[name='BusinessTIN']");

    // ✅ Auto-format Business TIN input
    businessTINInputs.forEach(input => {
        input.addEventListener("input", function () {
            let value = input.value.replace(/\D/g, ""); // Remove non-numeric characters
            if (value.length > 12) value = value.substring(0, 12); // Limit to 12 digits

            // Format as XXXX-XXXX-XXXX
            if (value.length > 4) value = value.slice(0, 4) + "-" + value.slice(4);
            if (value.length > 9) value = value.slice(0, 9) + "-" + value.slice(9);

            input.value = value; // Update input field
        });
    });

    updateButtons.forEach((updateButton) => {
        updateButton.addEventListener("click", function (event) {
            const form = updateButton.closest("form");

            if (!form) {
                console.error("Form not found!");
                return;
            }

            // Get Business TIN input
            const businessTINInput = form.querySelector("input[name='BusinessTIN']");
            if (!businessTINInput) {
                console.error("BusinessTIN input field not found!");
                return;
            }

            const tinPattern = /^\d{4}-\d{4}-\d{4}$/;

            // ✅ Validate Business TIN format
            if (!tinPattern.test(businessTINInput.value.trim())) {
                showRemind("Invalid Business TIN format. Please enter in 1234-5678-9012 format.");
                event.preventDefault();
                return;
            }

            // Validate if all fields are filled
            const inputs = form.querySelectorAll("input:not([type='hidden']), select");
            let isValid = true;

            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    isValid = false;
                }
            });

            if (!isValid) {
                showRemind("Please fill up all the fields before updating.");
                event.preventDefault();
                return;
            }
        });
    });

    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }
});





// Add Business Modal Open Function
document.addEventListener("DOMContentLoaded", function () {
    document.querySelector(".addbusinessbtn-clientprof").addEventListener("click", function() {
        document.getElementById("addBusModal").style.display = "block";
    });

    function closeModal() {
        document.getElementById("addBusModal").style.display = "none";
    }

    // Select the close button and attach the event listener
    document.querySelector(".addbus-close").addEventListener("click", closeModal);

    window.addEventListener("click", function(event) {
        if (event.target === document.getElementById("addBusModal")) {
            closeModal();
        }
    });
});

// FOR SHOWING HIDDEN TIN INPUT FIELD
document.addEventListener("DOMContentLoaded", function () {
    // Handle Business TIN field visibility
    let bustinSelector = document.getElementById('BustinSelector');
    let bustinField = document.getElementById('bustinField');
    let bustinInput = document.getElementById('Bustin');

    bustinSelector.addEventListener('change', function () {
        if (this.value === 'NON-VAT-REG-TIN' || this.value === 'VAT-REG-TIN') {
            bustinField.style.display = 'block';
        } else {
            bustinField.style.display = 'none';
        }
    });

    // ✅ Auto-format Business TIN input as XXXX-XXXX-XXXX
    if (bustinInput) {
        bustinInput.addEventListener("input", function () {
            let value = bustinInput.value.replace(/\D/g, ""); // Remove non-numeric characters
            if (value.length > 12) value = value.substring(0, 12); // Limit to 12 digits

            // Format as XXXX-XXXX-XXXX
            if (value.length > 4) value = value.slice(0, 4) + "-" + value.slice(4);
            if (value.length > 9) value = value.slice(0, 9) + "-" + value.slice(9);

            bustinInput.value = value; // Update input field
        });
    }

    // ✅ Form validation
    document.getElementById('addBusForm').addEventListener('submit', function (event) {
        let busname = document.getElementById('Busname').value.trim();
        let busadd = document.getElementById('Busadd').value.trim();
        let busbcode = document.getElementById('Busbcode').value.trim();
        let buscat = document.getElementById('Buscat').value;
        let bustinSelectorValue = bustinSelector.value;
        let bustin = bustinInput ? bustinInput.value.trim() : '';

        // Check if required fields are empty
        if (busname === '' || busadd === '' || busbcode === '' || buscat === '') {
            event.preventDefault(); // Prevent form submission
            showRemind('Please fill in all required fields.');
            return;
        }

        // Check if Business TIN selection is valid
        if (bustinSelectorValue === 'N/A') {
            event.preventDefault();
            showRemind('Please choose your available Business TIN.');
            return;
        }

        // Validate Business TIN format if required
        if ((bustinSelectorValue === 'NON-VAT-REG-TIN' || bustinSelectorValue === 'VAT-REG-TIN')) {
            const tinPattern = /^\d{4}-\d{4}-\d{4}$/;
            
            if (bustin === '') {
                event.preventDefault();
                showRemind('Please enter your Business TIN.');
                return;
            }

            if (!tinPattern.test(bustin)) {
                event.preventDefault();
                showRemind('Invalid Business TIN format. Please enter in 1234-5678-9012 format.');
                return;
            }
        }
    });

    // ✅ Function to show alert message
    function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(1000).fadeOut(3000);
    }
});


//
document.addEventListener("DOMContentLoaded", function () {
    const dateStart = document.getElementById("clientds");
    const dateEnd = document.getElementById("clientde");
    const hiddenDateEnd = document.getElementById("hidden-clientde");
    const validity = document.getElementById("clientval");

    dateStart.addEventListener("change", function () {
        if (dateStart.value) {
            let startDate = new Date(dateStart.value);
            startDate.setFullYear(startDate.getFullYear() + 3); // Add 3 years

            // Format date to YYYY-MM-DD
            let endDate = startDate.toISOString().split("T")[0];

            // Set values
            dateEnd.value = endDate;
            hiddenDateEnd.value = endDate;
            validity.value = "3 Years";
        }
    });
});


