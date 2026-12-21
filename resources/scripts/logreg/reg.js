$( function(){

    function alertMsg(title, msg, left, right, type, action){

        $("div.confirm").stop(true, true).fadeIn(100);
    
        $("body").css("overflow", "hidden");
    
        if(type === 1){
            image = "assets/info-line.png";
            bgc = "#64B5F6";
        }else if(type === 2){
            image = "assets/warn-line.png";
            bgc = "#F5CC47";
        }else if(type === 3){
            image = "assets/ask-line.png";
            bgc = "#1f1f1f";
        }else{
            image = "assets/success.png";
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

    var loading = $("div.loading");

    var tabs = $("ul li a");
    var switcher = $("div.switch");

    var pagetitle = $("title");

    tabs.click(function () {
        var index = $(this).parent().index();
        var position = index * 6.4;

        switcher.animate({ marginTop: position + "dvh" }, 100);

        tabs.removeClass("active");
        $(this).addClass("active");

        if ($(this).attr("id") === "login") { 
            $(".login").show();
            $("div.form.reg").hide();

            pagetitle.html("Acsys. - Log In");
        } else {
            $("div.form.reg").css("display", "grid");
            $(".login").hide();

            pagetitle.html("Acsys. - Register");
        }
    });

    var reglink = $("a#reg-link");
    var loglink = $("a#log-link");

    reglink.click( function(){
        tabs.eq(0).trigger("click");
    });

    loglink.click( function(){
        tabs.eq(1).trigger("click");
    });

    var regform = $("div.form.reg form");

    var email = regform.find("input#email");
    var pass = regform.find("input#pass");
    var cpass = regform.find("input#cpass");

    var eye1 = regform.find("span#see-pass");
    var eye2 = regform.find("span#see-cpass");

    var send = regform.find("button#verif");

    var submitbtn = regform.find("input#reg");

    var regmodal = $("div.reg-modal");

    var moddone = regmodal.find("button#done");
    var modskip = regmodal.find("button#skip");

    submitbtn.prop("disabled", true);

    let emptynames = true;

    pass.prop("readonly", !email.val());
    cpass.prop("readonly", !email.val());

    eye1.css({
        "pointer-events" : "none",
    });

    eye2.css({
        "pointer-events" : "none",
    });

    pass.css({
        "cursor" : "default",
    });

    cpass.css({
        "cursor" : "default",
    });

    function preventInteraction(e) {
        e.preventDefault();
        e.stopPropagation();
        return false;
    }

    function wait(){
        $(document).on('click', preventInteraction);
        $(document).on('keydown', preventInteraction);
    }

    function done(){
        $(document).off('click', preventInteraction);
        $(document).off('keydown', preventInteraction);
    }

    function dispass(){
        pass.prop("readonly", true);
        cpass.prop("readonly", true);

        pass.val("");
        cpass.val("");

        pass.removeClass("invalid");
        cpass.removeClass("invalid");

        eye1.removeClass("invalid");
        eye2.removeClass("invalid");

        pass.css({
            "border-bottom" : "",
        });
    
        cpass.css({
            "border-bottom" : "",
        });

        eye1.css({
            "pointer-events" : "none",
            "border-bottom" : "",
        });
    
        eye2.css({
            "pointer-events" : "none",
            "border-bottom" : "",
        });
    }

    function enapass(){
        pass.prop("readonly", false);
        cpass.prop("readonly", false);

        pass.val("");
        cpass.val("");

        pass.removeClass("invalid");
        cpass.removeClass("invalid");

        eye1.removeClass("invalid");
        eye2.removeClass("invalid");

        eye1.removeAttr("style");
        eye2.removeAttr("style");

        pass.removeAttr("style");
        cpass.removeAttr("style");
    }

    let curremail = null;

    send.on("click", function(e){

        e.preventDefault();

        const email1 = email.val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(!$(this).hasClass("cancel") && email.hasClass("email") && !emailRegex.test(email1)){

            email.addClass("invalid");

            msg(
                "Invalid email format. Make sure email is existing to receive verification code.",
                "2",
                9999
            );

            return;

        }else if(emptynames){

            msg(
                "You need to complete your input on names before sending verification code.",
                "2",
                9999
            );

            regform.find("input.names").addClass("invalid");

            return;

        }else{
            
            if($(this).hasClass("verify")){

                let btn = $(this);

                if(!email.val().trim() || email.val().trim() === "" ){
                    email.addClass("invalid");
                    msg(
                        "Enter the verification code that has been sent to your email " + curremail,
                        "1",
                        5000
                    );

                    return;
                }else{

                    $.ajax({
                        url: "/partials/logreg/reg-verif.php",
                        type: "POST",
                        dataType: "json",
                        data: {otp: email.val().trim()},
                        beforeSend: function(){
                            loading.fadeIn(500).css({"display" : "grid"});
                            wait();
                        },
                        success: function(r){
                            if(r.s === "success"){
                                msg(
                                    r.m,
                                    r.t,
                                    r.d
                                )

                                btn.removeClass("verify");
                                btn.addClass("change");
        
                                btn.text("Change");
        
                                enapass();
        
                                email.removeClass("invalid");
                                email.prop("readonly", true);
        
                                pass.css({
                                    "cursor" : "",
                                    "border-bottom" : "",
                                });
                            
                                cpass.css({
                                    "cursor" : "",
                                    "border-bottom" : "",
                                });
        
                                eye1.css({
                                    "border-bottom" : "",
                                });
        
                                eye2.css({
                                    "border-bottom" : "",
                                });
        
                                email.val(curremail);
                                email.attr("placeholder", "Email Address");
                                email.attr("type", "email");
                                email.addClass("email");
                                email.removeClass("otp");
        
                                btn.css({
                                    "background-color" : "#1f1f1f"
                                })
                
                                btn.hover( function(){
                                    btn.css({
                                        "background-color" : "#404040"
                                    })
                                }, function(){
                                    btn.css({
                                        "background-color" : "#1f1f1f"
                                    })
                                });
                                
                            }else if(r.s === "failed"){
                                msg(
                                    r.m,
                                    r.t,
                                    r.d
                                )

                                return;
                            }else if(r.s === "empty"){
                                msg(
                                    r.m,
                                    r.t,
                                    r.d
                                )

                                return;
                            }
                        },
                        error: function(xhr, error){
    
                            msg(
                                "An error has occured. Please contact support immediately.",
                                "3",
                                2000
                            )

                            console.log(xhr);
                        },
                        complete: function(){
                            loading.fadeOut(500);
                            done();
                        }
                    });
                }

            }else if($(this).hasClass("change")){

                $(this).removeClass();
                $(this).addClass("cancel");
                $(this).html("Cancel");

                dispass();

                email.on("input focusin", function(){

                    const email1 = email.val().trim();
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if((send.hasClass("cancel") || send.hasClass("send")) && $(this).hasClass("email") && !$(this).val() && $(this).val().trim() === ""){

                        send.removeClass();
                        send.addClass("cancel");
                        send.html("Cancel");

                    }else if((send.hasClass("cancel") || send.hasClass("send")) && $(this).hasClass("email") && $(this).val() && $(this).val().trim() !== ""){

                        if((send.hasClass("cancel") || send.hasClass("send")) && $(this).hasClass("email") && !emailRegex.test(email1)){
                            
                            send.removeClass();
                            send.addClass("cancel");
                            send.html("Cancel");

                        }else if((send.hasClass("cancel") || send.hasClass("send")) && $(this).hasClass("email") && emailRegex.test(email1)){

                            send.removeClass();
                            send.addClass("send");
                            send.html("Send Code");
                        }
                    }
                });

                email.val("");
                email.removeClass();
                email.addClass("email");
                email.attr("placeholder", "Email Address");
                email.prop("readonly", false);

            }else if($(this).hasClass("send")){

                let btn = $(this);

                curremail = email.val();
                
                email.on("input keypress", function(e){
                    if (email.hasClass("otp") && email.attr("type") === "text") {
                        if (e.type === "keypress" && (e.which < 48 || e.which > 57)) {
                            msg(
                                "Only numbers are allowed!",
                                "2",
                                1000
                            );

                            e.preventDefault();
                        }
                
                        $(this).val($(this).val().replace(/\D/g, '').slice(0, 6));
                    } else {
                        return;
                    }
                });

                if(regform.find("input#last").val().trim().length < 3 || regform.find("input#first").val().trim().length < 3 || regform.find("input#middle").val().trim().length < 3 ){

                    msg(
                        "Must enter any valid names. Make sure you enter your complete name.",
                        "2",
                        5000
                    );

                    return;
                }

                $.ajax({
                    url: "/partials/logreg/mailer.php",
                    type: "POST",
                    dataType: "json",
                    data: {send: email.val().trim()},
                    beforeSend: function(){
                        loading.fadeIn(500).css({"display" : "grid"});

                        wait();
                    },
                    success: function(r){

                        if(r.status === "success"){

                            msg(
                                r.reply,
                                "4",
                                3000
                            );

                            btn.removeClass("send")
                            .addClass("verify")
                            .text("Verify");

                            email.val("");
                            email.attr("placeholder", "Enter Verification Code");
                            email.attr("type", "text");
                            email.removeClass("email");
                            email.addClass("otp");

                            btn.css({
                                "background-color" : "#6DA06C"
                            })
            
                            btn.hover( function(){
                                btn.css({
                                    "background-color" : "#7AAE79"
                                })
                            }, function(){
                                btn.css({
                                    "background-color" : "#6DA06C"
                                })
                            });

                        }else{
                            msg(
                                r.m,
                                r.t,
                                r.d
                            );

                            return;
                        }
                    },
                    error: function(xhr, error){

                        msg(
                            "An error has occured. Please contact support immediately.",
                            "3",
                            2000
                        )

                        console.log(xhr);

                    },
                    complete: function(){
                        loading.fadeOut(500);

                        done();
                    }
                });

            }else if($(this).hasClass("cancel")){

                email.val(curremail);
                email.prop("readonly", true);
                $(this).removeClass();
                $(this).addClass("change");
                $(this).html("Change");
                email.removeClass("invalid");

                enapass();
            }

            if($(this).hasClass("change")){

                $(this).css({
                    "background-color" : "#1f1f1f"
                })

                $(this).hover( function(){
                    $(this).css({
                        "background-color" : "#404040"
                    })
                }, function(){
                    $(this).css({
                        "background-color" : "#1f1f1f"
                    })
                });

            }else if($(this).hasClass("send")){

                $(this).css({
                    "background-color" : ""
                })

                $(this).hover( function(){
                    $(this).css({
                        "background-color" : ""
                    })
                }, function(){
                    $(this).css({
                        "background-color" : ""
                    })
                });

            }else if($(this).hasClass("verify")){

                $(this).css({
                    "background-color" : "#6DA06C"
                })

                $(this).hover( function(){
                    $(this).css({
                        "background-color" : "#7AAE79"
                    })
                }, function(){
                    $(this).css({
                        "background-color" : "#6DA06C"
                    })
                });

            }else if($(this).hasClass("cancel")){

                $(this).css({
                    "background-color" : ""
                })

                $(this).hover( function(){
                    $(this).css({
                        "background-color" : ""
                    })
                }, function(){
                    $(this).css({
                        "background-color" : ""
                    })
                });
            }
        }
    });

    email.on("click focusin focusout", function(){
        if($(this).prop("readonly")){
            msg(
                `Click change button to clear and use a different email address.`,
                "3",
                2500
            );
        }
    });

    eye1.on("mousedown", function(){
        regform.find("input#pass").attr("type", "text");
    });

    eye1.on("mouseup", function(){
        regform.find("input#pass").attr("type", "password");
    });

    eye2.on("mousedown", function(){
        regform.find("input#cpass").attr("type", "text");
    });

    eye2.on("mouseup", function(){
        regform.find("input#cpass").attr("type", "password");
    });

    function regEmpty(){
        regform.find("input.names").each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass("invalid");
            } else {
                $(this).removeClass("invalid");
            }
        });

        if (email.hasClass("email") && !email.val().trim()) {
            email.addClass("invalid");
        } else {
            email.removeClass("invalid");
        }

        const email1 = email.val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email.hasClass("email") && !emailRegex.test(email1)) {
            email.addClass("invalid");

            msg(
                "Invalid email format. Make sure email is existing to receive verification code.",
                "2",
                9999
            );

        } else {
            email.removeClass("invalid");

            $("div.remind").hide();
        }

        if (!pass.val().trim()) {
            pass.addClass("invalid");
            eye1.addClass("invalid");
        } else {
            pass.removeClass("invalid");
            eye1.removeClass("invalid");
        }

        if (!cpass.val().trim()) {
            cpass.addClass("invalid");
            eye2.addClass("invalid");
        } else {
            cpass.removeClass("invalid");
            eye2.removeClass("invalid");
        }
    }

    regform.find("input.names").on("input focusin", function () {

        regform.find("input.names").each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass("invalid");

                emptynames = true;

                console.log(emptynames);
            } else {
                $(this).removeClass("invalid");

                emptynames = false;
            }
        });

        $("div.remind").hide();
    });

    regform.find("input#email").on("input focusout", function () {

        if (email.hasClass("email") && !email.val().trim()) {
            email.addClass("invalid");
        } else {
            email.removeClass("invalid");
        }

        const email1 = email.val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email.hasClass("email") && !emailRegex.test(email1)) {
            email.addClass("invalid");

        } else {
            email.removeClass("invalid");

            $("div.remind").hide();
        }

    });

    function validatePass(password) {
        const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{8,}$/;
    
        if (passwordPattern.test(password)) {
            return true;
        } else {
            return false;
        }
    }

    regform.find("input#pass").on("click focusin input", function () {

        if(pass.prop("readonly")){
            msg(
                `Password fields are disabled until email verification is successful`,
                "2",
                2000
            );

            pass.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });
        
            cpass.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });

            eye1.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });
        
            eye2.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });

        }else{

            pass.css({
                "cursor" : "",
                "border-bottom" : "",
            });
        
            cpass.css({
                "cursor" : "",
                "border-bottom" : "",
            });

            eye1.css({
                "border-bottom" : "",
            });

            eye2.css({
                "border-bottom" : "",
            });

            if(!validatePass(pass.val().trim()) || !pass.val().trim()){
                msg(
                    "Password must have atleast 8 characters with 1 uppercase, 1 number, and 1 symbol",
                    "1",
                    99999
                );
            }else{
                msg(
                    "Password meets the requirements. Proceed to confirm password.",
                    "4",
                    5000
                );
            }

            $("div.remind").css({"display" : "grid"});

            if(!$(this).val() || $(this).val().trim() === ""){
                cpass.prop("readonly", true);
            }else{
                cpass.prop("readonly", false);
            }
        }
    });

    regform.find("input#cpass").on("focusin input", function () {
        
        if(pass.prop("readonly")){

            msg(
                `Password fields are disabled until email verification is successful`,
                "2",
                2000
            );

            pass.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });
        
            cpass.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",
            });

            eye1.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",

            });
        
            eye2.css({
                "border-bottom" : ".3dvh solid rgb(31, 31, 31, .5)",

            });

        }else{

            pass.css({
                "cursor" : "",
                "border-bottom" : "",
            });
        
            cpass.css({
                "cursor" : "",
                "border-bottom" : "",
            });

            eye1.css({
                "border-bottom" : "",
            });

            eye2.css({
                "border-bottom" : "",
            });
            
            if (!pass.val().trim()) {
                pass.addClass("invalid");
                eye1.addClass("invalid");
            } else {
                pass.removeClass("invalid");
                eye1.removeClass("invalid");
            }
    
            if (!cpass.val().trim()) {
                cpass.addClass("invalid");
                eye2.addClass("invalid");
            } else {
                cpass.removeClass("invalid");
                eye2.removeClass("invalid");
            }

            if((!cpass.val().trim()) || ($(this).val().trim() !== pass.val().trim())){
                msg(
                    "Passwords do not match. Check your input carefully.",
                    "2",
                    99999
                );

                cpass.addClass("invalid");
                eye2.addClass("invalid");

            }else if(($(this).val().trim() === pass.val().trim()) && pass.val().trim() !== ""){
                msg(
                    "Passwords matched successfully!",
                    "4",
                    5000
                );

                cpass.removeClass("invalid");
                eye2.removeClass("invalid");

                submitbtn.prop("disabled", false);

            }else if(!pass.val() || pass.val().trim() === ""){
                $(this).prop("readonly", true);

                msg(
                    "Password cannot be empty. Enter a valid password first to confirm here.",
                    "2",
                    5000
                );

                pass.addClass("invalid");
                eye1.addClass("invalid");
            }
        }

    });

    regform.on("submit", function(e){

        e.preventDefault();

        if(submitbtn.prop("disabled")){
            msg(
                "This button is disabled until valid inputs are provided",
                "2",
                2000
            );
        }

        var data = regform.serializeArray();
        var formData = {};
        $.each(data, function (index, field) {
            formData[field.name] = field.value;
        });

        switch (true) {
            case (!formData.last || formData.last.trim().length < 3 ||
                !formData.first || formData.first.trim().length < 3 ||
                !formData.middle || formData.middle.trim().length < 3):

                msg(
                    "Must enter any valid names. Make sure you enter your complete name.",
                    "2",
                    5000
                );
        
                break;
        
            case (email.hasClass("email") && !formData.email || formData.email.trim() === ""):

                msg(
                    "Email cannot be empty. Make sure to put your email for verification process.",
                    "2",
                    5000
                );
        
                break;
        
            case (!formData.pass || formData.pass.trim() === "" || !validatePass(formData.pass)):

                msg(
                    "You don\'t have yet a valid password. Double check your input.",
                    "2",
                    5000
                );
        
                break;

            case (!formData.cpass || formData.cpass.trim() === "" || !validatePass(formData.cpass)):

                msg(
                    "You have not yet confirmed your password. Double check your input.",
                    "2",
                    5000
                );
        
                break;
        
            default:

                submitbtn.prop("disabled", false);

                $.ajax({
                    url: "/partials/logreg/reg-verif.php",
                    type: "POST",
                    dataType: "json",
                    data: {regform: JSON.stringify(formData)},
                    beforeSend: function(){
                        loading.fadeIn(500).css({"display" : "grid"});
                        wait();
                    },
                    success: function(r){

                        if(r.status === "1"){

                            msg(
                                r.m,
                                r.t,
                                5000
                            )

                            regform[0].reset();

                            send.removeClass();
                            send.addClass("send");
                            send.html("Send Code");

                            email.prop("readonly", false);

                            send.css({
                                "background-color" : ""
                            })
            
                            send.hover( function(){
                                send.css({
                                    "background-color" : ""
                                })
                            }, function(){
                                send.css({
                                    "background-color" : ""
                                })
                            });

                            setTimeout( function(){
                                tabs.eq(1).trigger("click");
                            }, 2000);

                        }else{
                            msg(
                                r.m,
                                r.t,
                                r.d
                            )

                            return;
                        }
                    },
                    error: function(xhr, error){
                        console.log(xhr);
                    },
                    complete: function(){
                        loading.fadeOut(100).css({"display" : ""});
                        done();
                    }
                });

                break;
        }
    });


    var ptin = regmodal.find("input[name=tin]");
    var mob = regmodal.find("input[name=mobile]");
    var busname = regmodal.find("input[name=bus-name]");
    var busadd = regmodal.find("input[name=bus-add]");
    var brcode = regmodal.find("input[name=br-code]");
    var buscat = regmodal.find("input[name=bus-cat]");
    var bustin = regmodal.find("input[name=br-tin]");

    ptin.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    mob.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    busname.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    busadd.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    brcode.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    buscat.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    bustin.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    ptin.on("focusin input", function(){
        if(!$(this).val().trim() || $(this).val().trim() === ""){
            $(this).css("border", ".2vh solid rgb(31, 31, 31, .4)");
        }else{
            $(this).css("border", "");
        }
    });

    moddone.on("click", function(e){
        e.preventDefault();

        var data = regmodal.find("form#reg-modal-form").serializeArray();
        var modalData = {};
        $.each(data, function (index, field) {
            modalData[field.name] = field.value;
        });

        if(!modalData["tin"] || modalData["tin"] === ""){
            msg(
                "Personal Tax Identification number is empty",
                "2",
                2000
            )

            return;
        }else if(!modalData["mobile"] || modalData["mobile"] === ""){
            msg(
                "Mobile number is empty",
                "2",
                2000
            )

            return;
        }else if(!modalData["bus-name"] || modalData["bus-name"] === ""){
            msg(
                "Business Name is empty",
                "2",
                2000
            )

            return;
        }else if(!modalData["bus-add"] || modalData["bus-add"] === ""){
            msg(
                "Business Address is empty",
                "2",
                2000
            )

            return;
        }else if(!modalData["br-code"] || modalData["br-code"] === ""){
            msg(
                "Branch Code is empty",
                "2",
                2000
            )

            return;
        }else if(!modalData["bus-cat"] || modalData["bus-cat"] === ""){
            msg(
                "Select a business category",
                "2",
                2000
            )

            return;
        }else if(!modalData["br-tin"] || modalData["br-tin"] === ""){
            msg(
                "Business TIN is empty",
                "2",
                2000
            )

            return;
        }else{
            $.ajax({
                url: "partials/logreg/reg-verif.php",
                type: "post",
                dataType: "json",
                data: {modal: JSON.stringify(modalData)},
                beforeSend: function(){
                    loading.fadeIn(300).css({"display": "grid"});
                    wait();
                },
                success: function(r){
                    
                },
                error: function(xhr, error){
                    msg(
                        "An error has occured. This will be skipped",
                        "3",
                        2000
                    )

                    setTimeout( function(){
                        tabs.eq(1).trigger("click");
                    }, 2000);
                },
                complete: function(){
                    loading.fadeOut(300).css({"display": ""});
                    done();
                }
            })
        }
    });

    regform.on("keypress", function(e) {
        var key = e.which || e.keyCode;
        if (key === 13 || e.key === "Enter") { 
            e.preventDefault();
            regform.find("input[name=reg]").trigger("click");
        }
    });

    if( window.history.replaceState){
        window.history.replaceState(null, null, window.location.href);
    }
});