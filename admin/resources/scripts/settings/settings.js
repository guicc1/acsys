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

    var navLink = $("ul:first-child a#settings");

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

    var mainCont = $("div#set-content-cont");

    // submit of category only

    $(document).on("click", "input[name=add-cat-set]", function(e){
        
        e.preventDefault();

        var addcatForm = $("form[name=add-cat-form-set]");

        var data = addcatForm.serializeArray();
        var formData = {};
        $.each(data, function (index, field) {
            formData[field.name] = field.value;
        });

        if(!$(this).data("id")){

            if(!formData["cat"] || formData["cat"].trim() === ""){
                msg(
                    "You\'ll need to input a category to add.",
                    "2",
                    1500
                )
                return;
            }

            $.ajax({
                url: "/admin/partials/settings/settings.php",
                type: "POST",
                dataType: "json",
                data: {cat: JSON.stringify(formData)},
                success: function (r) {
                    msg(
                        r.m,
                        r.t,
                        r.d
                    )

                    mainCont.load("/admin/partials/settings/settings.php");
                    addcatForm[0].reset();
                },
                error: function (xhr, status, error) {
                    console.error("Error:", xhr);
                }
            });
        }else{
            var id = $(this).data("id");

            $.ajax({
                url: "/admin/partials/settings/settings.php",
                type: "POST",
                dataType: "json",
                data: {id, cat: JSON.stringify(formData)},
                success: function (r) {
                    msg(
                        r.m,
                        r.t,
                        r.d
                    )

                    mainCont.load("/admin/partials/settings/settings.php");
                    addcatForm[0].reset();
                },
                error: function (xhr, status, error) {
                    console.error("Error:", xhr);
                }
            });
        }
    });


    $(document).on("click", "div.cat.table tbody tr", function(e){

        if($(e.target).is("img") && $(e.target).closest("span#del").length > 0){
            var id = $(e.target).data("id");

            $.ajax({
                url: "/admin/partials/settings/settings.php",
                type: "POST",
                dataType: "json",
                data: {del: id},
                success: function (r) {
                    msg(
                        r.m,
                        r.t,
                        r.d
                    )

                    mainCont.load("/admin/partials/settings/settings.php");
                },
                error: function (xhr, status, error) {
                    console.error("Error:", xhr);
                }
            });
        }else{
            var addcatForm = $("form[name=add-cat-form-set]");
            var id = $(this).data("id");
            var cat = $(this).find("td").first().text().trim();

            var selected = $("span#cat-acc-set");

            selected.html(cat);

            var title = $("div.cat.form p:first-child");

            var button = addcatForm.find("input[name=add-cat-set]");

            button.val("Update");
            button.attr("data-id", id);

            title.text("Edit Category");

            addcatForm.find("input[name=cat").val(cat);

            if($("div.cat.table tbody tr").hasClass("active")){
                $("div.cat.table tbody tr").removeClass("active");
                $(this).addClass("active");
            }else{
                $(this).addClass("active");
            }
        }
    });

    $(document).on("click", "input[name=add-acc-set]", function(e){
        
        e.preventDefault();

        var addcatForm = $("form[name=add-cat-form-set]");

        var data = addcatForm.serializeArray();
        var formData = {};
        $.each(data, function (index, field) {
            formData[field.name] = field.value;
        });

        var selected = $("span#cat-acc-set").text().trim();

        if(!formData["acc-code"] || formData["acc-code"].trim() === ""){
            msg(
                "Account code cannot be empty",
                "2",
                1500
            )
            return;
        }else if(!formData["acc-name"] || formData["acc-name"].trim() === ""){
            msg(
                "Account name cannot be empty",
                "2",
                1500
            )
            return;
        }

        $.ajax({
            url: "/admin/partials/settings/settings.php",
            type: "POST",
            dataType: "json",
            data: {acc: JSON.stringify(formData), select: selected},
            success: function (r) {
                msg(
                    r.m,
                    r.t,
                    r.d
                )

                mainCont.load("/admin/partials/settings/settings.php");
                addcatForm[0].reset();
            },
            error: function (xhr, status, error) {
                console.error("Error:", xhr);
            }
        });
    });

    if( window.history.replaceState){
        window.history.replaceState(null, null, window.location.href);
    }


    // For Backup Alert Msg and Success Msg
$(document).ready(function () {
    $("#backupBtn").on("click", function (e) {
        e.preventDefault();

        alertMsg(
            "Confirm Backup",
            "Are you sure you want to create a database backup?",
            "No",
            "Yes",
            3,
            function (confirmed) {
                if (confirmed) {
                    $.ajax({
                        url: "/admin/partials/settings/backup.php",
                        type: "POST",
                        data: { doBackup: true },
                        dataType: "json",
                        success: function (response) {
                           
                            msg(
                                response.message,
                                response.status === "success" ? "0" : "4",
                                3000 
                            );

                     
                            setTimeout(function() {
                                location.reload();
                            }, 3000); 
                        },
                        error: function (xhr, status, error) {
                           
                            msg(
                                "An error occurred: " + error,
                                "2", 
                                3000
                            );

                            console.log(xhr);
                        }
                    });
                }
            }
        );
    });
});

// For Retrieve Alert Msg and Success Msg
$(document).ready(function () {
    $("#retrieveBtn").on("click", function (e) {
        e.preventDefault();

        alertMsg(
            "Confirm Restore",
            "Are you sure you want to restore the database from the most recent backup?",
            "No",
            "Yes",
            3,
            function (confirmed) {
                if (confirmed) {
                    $.ajax({
                        url: "/admin/partials/settings/retrieve.php",  
                        type: "POST",
                        data: { doRestore: true },
                        dataType: "json",
                        success: function (response) {
                       
                            msg(
                                response.message,
                                response.status === "0" ? "0" : "4",  
                                3000 
                            );

                          
                            setTimeout(function() {
                                location.reload();
                            }, 3000); 
                        },
                        error: function (xhr, status, error) {
                          
                            msg(
                                "An error occurred: " + error,
                                "2", 
                                3000
                            );

                            console.log(xhr);

                        }
                    });
                }
            }
        );
    });
});

});