$(document).ready(function () {
    var tabs = $("ul li a");
    var switcher = $("div.switch");

    tabs.click(function () {
        var index = $(this).parent().index();
        var position = index * 2.4;

        switcher.animate({ marginTop: position + "rem" }, 100);

        tabs.removeClass("active");
        $(this).addClass("active");

        if ($(this).attr("id") === "login") {  // Fixed ID reference from "logins" to "login"
            $(".login").show();
            $(".register").hide();
        } else {
            $(".register").show();
            $(".login").hide();
        }
    });

    // Eye Icon Toggle for Password Fields
    $(".eye-icon").click(function () {
        var passwordInput = $(this).siblings(".password");

        if (passwordInput.attr("type") === "password") {
            passwordInput.attr("type", "text"); // Show password
            $(this).removeClass("bx-show").addClass("bx-hide"); // Change icon
        } else {
            passwordInput.attr("type", "password"); // Hide password
            $(this).removeClass("bx-hide").addClass("bx-show"); // Change icon back
        }
    });
});

function limitDigits(input) {
    if (input.value.length > 6) {
        input.value = input.value.slice(0, 6);
    }
}
  
// For Login Modal Verification
$(document).ready(function(){ 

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
        }else{
            image = "/admin/assets/success.png";
            bgc = "#E0FFE8";
        }
    
        $("div.remind span#message").html(message);
        $("div.remind span#icon").css({"background-image": "url("+ image + ")"});
        $("div.remind-tab").css({"background-color": bgc});
        $("div.remind").stop(true, true).fadeIn(100).delay(delay).fadeOut(100);
    }

    $("#LogAuth").click(function(e){
        e.preventDefault(); 

        let email = $("input[name='login_email']").val();
        let password = $("input[name='login_password']").val();

        if (email === "" || password === "") {
            msg(
                `Email or Password is required.`,
                "2",
                2000
            )

            return;
        }else if(email !== "superadmin"){
            msg(
                "We've sent a One-Time PIN to your email. Please check your inbox or spam folder.",
                "1",
                1500
            );
        }

        $.ajax({
            type: "POST",
            url: "login.php",
            data: { login_email: email, login_password: password },
            dataType: "json",
            success: function(response) {
                if (response.status === "otp_sent") {

                    msg(
                        `OTP successfully sent to your email.`,
                        "2",
                        1500
                    )
                    $(".modal-cont").addClass("show"); 

                    let maskedEmail = maskEmail(response.email);
                    $("#log_email").text(maskedEmail);

                } else if (response.status === "error") { 

                    msg(
                        response.message,
                        "2",
                        1500
                    )

                }else if(response.status === "supadmin"){
                    location.href = response.url;
                }
            }
        });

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
   
});

    // **OTP Countdown Timer**
    function startCountdown() {
        var countdown = 30; // 30 seconds countdown
        var $link = $("#resendCode");

        $link.text("Resend code in " + countdown + "s").css("pointer-events", "none"); // Disable the link

        var interval = setInterval(function () {
            countdown--;
            $link.text("Resend code in " + countdown + "s");

            if (countdown <= 0) {
                clearInterval(interval);
                $link.text("Send a new code").css("pointer-events", "auto"); // Enable link
            }
        }, 1000);
    }

    // **Resend OTP Click Event**
    $("#resendCode").on("click", function (event) {
        event.preventDefault();
        $.ajax({
            type: "POST",
            url: "login.php",
            data: { action: "resend_otp" },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    $("div.remind span#message").html("New otp sent successfully");
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                    startCountdown();
                } else if (response.status === "error") {
                    $("div.remind span#message").html(response.message);
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                }
            }
        });
    });

    // **OTP Verification**
    $("#LoginVerifyBtn").click(function () {
        let otpCode = $("#logvercode").val();
    
        if (otpCode === "") {
            $("div.remind span#message").html("Please enter the OTP code.");
            $("div.remind").fadeIn(1000).fadeOut(3000);
            return;
        }
    
        $.ajax({
            type: "POST",
            url: "login.php",
            data: { otp_code: otpCode },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    $("div.remind span#message").html("OTP verified successfully. You may now login.");
                    $("div.remind").fadeIn(100).fadeOut(200, function () {
                        window.location.href = "/admin/dash.php"; 
                    });
                } else if (response.status === "error") { 
                   
                    $("div.remind span#message").html(response.message);
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                }
            }
        });
    });
});

