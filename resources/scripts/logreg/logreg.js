function limitDigits(input) {
    if (input.value.length > 6) {
        input.value = input.value.slice(0, 6);
    }
}

//CLIENTS LOGIN
$(document).ready(function () {

    var loading = $("div.loading");

    function msg(message, type, delay){
        if(type === "1"){
            image = "/assets/info.png";
            bgc = "#BBDEFB";
        }else if(type === "2"){
            image = "/assets/warning.png";
            bgc = "#FCF4D9";
        }else if(type === "3"){
            image = "/assets/error.png";
            bgc = "#FFD5D5";
        }else{
            image = "/assets/success.png";
            bgc = "#E0FFE8";
        }
    
        $("div.remind span#message").html(message);
        $("div.remind span#icon").css({"background-image": "url("+ image + ")"});
        $("div.remind-tab").css({"background-color": bgc});
        $("div.remind").stop(true, true).fadeIn(100).delay(delay).fadeOut(100);
    }

    $("#ClientLogAuth").click(function (e) {
        e.preventDefault();

        let user_email = $("input[name='user_login_email']").val();
        let user_password = $("input[name='user_login_password']").val();

        if (user_email === "" || user_password === "") {
            msg(
                "Invalid login credentials. Please try again.",
                "3",
                3000
            )
            return;
        }else{

            function maskEmail(email) {
                let parts = email.split("@");
                let username = parts[0]; 
                let domain = parts[1]; 
                
                if (username.length <= 2) {
                    return username + "@" + domain;
                }
        
                let firstChar = username[0]; 
                let lastChar = username[username.length - 1]; 
                let maskedPart = "*".repeat(username.length - 2); 
        
                return firstChar + maskedPart + lastChar + "@" + domain;
            }
    
            $.ajax({
                type: "POST",
                url: "c_login.php",
                data: { user_login_email: user_email, user_login_password: user_password },
                dataType: "json",
                beforeSend: function(){
                    loading.fadeIn(100).css("display", "grid");
                },
                success: function (response) {
                    if (response.status === "otp_sent") {
                        $(".client-modal-cont").fadeIn(200).css("display", "grid");
                        $("#user_role").val(response.user_role);
                        let maskedEmail = maskEmail(response.email);
                        $("#log_email").text(maskedEmail);

                        msg(
                            "We've sent a One-Time PIN to your email. Please check your inbox or spam folder.",
                            "1",
                            3000
                        );

                    } else if (response.status === "error") { 
                        msg(
                            response.message,
                            "3",
                            3000
                        )
                    }else if(response.status === "supadmin"){
                        window.location.href = response.url;
                    }
                },
                error: function(xhr, error){
                    msg(
                        "An error has occured. Please contact support team immediately.",
                        "1",
                        3000
                    );
                },
                complete: function(){
                    loading.fadeOut(100).css("display", "");
                }
            });
        }
    });

    // **OTP Countdown Timer**
    function startCountdown() {
        var countdown = 30; // 30 seconds countdown
        var $link = $("#client_resend_code");

        $link.text("Resend code in " + countdown + "s").css("pointer-events", "none");

        var interval = setInterval(function () {
            countdown--;
            $link.text("Resend code in " + countdown + "s");

            if (countdown <= 0) {
                clearInterval(interval);
                $link.text("Send a new code").css("pointer-events", "auto");
            }
        }, 1000);
    }
    // **Resend OTP Click Event**
    $("#client_resend_code").on("click", function (event) {
        event.preventDefault();

        $.ajax({
            type: "POST",
            url: "c_login.php",
            data: { action: "client_resend_otp" },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    alert("Success: " + response.message);
                    startCountdown(); // Restart countdown after OTP is resent
                } else {
                    alert("Error: " + response.message);
                }
            }
        });
    });

    // **OTP Verification**
    $("#ClientLoginVerifyBtn").click(function () {  
        let otpCode = $("#clientlogvercode").val();
        let user_role = $("#user_role").val(); // Get user role

        if (otpCode === "") {
            $("div.remind span#message").html("Please enter the otp code");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }

        $.ajax({
            type: "POST",
            url: "c_login.php",
            data: { otp_code: otpCode, user_role: user_role },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {

                    msg(
                        response.message,
                        "4",
                        2000
                    )

                    $("#ClientLoginVerifyBtn").prop("disabled", true);

                    setTimeout( function(){
                        window.location.href = "/index.php?loggedin=true"; 
                    }, 2000)

                } else if (response.status === "error") { 
                    msg(
                        response.message,
                        "2",
                        1500
                    );
                }
            }
        });
    });
});


