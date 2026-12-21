$( function(){

    var navLink = $("ul:first-child a#profiles");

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

document.addEventListener("DOMContentLoaded", function () {
    const editButton = document.getElementById("bkeepprof-edit");
    const updateButton = document.getElementById("bkeepprof-update");
    const inputs = document.querySelectorAll(".bkeepprof-info input");
    const profileImage = document.getElementById("profileImage");
    const profileOverlay = document.querySelector(".bkeepadd-profile-overlay");
    const fileInput = document.getElementById("bkeep-profile");

    let isEditing = false;

    editButton.addEventListener("click", function () {
        inputs.forEach(input => input.removeAttribute("disabled"));
        editButton.style.display = "none";
        updateButton.style.display = "inline-block";

        // Enable profile picture upload
        profileOverlay.style.opacity = "1";
        profileOverlay.style.cursor = "pointer";
        profileOverlay.classList.add("clickable");

        isEditing = true;
    });

    updateButton.addEventListener("click", function (event) {
        let allFilled = true;
        inputs.forEach(input => {
            if (!input.value.trim()) {
                allFilled = false;
            }
        });

        if (!allFilled) {
            alert("Please fill all fields before updating.");
            event.preventDefault();
        }
    });

    // Open file input when clicking the overlay
    profileOverlay.addEventListener("click", function () {
        if (isEditing) {
            fileInput.click();
        }
    });

    // Display selected image
    fileInput.addEventListener("change", function () {
        const file = fileInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                profileImage.src = e.target.result; // Preview image
            };
            reader.readAsDataURL(file);
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const editButton = document.getElementById("bkeeper-editbtn");
    const cancelButton = document.getElementById("bkeeper-cancelbtn");
    const updateButton = document.getElementById("bkeeper-updtbtn");

    // Store initial input values for reset
    let initialValues = {};

    editButton.addEventListener("click", function () {
        let isEditing = editButton.textContent === "Edit";

        // Toggle button visibility
        editButton.style.display = "none";
        cancelButton.style.display = "inline-block";
        updateButton.style.display = "inline-block";

        // Enable inputs and store their initial values
        document.querySelectorAll("#bkeeper-name, #bkeeper-email, #bkeeper-password, #bkeeper-confirm-password").forEach(input => {
            if (isEditing) {
                initialValues[input.id] = input.value; // Store original values
                input.removeAttribute("disabled");
            }
        });

        // Show confirm password field
        document.getElementById("confirm-password-container").style.display = isEditing ? "block" : "none";
    });

    cancelButton.addEventListener("click", function () {
        // Hide update and cancel buttons, show edit button
        editButton.style.display = "inline-block";
        cancelButton.style.display = "none";
        updateButton.style.display = "none";

        // Disable inputs and revert values
        document.querySelectorAll("#bkeeper-name, #bkeeper-email, #bkeeper-password, #bkeeper-confirm-password").forEach(input => {
            input.value = initialValues[input.id]; // Reset to initial values
            input.setAttribute("disabled", "true");
        });

        // Hide confirm password field
        document.getElementById("confirm-password-container").style.display = "none";
    });
});
// Toggle Password Visibility
function togglePassword(inputId, icon) {
    let input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('bx-low-vision', 'bx-show');
    } else {
        input.type = "password";
        icon.classList.replace('bx-show', 'bx-low-vision');
    }
}


document.addEventListener("DOMContentLoaded", function () {
    let updateButton = document.getElementById("bkeeper-updtbtn");
    let form = document.getElementById("BprofForm"); // Ensure we target the correct form

    if (updateButton) {
        updateButton.addEventListener("click", function (event) {
            let requiredFields = [
                "bkeeper-name", "bkeeper-email", "bkeeper-password", "bkeeper-confirm-password"
            ];
            let isValid = true;
            let password = document.getElementById("bkeeper-password").value.trim();
            let confirmPassword = document.getElementById("bkeeper-confirm-password").value.trim();

            requiredFields.forEach(fieldId => {
                let field = document.getElementById(fieldId);
                if (field && field.value.trim() === "" && !field.disabled) {
                    isValid = false;
                }
            });

            if (!isValid) {
                event.preventDefault(); // Prevent form submission
                showRemind("Please ensure all required fields are filled before submitting.");
                return false; // Stops further execution
            }

            if (password !== confirmPassword) {
                event.preventDefault();
                showRemind("Passwords do not match!");
                return false;
            }

            // If everything is valid, submit the form manually
            form.submit();
        });
    }

    // Function to show validation messages
      function showRemind(message) {
        $("div.remind span#message").html(message);
        $("div.remind").fadeIn(100).fadeOut(1000);
    }

    if( window.history.replaceState){
        window.history.replaceState(null, null, window.location.href);
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (sessionStorage.getItem("showRemind") === "true") {
        sessionStorage.removeItem("showRemind"); // Remove flag to prevent repeated messages
        $("div.remind span#message").html("Credentials Successfully Updated!");
        $("div.remind").fadeIn(1000).delay(2000).fadeOut(1000);
    }
});