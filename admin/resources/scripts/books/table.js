$( function(){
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

    var busscont = $("div.books-cont div.buss-cont");
    var subcoa = $("div.panel div.controls.subcoa span");
    var cat = $("div.panel div.controls.cat span");

    var clients = $("div.books-cont div.cli-tab > div table");

    let win;

    var trans = $("div.panel div.controls.transac span input[name=trans]");

    trans.on("input", function(){
        if($(this).val() !== "" && $(this).val() !== null){
            $("select", subcoa).attr("disabled", true);
        }else{
            $("select", subcoa).attr("disabled", false);
        }
    });

    busscont.load("/admin/partials/books/clients.php");

    let url = new URL(window.location.href);
    let params = new URLSearchParams(url.search);

    let branch = params.get("branch");

    let entry = 1;

    clients.on("click", "tr", function(){
        $("tr", clients).removeClass("active");
        $(this, clients).addClass("active");

        var id = $(this).attr("id");

        if(!id){
            return;
        }

        $.ajax({
            url: "/admin/partials/books/clients.php",
            type: "POST",
            data: {clientid: id},
            success: function (response) {
                busscont.html(response);
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
            }
        });
    });

    var bookmenu = $("div.books-menu div.menu div ul a");
    var books = $("div.books-table");

    $(document).on("change", "input[name=ledger]", function() {
        if ($(this).is(":checked")) {
            books.load("/admin/partials/books/ledgers.php");
            load();
        } else {
            books.load("/admin/partials/books/gen.php");
            load();
        }
    });

    let row;

    books.on("click", "tr", function(){
        $("tr", books).removeClass("active");
        $(this, books).addClass("active");

        row = $(this, books).data("id");

        if(!row){

        }else{
            
        }
    });

    $("div.panel div.controls.rem span").click( function(){

        if(row === "" || row === null || row === "0" || !row){
            remind("Select the record you want to delete.");
            return;
        }

        $.ajax({
            url: "/admin/partials/books/del-gen.php",
            type: "POST",
            data: {row: row},
            success: function(response){
                books.load("/admin/partials/books/gen.php");
                load();
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });
    });

    bookmenu.hover( function(){
        bookmenu.removeClass("open");
        $(this).addClass("open");
    }, function(){
        bookmenu.removeClass("open");
    });

    bookmenu.click( function(){
        if(bookmenu.hasClass("active")){
            bookmenu.removeClass("active");
            $(this).addClass("active");
        }else{
            $(this).addClass("active");
        }

        var id = $(this).attr("id");

        win = id;

        if(id === "gen"){

            $.ajax({
                url: "/admin/partials/books/gen.php",
                type: "POST",
                data: {branch, menu: JSON.stringify(id)},
                success: function(response){
                    books.html(response);
                    load();
                },
                error: function(xhr, status, error){
                    console.error("Error:", error);
                }
            });
        }
    });

    $("div.books-menu div.menu div ul a#gen").click();

    let date = $("div.panel div.controls.date span form input[name=date]");

    let today = new Date();

    let month;

    date.val(today.toISOString().split("T")[0]);
    
    function getMonthName(dateString) {
        let dateObj = new Date(dateString);
        return dateObj.toLocaleString("en-US", { month: "long" });
    }

    date.on("input", function(){
        let selectedDate = $(this).val(); 
        let newMonthName = getMonthName(selectedDate); 
        
        setTimeout(function(){
            $("div.table table.header td:last-child span#month").html(newMonthName);
        }, 300);

        month = date.val();
    });

    function load(){
        let selectedDate = date.val(); 
        let newMonthName = getMonthName(selectedDate); 
    
        setTimeout( function(){
            $("div.table table.header td:last-child span#month").html(newMonthName);
        }, 300);

        month = selectedDate;
    };

    load();

    var maincoa = $("div.panel div.controls.coa span select");
    var accInput = $("div.panel div.controls.coa span input[name=main_code]");

    var main_code = $("option:selected", maincoa).val();
    var main_cat = $("option:selected", maincoa).data("cat");

    accInput.val(main_code);

    $.ajax({
        url: "/admin/partials/books/subcoa.php",
        type: "POST",
        data: {main_code: accInput.val()},
        success: function(response){
            subcoa.html(response);
        },
        error: function(xhr, status, error){
            console.error("Error:", error);
        }
    });

    $.ajax({
        url: "/admin/partials/books/custom.php",
        type: "POST",
        data: {main_cat: main_cat},
        success: function(response){
            cat.html(response);
        },
        error: function(xhr, status, error){
            console.error("Error:", error);
        }
    });


    maincoa.on("change", function(){

        var main_code = $("option:selected", maincoa).val();
        var main_cat = $("option:selected", maincoa).data("cat");

        accInput.val(main_code);

        $.ajax({
            url: "/admin/partials/books/subcoa.php",
            type: "POST",
            data: {main_code: accInput.val()},
            success: function(response){
                subcoa.html(response);
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });

        $.ajax({
            url: "/admin/partials/books/custom.php",
            type: "POST",
            data: {main_cat: main_cat},
            success: function(response){
                cat.html(response);
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });
    });

    function inputCommas(value) {
        if (!value) return "0.00";
        value = value.replace(/,/g, "");
        value = value.replace(/[^0-9.]/g, ""); 
        let parts = value.split(".");
    
        if (parts.length > 2) {
            value = parts[0] + "." + parts.slice(1).join("");
        }
    
        let num = parseFloat(value) || 0;
    
        return num.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    var drcr = $("div.panel div.controls.toggle span:last-child div.toggle");

    drcr.on("click",  function(){
        if(!$("div.tog-btn", this).hasClass("toggled")){
            $("div.tog-btn", this).addClass("toggled");
            $("div.tog-btn", this).html("Cr");
            drcr.css({"background-color": "#cc3a40"});
            entry = 2;
        }else{
            $("div.tog-btn", this).removeClass("toggled");
            $("div.tog-btn", this).html("Dr");
            drcr.css({"background-color": "#6da06c"});
            entry = 1;
        }
    });

    $(document).on("keydown", function(e) {
        if (e.key === "Enter" || e.which === 13) {
            e.preventDefault();
            $("div.panel div.controls.add span").trigger("click");
        }

        if (e.key === "Delete" || e.which === 46) {
            e.preventDefault();
            $("div.panel div.controls.rem span").trigger("click");
        }
    });

    $("div.panel div.controls.add span").click( function(){

        var date = $("div.panel div.controls.date span form input[name=date]").val();
        var acc_code = $("div.panel div.controls.coa span form select[name=coa] option:selected").val();
        var sub_code = $("div.panel div.controls.subcoa span form select[name=subcoa] option:selected").val();
        var cus_code = $("div.panel div.controls.cat span form select[name=cat] option:selected").val();
        var custom = $("div.panel div.controls.transac span form input[name=trans]").val();
        var input = $("div.panel div.controls.input span form input[name=input]").val().replace(/,/g, "");
        var part = $("div.panel div.controls.part textarea").val();
        var entries = entry.toString();

        var data = {
            date: date,
            acc_code: acc_code,
            sub_code: sub_code,
            cus_code: cus_code,
            custom: custom,
            input: input,
            part: part,
            entries: entries
        }

        if(data.input === "" || data.input === null){
            m = "Please enter a valid input for this transaction.";
            t = "2";
            d = 1000;
            msg(m, t, d);
            return;
        }else if(data.acc_code === "" || data.acc_code === null || data.acc_code === "0"){
            msg(
                "Must select an account to use.",
                "1",
                1000
            );
            return;
        }else if((data.custom === "" || data.custom === null) && (data.sub_code === "0" || data.sub_code === null)){
            msg(
                "Must have atleast a name for this new transaction.",
                "2",
                1000
            );
            return;
        }else if(data.custom !== "" && data.custom !== null){
            data.sub_code = null;
        }else if(data.sub_code !== "" && data.sub_code !== null){
            data.custom = null;
        }

        $.ajax({
            url: "/admin/partials/books/ins-gen.php",
            type: "POST",
            dataType: "json",
            data: {data: JSON.stringify(data)},
            success: function(response){
                if(response.action === "update"){
                    msg(
                        response.m,
                        response.t,
                        response.d,
                    );
                }else if(response.action === "insert"){
                    msg(
                        response.m,
                        response.t,
                        response.d,
                    );
                }else{
                    msg(
                        response.m,
                        response.t,
                        response.d,
                    );
                }

                maincoa.trigger("change");
                books.load("/admin/partials/books/gen.php");
                $("div.panel div.controls.input span form input[name=input]").val("");
                $("div.panel div.controls.transac span form input[name=trans]").val("");

                load();
            },
            error: function(xhr, status, error){    
                console.error("Error:", xhr);
            }
        });
    });

    $("div.panel div.controls.clr span").click( function(){
        $("div.panel div.controls.input span form input[name=input]").val("");
        $("div.panel div.controls.transac span form input[name=trans]").val("");
        $("div.panel div.controls.part textarea").val("");

        trans.trigger("input");
    });
});