function msg(message, type, delay){
    if(type === "1"){
        image = "/assets/info.png";
        bgc = "#BBDEFB";
    }else if(type === "2"){
        image = "/assets/warning.png";
        bgc = "#FCF4D9";
    }else if(type === "3"){
        image = "/assets/error.png";
        bgc = "#FFD5D5";
    }else{
        image = "/assets/success.png";
        bgc = "#E0FFE8";
    }

    $("div.remind span#message").html(message);
    $("div.remind span#icon").css({"background-image": "url("+ image + ")"});
    $("div.remind-tab").css({"background-color": bgc});
    $("div.remind").stop(true, true).fadeIn(100).delay(delay).fadeOut(100);
}

//REGFORM
document.addEventListener("DOMContentLoaded", function () {

    const sendOtpBtn = document.getElementById("sendOtpBtn");
    const emailInput = document.getElementById("email");
    const hiddenEmailInput = document.getElementById("hidden_email");
    const isVerifiedInput = document.getElementById("is_verified");
    const signupForm = document.getElementById("signupform");
    const signupBtn = document.getElementById("signUpBtn");

    let storedEmail = ""; // Store email before confirmation

    // Handle OTP Button Click
    sendOtpBtn.addEventListener("click", function () {
        let btnText = sendOtpBtn.textContent.trim();

        if (btnText === "Send Code") {
            handleSendOtp();
        } else if (btnText === "Confirm") {
            handleConfirmOtp();
        } else if (btnText === "Change") {
            resetOtpVerification();
        }
    });

    // Handle Send OTP
    function handleSendOtp() {
        if (emailInput.value.trim() === "") {
            msg(
                "Please enter your email before sending the code.",
                "2",
                1000
            );
            return;
        }
    
        storedEmail = emailInput.value.trim();

        msg(
            "Verification Code sent successfully! Check your email.",
            "4",
            1500
        );

        waitUI();

        $.ajax({
            url: "/partials/logreg/signup.php",
            type: "POST",
            dataType: "json",
            data: {email: storedEmail},
            success: function (data) {

                if (data.status !== "success") {
                    msg(
                        data.message,
                        "3",
                        1500
                    );

                    doneUI();
                }else{
                    updateUiForOtpEntry();
                    doneUI();
                }
            },
            error: function (xhr, status, error) {
                console.error("Error:", xhr);
            }
        });
    }

    function waitUI() {
        sendOtpBtn.disabled = true;
        emailInput.disabled = true;
    }

    function doneUI() {
        sendOtpBtn.disabled = false;
        emailInput.disabled = false;
    }

    // Update UI for OTP Entry
    function updateUiForOtpEntry() {
        sendOtpBtn.textContent = "Confirm";
        sendOtpBtn.classList.replace("change-btn", "confirm-btn");
        emailInput.placeholder = "Enter confirmation code";
        emailInput.value = "";
        emailInput.type = "text";
    }

    // Handle OTP Confirmation
    function handleConfirmOtp() {
        let otp_code = emailInput.value.trim();

        $.ajax({
            url: "/partials/logreg/signup.php",
            type: "POST",
            dataType: "json",
            data: {otp_code: otp_code},
            success: function (data) {
                if (data.status === "success") {
                    updateUiForVerifiedEmail();
                } else {
                    msg(
                        data.message,
                        "2",
                        1500
                    );
                }
            },
            error: function (xhr, status, error) {
                console.error("Error:", xhr);
            }
        });
    }

    // Update UI for Verified Email
    function updateUiForVerifiedEmail() {
        sendOtpBtn.textContent = "Change";
        sendOtpBtn.classList.replace("confirm-btn", "change-btn");
        emailInput.placeholder = "Email";
        emailInput.value = storedEmail;
        emailInput.type = "email";
        emailInput.disabled = true;
        hiddenEmailInput.value = storedEmail;
        isVerifiedInput.value = "1";
        signupBtn.disabled = false;
    }

    // Reset OTP Verification
    function resetOtpVerification() {
        sendOtpBtn.textContent = "Send Code";
        sendOtpBtn.classList.remove("change-btn");
        emailInput.placeholder = "Enter your email";
        emailInput.value = "";
        emailInput.type = "text";
        emailInput.disabled = false;
        storedEmail = "";
        hiddenEmailInput.value = "";
        isVerifiedInput.value = "0";
        signupBtn.disabled = true;
    }

    // Sign up Form Submission Handling With Password Validation
    $(document).ready(function () {
        function validatePassword(password) {
            let regex = /^[A-Z][A-Za-z\d@$!%*?&]{7,}$/; // Ensures first letter is uppercase and total length is 8
            let hasNumber = /\d/.test(password); // Check if it contains at least one number
            let hasSpecialChar = /[@$!%*?&]/.test(password); // Check if it contains at least one special character
    
            return regex.test(password) && hasNumber && hasSpecialChar; // All conditions must be met
        }
    
        function remindPasswordRequirements(message, hide = false) {
            let remindBox = $("div.remind");
    
            if (hide) {
                remindBox.fadeOut(500); // Hide if hide flag is true
                return;
            }
    
            // Update message content
            remindBox.find("span#message").html(message);
    
            // Show only if not already visible
            if (!remindBox.is(":visible")) {
                remindBox.stop(true, true).fadeIn(500);
            }
        }
    
        // Show password format reminder on focus
        $("input[name='password']").on("focus", function () {
            msg(
                "Password must:<br> - Start with a capital letter <br> - Minimum of 8 characters <br> - Contain at least one number <br> - Contain at least one special character (@$!%*?&)",
                "1",
                999999999
            );
        });
    
        // Validate password while typing
        $("input[name='password']").on("input", function () {
            let password = $(this).val();
            if (validatePassword(password)) {
                msg(
                    "Password format is correct!",
                    "4",
                    1500
                );
            } else {
                msg(
                    "Password must: <br> - Start with a capital letter <br> - Minimum of 8 characters <br> - Contain at least one number <br> - Contain at least one special character (@$!%*?&)",
                    "2",
                    999999999
                );
            }
        });
    
        // Hide the message when clicking outside the password field
        $("input[name='password']").on("blur", function () {
            $("div.remind").stop(true, true).fadeOut(500);
        });

        $("input[name='confirmpassword']").on("blur", function () {
            $("div.remind").stop(true, true).fadeOut(500);
        });
    
        // Confirm Password Validation
        $("input[name='confirmpassword']").on("input", function () {
            let password = $("input[name='password']").val();
            let confirmPassword = $(this).val();
    
            if (password === confirmPassword) {
                msg(
                    "Passwords match!",
                    "4",
                    999999
                );
            } else {
                msg(
                    "Passwords do not match!",
                    "2",
                    999999
                );
            }
        });
    
        $("#signupform").on("submit", function (event) {
            event.preventDefault();
    
            let password = $("input[name='password']").val();
            let confirmPassword = $("input[name='confirmpassword']").val();
            let isVerified = $("#is_verified").val();
             
            // Email verification check
            if (isVerified !== "1") {
                alert("Please verify your email before signing up.");
                return;
            }
    
            // Validate password format
            if (!validatePassword(password)) {
                msg(
                    "Invalid password format!",
                    "3",
                    2000
                );
                return;
            }
    
            // Validate password match
            if (password !== confirmPassword) {
                msg(
                    "Passwords do not match!",
                    "3",
                    1500
                );
                return;
            }
    
            let formData = new FormData(this);

            $.ajax({
                url: "signup.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (data) {
                    if (data.status === "success") {
                        // Update modal fields dynamically
                        $(".modal-cont-profile").fadeIn(200).css("display", "grid");
                        $("#client-eml-display").val(data.client_email);
                        $("input[name='client-eml']").val(data.client_email);
                        $(".client-id p b").text(data.clientID);
                        $("input[name='client-id']").val(data.clientID);
                        $("#name").text(data.client_fname + " " + data.client_mname + " " + data.client_lname);
                        $(".modal-cont-business .clientprof-id p b").text(data.clientID);
                        $(".modal-cont-business input[name='client-id']").val(data.clientID);
                    } else  if (data.status === "error") {
                        msg(
                            data.message || "Registration failed!",
                            "3",
                            1500
                        );
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        });
    });

// PROFILE FORM VALIDATION AND SUBMISSION FUNCTION


$(document).ready(function () {
    // TIN input validation and auto-format
    $("#tin").on("input", function () {
        let tinValue = $(this).val().replace(/\D/g, ""); // Remove non-numeric characters
    
        // Limit input to 12 digits
        tinValue = tinValue.substring(0, 12);
    
        // Format the TIN: XXXX-XXXX-XXXX
        if (tinValue.length > 4 && tinValue.length <= 8) {
            tinValue = tinValue.replace(/^(\d{4})(\d{0,4})/, "$1-$2");
        } else if (tinValue.length > 8) {
            tinValue = tinValue.replace(/^(\d{4})(\d{4})(\d{0,4})/, "$1-$2-$3");
        }
    
        $(this).val(tinValue); // Update input field
    });

    // Contact number validation (only numbers, max 11 digits)
    $("#contactno").on("input", function () {
        let contactValue = $(this).val().replace(/\D/g, ""); // Remove non-numeric characters
        if (contactValue.length > 11) {
            contactValue = contactValue.substring(0, 11); // Limit to 11 digits
        }
        $(this).val(contactValue);
    });

    // Date Start & End Validation
    $("#date-start").on("change", function () {
        let startDate = new Date($(this).val());
        if (!isNaN(startDate)) {
            let endDate = new Date(startDate);
            endDate.setFullYear(endDate.getFullYear() + 3); // Add exactly 3 years

            let formattedEndDate = endDate.toISOString().split("T")[0]; // Format as YYYY-MM-DD
            $("#date-end").val(formattedEndDate).prop("readonly", true); // Prevent manual change

            $("#validity").html("<b>3 Years</b>");
            $("input[name='validity']").val("3 Years");
        }
    });

    // Ensure exactly 3 years difference when manually changing date-end
    $("#date-end").on("change", function () {
        let startDate = new Date($("#date-start").val());
        let endDate = new Date($(this).val());

        if (!isNaN(startDate) && !isNaN(endDate)) {
            let yearDiff = endDate.getFullYear() - startDate.getFullYear();
            let monthDiff = endDate.getMonth() - startDate.getMonth();
            let dayDiff = endDate.getDate() - startDate.getDate();

            // Allow only exactly 3 years (no more, no less)
            if (yearDiff !== 3 || monthDiff !== 0 || dayDiff !== 0) {
                $("div.remind span#message").html("Date difference must be exactly 3 years.");
                $("div.remind").fadeIn(1000).fadeOut(3000);
                $(this).val(""); // Reset invalid date
                $("#validity").html("<b>Invalid</b>");
                $("input[name='validity']").val("Invalid");
            } else {
                $("#validity").html("<b>3 Years</b>");
                $("input[name='validity']").val("3 Years");
            }
        }
    });

    // Prevent manual editing of date-end
    $("#date-end").on("keydown", function (e) {
        e.preventDefault();
    });

    // Start

    document.getElementById("date-start").addEventListener("change", calculateValidity);
    document.getElementById("date-end").addEventListener("change", calculateValidity);

    function calculateValidity() {
        let startDate = new Date(document.getElementById("date-start").value);
        let endDate = new Date(document.getElementById("date-end").value);

        if (!isNaN(startDate) && !isNaN(endDate) && endDate >= startDate) {
            let yearDiff = endDate.getFullYear() - startDate.getFullYear();

            // Adjust for months/days to get an exact year difference
            let monthDiff = endDate.getMonth() - startDate.getMonth();
            let dayDiff = endDate.getDate() - startDate.getDate();
            
            if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
                yearDiff--; // Subtract 1 year if the full year hasn't passed yet
            }

            document.getElementById("validity-display").innerHTML = `<b>${yearDiff} Years</b>`;
            document.getElementById("validity").value = yearDiff;
        } else {
            document.getElementById("validity-display").innerHTML = `<b>0 Years</b>`;
            document.getElementById("validity").value = 0;
        }

        // Update hidden date-end field
        document.getElementById("date-end-hidden").value = document.getElementById("date-end").value;
    }
    //End

    $(document).on("click", "#nexbtn", function (e) {
        e.preventDefault(); // Prevent default action

        console.log("Checking file inputs..."); // Debugging log

        // ✅ Validate TIN
        let tinInput = $("#tin").val();
        let tinPattern = /^\d{4}-\d{4}-\d{4}$/; 

        if (!tinPattern.test(tinInput)) {
            $("div.remind span#message").html("Invalid TIN format! Use 1234-5678-9101");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }

        // ✅ Validate Contact Number
        let contactInput = $("#contactno").val();
        let contactPattern = /^\d{11}$/; // Must be exactly 11 digits

        if (!contactPattern.test(contactInput)) {
            $("div.remind span#message").html("Invalid contact number! It should be 11 digits.");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }

        // ✅ Check if profile image is uploaded
        // let profileFile = $("#profile-upload")[0];
        // if (!profileFile || profileFile.files.length === 0) {
        //     $("div.remind span#message").html("Please upload a profile picture.");
        //     $("div.remind").fadeIn(1000).fadeOut(3000);
        //     return;
        // }

        // ✅ Check if document is uploaded
        // let documentFile = $("#file-upload")[0];
        // if (!documentFile || documentFile.files.length === 0) {
        //     console.log("File input found but no file selected."); // Debugging
        //     $("div.remind span#message").html("Please upload a document.");
        //     $("div.remind").fadeIn(1000).fadeOut(3000);
        //     return;
        // }

        console.log("File inputs validated successfully.");

        // ✅ Check Date Difference Again Before Submission
        let startDate = new Date($("#date-start").val());
        let endDate = new Date($("#date-end").val());

        if (!isNaN(startDate) && !isNaN(endDate)) {
            let yearDiff = endDate.getFullYear() - startDate.getFullYear();
            let monthDiff = endDate.getMonth() - startDate.getMonth();
            let dayDiff = endDate.getDate() - startDate.getDate();

            if (yearDiff !== 3 || monthDiff !== 0 || dayDiff !== 0) {
                $("div.remind span#message").html("Date difference must be exactly 3 years.");
                $("div.remind").fadeIn(1000).fadeOut(3000);
                return;
            }
        } else {
            $("div.remind span#message").html("Please enter valid start and end dates.");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }

        // ✅ Check input fields
        let isValid = true;
        $("#profileForm input[type='text'], #profileForm input[type='date']").each(function () {
            if ($(this).val().trim() === "") {
                $("div.remind span#message").html(`Please fill in the ${$(this).attr("name")} field.`);
                $("div.remind").fadeIn(1000).fadeOut(3000);
                isValid = false;
                return false; // ⛔ Breaks .each() loop
            }
        });

        if (!isValid) return; // ⛔ Stops execution completely if any field is empty

        // ✅ Show business modal first
        $(".modal-cont-profile").fadeOut(200, function () {
            $(".modal-cont-business").fadeIn(200).css("display", "grid");
        });

        console.log("Form is valid. Submitting...");

        // ✅ Submit form in the background
        $("#profileForm").submit();
        
    });
});



    // ✅ Modify Form Submission AJAX Request
    $("#profileForm").on("submit", function (event) {
        event.preventDefault();
        let formData = new FormData(this);
    
        console.log("Submitting FormData:", formData); // Debugging output
    
        $.ajax({
            url: "signup.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                console.log("Server Response:", data); // Debugging response
    
                if (data.status === "success") {
                    $(".modal-cont-profile").fadeOut(200, function () {
                        $(".modal-cont-business").fadeIn(200).css("display", "grid");
                    });
                } else {
                    alert(data.message || "Registration failed!");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
                console.log("XHR Response: ", xhr.responseText);
            }
        });
    });

    $(document).on("click", "#donebtn", function (e) {
        e.preventDefault(); 
        
        // ✅ Validate TIN
        let tinInput = $("#tinInput").val();
        let tinPattern = /^\d{4}-\d{4}-\d{4}$/; 

        if (!tinPattern.test(tinInput)) {
            $("div.remind span#message").html("Invalid TIN format! Use 1234-5678-9101");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }

        $("#businessform").submit();
        
    });

    
    $("#businessform").on("submit", function (event) {
        event.preventDefault();  // Prevent the default form submission
    
        let formData = new FormData(this);
    
        $.ajax({
            url: "signup.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (data) {
                if (data.status === "success") {
                    $("div.remind span#message").html("Registration successful! Redirecting to login page...");
                    $("div.remind").fadeIn(500).fadeOut(500, function () {
                        window.location.href = 'logreg.php';  // Redirect after fadeOut
                    });
                } else {
                    $("div.remind span#message").html(data.message || "Registration failed!");
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
                console.log("XHR Response: ", xhr.responseText);
                $("div.remind span#message").html("Something went wrong. Please try again.");
                $("div.remind").fadeIn(1000).fadeOut(3000);
            }
        });
    });
});


document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("profile-upload").addEventListener("change", function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById("profile-pic").src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
});