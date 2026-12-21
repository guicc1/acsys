
$( function(){

    function alertMsg(title, msg, left, right, type, action){
    
        $("div.confirm").stop(true, true).fadeIn(100);
    
        $("body").css("overflow", "hidden");
    
        if(type === 1){
            image = "/admin/assets/info-line.png";
            bgc = "#64B5F6";
        }else if(type === 2){
            image = "/admin/assets/warn-line.png";
            bgc = "#F5CC47";
        }else if(type === 3){
            image = "/admin/assets/ask-line.png";
            bgc = "#1f1f1f";
        }else{
            image = "/admin/assets/success.png";
            bgc = "#6da06c";
            $("div.main-title span#icon").css({"background-size": "90%"});
            $("div.action span#left").css({"visibility": "hidden"});
        }
    
        $("div.main-title span#title").html(title);
        $("div.body span#message").html(msg);
        $("div.action span#left").html(left);
        $("div.action span#right").html(right);
    
        var btn = $("div.action span.btn");
    
        btn.click( function(){
            if($(this).attr("id") === "left"){
                action(false);
            }else{
                action(true);
            }
    
            $("div.confirm").stop(true, true).fadeOut(100);
            $("body").css("overflow", "auto");
        });
    
        $(document).on("keydown", function(e) {
            if (e.key === "Escape" || e.keyCode === 27) {
                $("div.confirm").stop(true, true).fadeOut(100);
                $("body").css("overflow", "auto");
            }
        });
    
        $("div.main-title span#icon").css({"background-image": "url("+ image + ")"});
        $("div.action span#right").css({"background-color": bgc});
    }
    
    function msg(message, type, delay){
        if(type === "1"){
            image = "/admin/assets/info.png";
            bgc = "#BBDEFB";
        }else if(type === "2"){
            image = "/admin/assets/warning.png";
            bgc = "#FCF4D9";
        }else if(type === "3"){
            image = "/admin/assets/error.png";
            bgc = "#FFD5D5";
        }else if(type === 0){
            image = "/admin/assets/alert.png";
            bgc = "#E39497";
            $("div.remind span#icon").css({"background-size": "80%"});
        }else{
            image = "/admin/assets/success.png";
            bgc = "#E0FFE8";
        }
    
        $("div.remind span#message").html(message);
        $("div.remind span#icon").css({"background-image": "url("+ image + ")"});
        $("div.remind-tab").css({"background-color": bgc});
        $("div.remind").stop(true, true).fadeIn(100).delay(delay).fadeOut(100);
    }
    
    var navLink = $("ul:first-child a#accounts");
    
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
    
    $("div.input-box span#passfield img").on("click", function(){
    
        var passfield = $("div.input-box span#passfield input[name=user-pass]");
    
        if($("div.input-box span#passfield img").attr("id") === "see"){
            $(this).removeAttr("id");
            passfield.attr("type", "text");
            $(this).attr("src", "/admin/assets/unsee.png");
        }else{
            $(this).attr("id", "see");
            passfield.attr("type", "password");
            $(this).attr("src", "/admin/assets/see.png");
        }
    });
    
    
    
    
    $("#addaccbtn").click(function (e) {
    e.preventDefault();
    
    const mainform = $("#AccountsForm");
    const roleText = $("select[name=role] option:selected", mainform).text();
    const roleVal = $("select[name=role] option:selected", mainform).val();
    const lastname = $("input[name=user-lastname]", mainform).val().trim();
    const middlename = $("input[name=user-middlename]", mainform).val().trim();
    const firstname = $("input[name=user-firstname]", mainform).val().trim();
    const suffix = $("select[name=suffix]", mainform).val().trim();
    const email = $("input[name=user_emails]", mainform).val().trim();
    const password = $("input[name=user-pass]", mainform).val().trim();
    
    const accountData = {
        role: roleVal,
        lastname: lastname,
        middlename: middlename,
        firstname: firstname,
        suffix: suffix,
        email: email,
        password: password
    };
    
    if (!accountData.role || !accountData.lastname || !accountData.firstname || !accountData.email || !accountData.password) {
        msg("Please complete all required fields before saving the account.", "2", 1500);
        return;
    }
    
    alertMsg(
        "Add Account?",
        `<ul>
            <li>Name: <b>${lastname}, ${firstname} ${middlename} ${suffix}</b></li>
            <li>Email: <b>${email}</b></li>
            <li>Role: <b>${roleText}</b></li>
        </ul>
        <br/>
        <center>
            <strong>Click confirm to proceed with adding this account.</strong>
        </center>`,
        "Cancel",
        "Confirm",
        1,
        function (confirmed) {
            if (confirmed) {
                $.ajax({
                    url: "accounts.php",
                    type: "POST",
                    dataType: "json",
                    data: { addacc: JSON.stringify(accountData) },
                    success: function (response) {
                        if (response.status === "false") {
                            msg(response.m, response.t, response.d);
                        } else {
                            msg(response.m, response.t, response.d);
                            $("#AccountsForm")[0].reset();
                            $(".addaccbtn").hide();
    
                
                            setTimeout(function () {
                                location.reload(); 
                            }, 1500); 
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                        console.log("Response:", xhr.responseText);
                        msg("Something went wrong. Please try again later.", "3", 1500);
                    }
                });
            }
        }
    );
    });
    
    $("#editaccbtn").click(function (e) {
    e.preventDefault();
    
    const editform = $("#AccountsForm");
    const editaccountData = {
        "client-id": $("input[name=client-id]", editform).val().trim(),
        "firstname": $("input[name=user-firstname]", editform).val().trim(),
        "middlename": $("input[name=user-middlename]", editform).val().trim(),
        "lastname": $("input[name=user-lastname]", editform).val().trim(),
        "suffix": $("select[name=suffix]", editform).val().trim(),
        "email": $("input[name=hidden-user-emails]", editform).val().trim(),
        "password": $("input[name=user-pass]", editform).val().trim(), // may be empty, that's okay
        "role": $("select[name=role]", editform).val().trim()
    };
    
    // Validate only essential fields (excluding password)
    if (!editaccountData.role || !editaccountData.lastname || !editaccountData.firstname || !editaccountData.email) {
        msg("Please complete all required fields before saving the account.", "2", 1500);
        return;
    }
    
    // Show confirmation regardless of whether password is empty
    alertMsg(
        "Edit Account?",
        `<ul>
            <li>Name: <b>${editaccountData.lastname}, ${editaccountData.firstname} ${editaccountData.middlename} ${editaccountData.suffix}</b></li>
            <li>Email: <b>${editaccountData.email}</b></li>
            <li>Role: <b>${$("select[name=role] option:selected", editform).text()}</b></li>
            <li>Password: <b>${editaccountData.password ? "Provided" : "Unchanged"}</b></li>
        </ul>
        <br/>
        <center>
            <strong>Click confirm to proceed with saving changes to this account.</strong>
        </center>`,
        "Cancel",
        "Confirm",
        1,
        function (confirmed) {
            if (confirmed) {
                $.ajax({
                    url: "accounts.php",
                    type: "POST",
                    dataType: "json",
                    data: { editacc: JSON.stringify(editaccountData) },
                    success: function (response) {
                        msg(response.m, response.t, response.d);
                        if (response.status === "true" && response.m === "Account successfully updated.") {
                            setTimeout(function () {
                                location.reload();
                            }, 1500);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                        console.log("Response:", xhr.responseText);
                        msg("Something went wrong during update.", "3", 1500);
                    }
                });
            }
        }
    );
    });
    
    
    $("#disableacc").click(function (e) {
    e.preventDefault();
    
    const disableForm = $("#AccountsForm");
    const clientID = $("input[name=client-id]", disableForm).val().trim(); // ✅ Fix here
    const lastname = $("input[name=user-lastname]", disableForm).val().trim();
    const middlename = $("input[name=user-middlename]", disableForm).val().trim();
    const firstname = $("input[name=user-firstname]", disableForm).val().trim();
    const disableaccountData = {
        "client-id": clientID, 
    };
    
    if (!clientID) {
        msg("Client ID is required before disabling the account.", "2", 1500);
        return;
    }
    
    // Confirmation dialog
    alertMsg(
        "Disable Account?",
        `<p>Are you sure you want to disable this account?</p>
        <p><strong>Name:</strong> ${firstname} ${middlename} ${lastname}</p> <!-- Full Name here --> 
        <br/>
        <center><strong>This action can be reversed later.</strong></center>`,
        "Cancel",
        "Confirm",
        2,
        function (confirmed) {
            if (confirmed) {
                $.ajax({
                    url: "accounts.php",
                    type: "POST",
                    dataType: "json",
                    data: { disableacc: JSON.stringify(disableaccountData) },
                    success: function (response) {
                        if (response.status === "true") {
                            msg(response.m, response.t, response.d);
                            setTimeout(function () {
                                location.reload(); 
                            }, 1500); 
                        } else { 
                            msg(response.m, response.t, response.d);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                        console.log("Response:", xhr.responseText);
                        msg("Something went wrong. Please try again later.", "3", 1500);
                    }
                });
            }
        }
    );
    });
    
    
    let selectedEmail = null;
    
    $(document).on("click", ".clickable-rows", function () {
    selectedEmail = $(this).data("email");
    
    // Optional: highlight the selected row
    $(".clickable-rows").removeClass("selected-row");
    $(this).addClass("selected-row");
    });
    
    // ENABLE account
    $(".accbtn-enable").click(function (e) {
    e.preventDefault();
    
    if (!selectedEmail) {
        msg("Email is required to enable the account.", "2", 1500);
        return;
    }
    
    alertMsg(
        "Enable Account?",
        `<p>Are you sure you want to enable this account?</p>
        <p><strong>Email:</strong> ${selectedEmail}</p>`,
        "Cancel",
        "Enable",
        1,
        function (confirmed) {
            if (confirmed) {
                $.ajax({
                    url: "accounts.php",
                    type: "POST",
                    dataType: "json",
                    data: { enableacc: JSON.stringify({ email: selectedEmail }) },
                    success: function (response) {
                        msg(response.m, response.t, response.d);
                        if (response.status === "true") {
                            setTimeout(() => location.reload(), 1500);
                        }
                    },
                    error: function () {
                        msg("Something went wrong. Please try again.", "3", 1500);
                    }
                });
            }
        }
    );
    });
    
    // DELETE
    $(".accbtn-delete").click(function (e) {
    e.preventDefault();
    
    if (!selectedEmail) {
        msg("Email is required to delete the account.", "2", 1500);
        return;
    }
    
    alertMsg(
        "Delete Account?",
        `<p>Are you sure you want to delete this account?</p>
        <p><strong>Email:</strong> ${selectedEmail}</p>
        <br/><center><strong>This action cannot be undone.</strong></center>`,
        "Cancel",
        "Delete",
        2,
        function (confirmed) {
            if (confirmed) {
                $.ajax({
                    url: "accounts.php",
                    type: "POST",
                    dataType: "json",
                    data: { deleteacc: JSON.stringify({ email: selectedEmail }) },
                    success: function (response) {
                        msg(response.m, response.t, response.d);
                        if (response.status === "true") {
                            setTimeout(() => location.reload(), 1500);
                        }
                    },
                    error: function () {
                        msg("Something went wrong. Please try again.", "3", 1500);
                    }
                });
            }
        }
    );
    });
    });
    
    
    /* Modal for Disabled People  */
    document.addEventListener("DOMContentLoaded", function() {
    const modalTrigger = document.querySelector(".disabled-account-link");
    const modal = document.getElementById("disabledAccountModal");
    const closeButton = document.querySelector(".disable-modal-header button");
    
    // Function to open modal
    function openModal() {
        modal.style.display = "flex";
    }
    
    // Function to close modal
    function closeModal() {
        modal.style.display = "none";
    }
    
    // Add event listener to the trigger link
    modalTrigger.addEventListener("click", function(event) {
        event.preventDefault();
        openModal();
    });
    
    // Close modal when clicking the close button only
    closeButton.addEventListener("click", function() {
        closeModal();
    });
    });
    
    
    $(document).ready(function () {
    $("#search-input").on("keyup", function () {
        var value = $(this).val().toLowerCase();
        var hasData = false;
    
        $("#datafilteration tr").each(function () {
            if ($(this).text().toLowerCase().indexOf(value) > -1) {
                $(this).show();
                hasData = true;
            } else {
                $(this).hide();
            }
        });
    
        // Check if any rows are visible
        if (!hasData) {
            if ($("#no-data").length === 0) {
                $("#datafilteration").append("<tr id='no-data'><td colspan='100%' style='text-align: center;'>No data found</td></tr>");
            }
        } else {
            $("#no-data").remove();
        }
    });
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
    
    
    // ACCOUNTS VERIFICATION FUNCTION
    
    
    document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('.generateaccbtn').addEventListener('click', function () {
        let lastNameInput = document.querySelector('input[name="user-lastname"]');
        let passwordField = document.querySelector('#user-pass');
    
        if (lastNameInput && lastNameInput.value.trim() !== '') {
            let lastName = lastNameInput.value.trim();
            let specialChars = ['!', '@', '#', '$', '%', '&', '*'];
            let randomSpecialChar = specialChars[Math.floor(Math.random() * specialChars.length)];
            let randomNumber = Math.floor(100 + Math.random() * 900); // Generates a 3-digit number
            
            let generatedPassword = lastName + randomSpecialChar + randomNumber;
            passwordField.value = generatedPassword;
        } else {
            showRemind("Please input your name first.");
        }
    
        function showRemind(message) {
            $("div.remind span#message").html(message);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });
    });
    
    
    
        //EMAIL INPUT 
            document.addEventListener("DOMContentLoaded", function () {
                let nameFields = document.querySelectorAll("#name");
                let emailField = document.getElementById("user_emails");
                let hiddenEmailField = document.getElementById("hidden_user_emails");
                let passwordField = document.getElementById("user-pass");
                let editAccBtn = document.getElementById("editaccbtn");
                let verifyBtn = document.getElementById("accverifybtn");
                let saveBtn = document.getElementById("addaccbtn");
                let clientidField = document.getElementById("client-id");
                
                let isVerifying = false;
                let isVerified = false;
                let storedEmail = "";
    
                // Function to enable email editing
                function enableEmailEditing() {
                    emailField.removeAttribute("disabled");
                    emailField.focus();
                    if (emailField.value.trim() !== "") {
                        verifyBtn.style.display = "inline-block";
                    }
                }
    
                // Show verify button when email field is enabled and has content
                emailField.addEventListener("input", function() {
                    if (emailField.value.trim() !== "" && !emailField.hasAttribute("disabled")) {
                        verifyBtn.style.display = "inline-block";
                    } else {
                        verifyBtn.style.display = "none";
                    }
                });
            
                verifyBtn.addEventListener("click", function () {
                    let email = emailField.value.trim();
            
                    if (!isVerifying && verifyBtn.textContent === "Verify") {
                        storedEmail = email;
                        hiddenEmailField.value = storedEmail;
                        sendOTP(email);
                    } else if (isVerifying && verifyBtn.textContent === "Confirm") {
                        verifyOTP();
                    } else if (verifyBtn.textContent === "Change") {
                        resetVerification();
                    }
                });
            
                function sendOTP(email) {
                    if (!validateEmail(email)) {
                        showRemind("Please enter a valid email address.");
                        return;
                    }
            
                    fetch("accounts.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `action=send_otp&user_emails=${encodeURIComponent(email)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === "success") {
                            isVerifying = true;
                            emailField.setAttribute("placeholder", "Enter OTP");
                            emailField.value = "";
                            emailField.setAttribute("type", "text");
                            verifyBtn.textContent = "Confirm";
                            verifyBtn.style.backgroundColor = "#6DA06C";
                            verifyBtn.style.color = "#fff";
                            showRemind("OTP sent successfully! Check your email.");
                        } else {
                            showRemind(data.message);
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        showRemind("An error occurred. Please try again.");
                    });
                }
            
                function verifyOTP() {
                    const otpCode = emailField.value.trim();
                    if (!otpCode) {
                        showRemind("Please enter the OTP.");
                        return;
                    }
            
                    fetch("accounts.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `action=verify_otp&otp_code=${encodeURIComponent(otpCode)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === "success") {
                            isVerifying = false;
                            isVerified = true;
                            emailField.setAttribute("type", "text");
                            emailField.value = storedEmail;
                            hiddenEmailField.value = storedEmail;
                            emailField.setAttribute("disabled", "true");
                            verifyBtn.textContent = "Change";
                            verifyBtn.style.backgroundColor = "#A7A7A7";
                            showRemind("Email " + storedEmail + " has been verified successfully!");
                        } else {
                            showRemind(data.message);
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        showRemind("An error occurred. Please try again.");
                    });
                }
            
                function resetVerification() {
                    isVerifying = false;
                    isVerified = false;
                    emailField.setAttribute("type", "text");
                    emailField.value = "";
                    emailField.setAttribute("placeholder", "Email Address");
                    emailField.removeAttribute("disabled");
                    verifyBtn.textContent = "Verify";
                    verifyBtn.style.backgroundColor = "";
                    emailField.focus();
                }
            
                function validateEmail(email) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return emailRegex.test(email);
                }
            
                // Handle New button click
                document.getElementById("newacc").addEventListener("click", function() {
                    isVerified = false;
                    enableEmailEditing();
                });
    
                // Handle Edit button click
                document.getElementById("editacc").addEventListener("click", function() {
                    if (emailField.value.trim() !== "") {
                        isVerified = true; // Consider existing email as verified
                    }
                    enableEmailEditing();
                });
    
                editAccBtn.addEventListener("click", function (event) {
                    let hasEmptyField = false;
                
                    nameFields.forEach(field => {
                        if (field.value.trim() === "") {
                            hasEmptyField = true;
                        }
                    });
                
                    if (!isVerified && emailField.value.trim() !== "") {
                        event.preventDefault();
                        showRemind("You must verify your email before editing the account.");
                        return;
                    }
                
                    if (!clientidField || clientidField.value.trim() === "") {
                        event.preventDefault();  
                        showRemind("Please select a user to update!!");
                        return;
                    }
                
                    if (!hiddenEmailField || hiddenEmailField.value.trim() === "") {
                        hasEmptyField = true;
                    }
                
                    if (!passwordField || passwordField.value.trim() === "") {
                        hasEmptyField = true;
                    }
                
                    if (hasEmptyField) {
                        event.preventDefault();
                        return;
                    }
                });
    
                saveBtn.addEventListener("click", function (event) {
                    if (!isVerified && emailField.value.trim() !== "") {
                        showRemind("You must verify your email before adding account.", "1", 1500);
                        event.preventDefault();
                        return;
                    }
                });
            
                function showRemind(message) {
                    $("div.remind span#message").html(message);
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                }
            });
    