$( function(){

    $("div.page-title span:last-child").load("/admin/partials/datetime.php");

    setInterval( function(){
        $("div.page-title span:last-child").load("/admin/partials/datetime.php");
    }, 1000)

    let dr, cr;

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

    function updCoaTot(){
        $.ajax({
            url: "/admin/partials/coa/tot.php",
            type: "GET",
            dataType: "json",
            success: function (response) {
                $("td#gen-dr", tot).html(response.drtot);
                $("td#gen-cr", tot).html(response.crtot);

                dr = response.drtot;
                cr = response.crtot;
            },
            error: function (xhr, status, error) {
                console.error("Error:", xhr);
            }
        });

        setTimeout( function(){
            if(dr !== cr || cr !== dr){
                msg(
                    "Error: The total debit and credit balances do not match. Please review transactions to ensure accuracy.",
                    0,
                    9999999
                );

                $("div.remind").stop(true, true).show();
            }else{
                $("div.remind").stop(true, true).hide();
            }
        }, 200);
    }

    var navLink = $("ul:first-child a#coa");

    var clientTab = $("div.coa div.cont.left div.clients");

    var coatable = $("div.coa div.cont.right div.gen-table");

    let client, maincoa = null;

    var coainputs = $("div.coa div.cont.left div.gen-input form input[type=text]");
    var coaselect = $("div.coa div.cont.left div.gen-input form select");

    var subinputs = $("div.cont.bot div.sub-input form input");
    var subselect = $("div.cont.bot div.sub-input form select");

    var subform = $("div.cont.bot div.sub-input form");
    var mainform = $("div.coa div.cont.left div.gen-input form");

    var subtable = $("div.cont.right div.sub-table");

    function disabled(ena){
        coainputs.prop("disabled", ena);
        coaselect.prop("disabled", ena);
    }

    function mainBtns(ena){
        $("input[type=submit]", mainform).prop("disabled", ena);
    }

    if($("tr", clientTab).hasClass("active")){
        disabled(false);
        mainBtns(false);

        updCoaTot();
    }else{
        disabled(true);
        mainBtns(true);

        updCoaTot();
    }

    var tot = $("div.coa div.cont.right div.gen-tot table.gen-tot");

    $("td#gen-dr", tot).html("0.00");
    $("td#gen-cr", tot).html("0.00");

    clientTab.on("click", "tr", function(){

        $("tr", clientTab).removeClass("active");
        $(this, clientTab).addClass("active");

        client = $(this).attr("id");

        if(client !== null || client !== "0"){
            $("input[name=dr-bal]", mainform).prop("disabled", false);
            $("input[name=cr-bal]", mainform).prop("disabled", false);
            mainBtns(false);
            disabled(false);
        }else{
            $("input[name=dr-bal]", mainform).prop("disabled", true);
            $("input[name=cr-bal]", mainform).prop("disabled", true);
            mainBtns(true);
            disabled(true);
        }

        $.ajax({
            url: "/admin/partials/coa/main-acc.php",
            type: "POST",
            data: { clientID: client },
            success: function (response) {
                coatable.html(response);
                updCoaTot();
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            }

        });

        $.ajax({
            url: "/admin/partials/coa/sub-acc.php",
            type: "POST",
            data: {client: client },
            success: function (response) {
                subtable.html(response); 

                updCoaTot();
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            }
        });

        updCoaTot();
        resetMain();
    });

    $(document).on("keydown", function(e) {
        if (e.key === "Escape" || e.keyCode === 27) {
            resetMain();
            $("tr", coatable).removeClass("active");
            $("tr", subtable).removeClass("active");
        }
    });

    function resetMain(){
        mainform[0].reset();
        $("input[name=gen]").val("Add");
        $("input[name=upd]").css({"display": "none"});
    }

    

    //////////////////////////////////////////////////////////////////////////////

    coatable.on("click", "tr", function(){
        $("tr", coatable).removeClass("active");
        $(this, coatable).addClass("active");

        maincoa = $(this).data("code");
        var id = $(this).attr("id");

        if(id !== "0"){

            $("input[name=upd]", mainform).css({"display": "block"});
            $("input[name=gen]", mainform).val("New");

            var code = $(this, coatable).children().eq(0).text();
            var accname = $(this, coatable).children().eq(1).text();
            var cat = $(this, coatable).children().eq(2).data("id");

            // var drbal = $(this, coatable).children().eq(3).text();
            // var crbal = $(this, coatable).children().eq(4).text();

            $("input[name=gen-code]").val(code);
            $("input[name=gen-name]").val(accname);
            $("select[name=cat]").val(cat);
            // $("input[name=dr-bal]").val(drbal);
            // $("input[name=cr-bal]").val(crbal);


            disabled(false);
            $("input[name=dr-bal]", mainform).prop("disabled", false);
            $("input[name=cr-bal]", mainform).prop("disabled", false);
            mainBtns(false);
        }else{
            subdisable(true);
            resetMain();
        }

        $.ajax({
            url: "/admin/partials/coa/sub-acc.php",
            type: "POST",
            data: { maincoa, client },
            success: function (response) {
                subtable.html(response); 
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });

    ///////////////////////////////////////////////////////////////////////////////

    subtable.on("click", "tr", function(){
        $("tr", subtable).removeClass("active");
        $(this, subtable).addClass("active");
    });

    navLink.click( function(){
        var index = 2
        actives = index

        $("li", navLink).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", this).addClass("active");
    });

    navLink.click();

    setTimeout( function(){
        if(actives == 1 || actives == 0){
            $("div.navs").css("border-radius", "16px 5px 30px 30px");
        }else{
            $("div.navs").css("border-radius", "30px 30px");
        }
    }, 0);

    coatable.load("/admin/partials/coa/main-acc.php");

    $("input[name=upd]", mainform).on("click", function(e){
        e.preventDefault();

        var selected = $("select[name=cat] option:selected", mainform).val();
        
        var code = $("input[name=gen-code]", mainform).val().trim();
        var name = $("input[name=gen-name]", mainform).val().trim();
        
        var gencoa = {
            code: code,
            name: name,
            cat: selected,
            client: client
        };

        if(!gencoa.code || !gencoa.cat || !gencoa.client || !gencoa.name){
            msg(
                `Ensure all inputs are not empty.`,
                "2", 
                1000
            );
            return;
        }

        alertMsg(
            `Update account ${name}?`,
            `Note: Updating the details of this account will affect the transactions
            under it, do you want to proceed?`,
            "Cancel",
            "Proceed",
            2, 
            function(e){
                if(e){
                    $.ajax({
                        url: "/admin/partials/coa/ins-coa.php",
                        type: "POST",
                        dataType: "json",
                        data: {gencoa: JSON.stringify(gencoa), client: client},
                        success: function (response) {
                            
                            if(response.update === "false"){
                                message = response.m;
                                type = response.t;
                                delay = response.d;
            
                                msg(message, type, delay);
                            }else{
                                resetMain();
                                disabled(false);
                                message = response.m;
                                type = response.t;
                                delay = response.d;
            
                                msg(message, type, delay);
                            }
            
                            coatable.load("/admin/partials/coa/main-acc.php");
                            updCoaTot();
                        },
                        error: function (xhr, status, error) {
                            console.error("Error:", status);
                        }
                    });

                    clientTab.find("tr.active").trigger("click");
                }else{
                    resetMain();
                    $("tr", coatable).removeClass("active");
                    disabled(false);
                }
            }
        );
    });

    $("input[name=gen]", mainform).click( function(e){
        e.preventDefault();

        var selname = $("select[name=cat] option:selected", mainform).text();
        var selected = $("select[name=cat] option:selected", mainform).val();
        var code = $("input[name=gen-code]", mainform).val().trim();
        var name = $("input[name=gen-name]", mainform).val().trim();

        var gencoa = {
            code: code,
            selected: selected,
            name: name,
            client: client
        }

        if($(this).val() === "New"){
            resetMain();
            $("tr", coatable).removeClass("active");
            disabled(false);
        }else{

            if(!gencoa.code || !gencoa.selected || !gencoa.client || !gencoa.name){
                msg(
                    `You'll need to provide a complete details to add an account.`,
                    "2", 
                    1000
                );
                return;
            }

            alertMsg(
                `Add an account?`,
                `<ul>
                    <li>Account Code: <b>${code}</b></li> 
                    <li>Account Name:</b> <b>${name}</b></li> 
                    <li>Category:<b>${selname}</b></li> 
                </ul>
                <br/>
                <center>
                    <strong>
                        Click confirm to proceed with adding this account.
                    </strong>
                </center>`,
                "Cancel",
                "Confirm",
                1, 
                function(e){
                    if(e){
                        $.ajax({
                            url: "/admin/partials/coa/ins-coa.php",
                            type: "POST",
                            dataType: "json",
                            data: {add: JSON.stringify(gencoa), client: client},
                            success: function (response) {
                                coatable.load("/admin/partials/coa/main-acc.php");
            
                                if(response.status === "false"){
                                    message = response.m;
                                    type = response.t;
                                    delay = response.d;
            
                                    msg(message, type, delay);
                                }else{
                                    resetMain();
                                    disabled(false);
                                    message = response.m;
                                    type = response.t;
                                    delay = response.d;
            
                                    msg(message, type, delay);
                                }
            
                                msg(message, type, delay);
                                updCoaTot();
                            },
                            error: function (xhr, status, error) {
                                console.error("Error:", error);
                            }
                        });
                    }else{

                    }
                }
            );
        } 
    });

    $("input[name=del]", mainform).click( function(e){

        e.preventDefault();

        var code = $("input[name=gen-code]", mainform).val().trim();
        var name = $("input[name=gen-name]", mainform).val().trim();
        var row = $("tr.active", coatable).attr("id");

        if (!row){
            message = "Select a record from the General Accounts table to delete.";
            type = "2";
            delay = 1500;
            msg(message, type, delay);
            return;
        }else if(row === "0"){
            message = "Nothing to delete here.";
            type = "2";
            delay = 1500;
            msg(message, type, delay);
            return;
        }else{
            alertMsg(
                `Warning: Delete account ${code}?`,
                `Note: All transactions and subsidiaries under
                <strong> ${name} </strong> will also be deleted. <br/><br/>
                Do you still want to delete account ${code}?`,
                "Cancel",
                "Delete",
                2, 
                function(e){
                    if(e){
                        $.ajax({
                            url: "/admin/partials/coa/del-coa.php",
                            type: "POST",
                            data: {row: row, client: client},
                            success: function (response) {
                                mainform[0].reset();
                                message = "Account has been successfully deleted!";
                                type = "4";
                                delay = 1500;
                                msg(message, type, delay);
                                coatable.load("/admin/partials/coa/main-acc.php");
                                updCoaTot();

                                resetMain();
                                $("tr", coatable).removeClass("active");
                                disabled(false);
                            },
                            error: function (xhr, status, error) {
                                console.error("Error:", error);
                            }
                        });
                    }else{
                        resetMain();
                        $("tr", coatable).removeClass("active");
                        disabled(false);
                    }
                }
            );
        }
    });

    var delsub = $("div.cont.right div.sub-table");

    delsub.on("click", "span.del-sub img", function(){

        var subs = $(this).closest("span.del-sub").data("id");

        if (!subs){
            message = "Select a record from the Subsidiary Accounts table to delete.";
            type = "2";
            delay = 1500;
            msg(message, type, delay);
            return;
        }else if(subs === "0"){
            message = "Nothing to delete here.";
            type = "3";
            delay = 1500;
            msg(message, type, delay);
            return;
        }else{
            $.ajax({
                url: "/admin/partials/coa/del-coa.php",
                type: "POST",
                dataType: "json",
                data: {sub: subs, client: client},
                success: function (response) {
                    if(response.status === "1"){
                        message = response.message;
                        type = response.type;
                        delay = response.delay;
    
                        msg(message, type, delay);
                    }else{
                        message = response.message;
                        type = response.type;
                        delay = response.delay;
    
                        msg(message, type, delay);
                    }
                    
                    subtable.load("/admin/partials/coa/sub-acc.php");
                    coatable.load("/admin/partials/coa/main-acc.php");
                    updCoaTot();
                },
                error: function (xhr, status, error) {
                    console.error("Error:", xhr);
                }
            });
        }

    });

    var clients = $("div.cont.left div.clients");

    clients.load("/admin/partials/coa/clients.php");

    $("div.coa div.cont.right div.gen-input input#gen-code").on("input", function(){
        $(this).val($(this).val().replace(/[^0-9]/g, ""));
    });

    $("div.sub-input form input[name=sub-code]").on("input", function(){
        $(this).val($(this).val().replace(/[^0-9]/g, ""));
    });

    subtable.load("/admin/partials/coa/sub-acc.php");

    subform.submit( function(e){
        e.preventDefault();

        var begBalField = $("input[name=beg-bal]", subform);
        var begBalValue = parseFloat(begBalField.val().replace(/,/g, "")) || 0;
        begBalField.val(begBalValue.toFixed(2));
    
        var subcoa = subform.serializeArray();
        var formData = {};
        $.each(subcoa, function (index, field) {
            formData[field.name] = field.value;
        });

        maincoa = $("tr.active", coatable).data("code");

        if (formData["sub-code"] === "" || formData["sub-name"] === "") {
            message = "Complete input to add sub-account. Try again.";
            type = "2";
            delay = 500;

            msg(message, type, delay);
            return;
        }else{
            $.ajax({
                url: "/admin/partials/coa/ins-coa.php",
                type: "POST",
                data: {subcoa: JSON.stringify(formData), client: client, maincoa},
                success: function (response) {
                    subform[0].reset();
                    subtable.load("/admin/partials/coa/sub-acc.php");
                    $("tr#" + client, clientTab).click();
                    subdisable(true);
    
                    if(response.status === "1"){
                        message = response.message;
                        type = response.type;
                        delay = response.delay;
    
                        msg(message, type, delay);
                    }else{
                        message = response.message;
                        type = response.type;
                        delay = response.delay;
    
                        msg(message, type, delay);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        }
    });

    begbal();

    function begbal(){
        var inputField = $(".beg-bal");

        function formatNumber(value) {
            value = value.replace(/[^0-9.]/g, "");

            let parts = value.split(".");

            if (parts.length > 2) {
                value = parts[0] + "." + parts.slice(1).join("");
            }

            let num = parseFloat(value.replace(/,/g, "")) || 0;

            return num.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function begbal(value) {
            value = value.replace(/[^0-9]/g, "");
        
            let num = parseFloat(value) || 0;
        
            return num.toString();
        }

        inputField.on("input", function(e) {
            let value = $(this).val().replace(/,/g, "");
            let numericValue = value.replace(/[^0-9]/g, "");

            if (numericValue === "") {
                $(this).val("0.00");
                return;
            }

            let formattedValue = (parseFloat(numericValue) / 100).toFixed(2);
            $(this).val(formatNumber(formattedValue));
        });

        inputField.on("blur", function() {
            if ($(this).val().trim() === "") {
                $(this).val("0.00");
            }
        });

        inputField.val("0.00");
    }
    
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
});