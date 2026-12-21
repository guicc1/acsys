$( function(){

    $("div.page-title span:last-child").load("/admin/partials/datetime.php");

    setInterval( function(){
        $("div.page-title span:last-child").load("/admin/partials/datetime.php");
    }, 1000)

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

    var navLink = $("ul:first-child a#books");

    var toggle = $("div.drop-head span#toggle");

    var dropdown = $("div.dropdown");

    var branch = $("div.drop-body span.opt");
    var branchTitle = $("div.drop-body p");

    var summary = $("div.summary");
    var reminder = $("p#remind");

    var container = $("div.books-cont");

    let addID = 0;

    let urlParams = new URLSearchParams(window.location.search);
    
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

    $(document).on("click", "div.drop-head span#toggle", function(){

        let dropdown = $(this).closest(".dropdown");
        let branch = $("div.drop-body span.opt");
        let branchTitle = dropdown.find("div.drop-body p");
    
        dropdown.toggleClass("open");
    
        if (dropdown.hasClass("open")) {
            $("div.dropdown").removeClass("open");
            dropdown.addClass("open");
            branch.fadeIn(1);
            branchTitle.fadeIn(1);
        } else {
            $("div.dropdown").removeClass("open");
            branch.fadeOut(1);
            branchTitle.fadeOut(1);
        }

        setTimeout( function(){
            branch.hover( function(){
                $("span.add", this).fadeIn(50);
                $("span:first-child", this).animate({ "font-size": "0.8rem" }, 50);
            }, function(){
                if (!$(this).hasClass("active")) {
                    $("span.add", this).fadeOut(50);
                    $("span:first-child", this).animate({ "font-size": "0.9rem" }, 50);
                }
            });
        }, 0);
    
        branch.click(function(){
    
            addID = $(this).attr("id");
            busID = $(this).data("busid");

            branch.removeClass("active");
            $("span.add", branch).css("display", "none");
            $("span:first-child", branch).css("font-size", "0.9rem");
    
            $(this).addClass("active");
            $("span.add", this).css("display", "inline");
            $("span:first-child", this).css("font-size", "0.8rem");
    
            summary.css("display", "flex").hide().fadeIn(100);
            $("div#bkeeps", summary).css("overflow-y", "auto");
            reminder.fadeOut(0);

            $.ajax({
                url: "/admin/partials/books/info.php",
                type: "POST",
                data: {addID: addID, busID: busID},
                success: function (response) {
                    $("div.bus-info").html(response);
                    $("div.summary").fadeIn(100).css("display", "flex");
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                }
            });

            $.ajax({
                url: "/admin/books.php",
                type: "POST",
                data: {addID: addID},
                success: function (response) {
                    console.log(response);
                },
                error: function (xhr, status, error) {
                    console.error("Error:", error);
                }
            });
        });
    });

    if (urlParams.has('branch') && urlParams.get('branch') !== '') {
        $('div.books-cont').addClass('open');
    }

    $("div.controls.input input#input").on("input", function () {
        let value = $(this).val();

        value = value.replace(/[^0-9.]/g, "");

        let parts = value.split(".");
        if (parts.length > 2) {
            value = parts[0] + "." + parts.slice(1).join("");
        }

        let numberParts = value.split(".");
        numberParts[0] = numberParts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        $(this).val(numberParts.join("."));
    });

    $("div.controls.input input#input").on("keypress", function (e) {
        let char = String.fromCharCode(e.which);
        if (!/[0-9.]/.test(char)) {
            e.preventDefault();
        }
    });

    $(document).click(function (e) {
        var form = $("div.controls.part form");
        var span = $("div.controls.part span");
    
        if ($(e.target).closest(span).length) {
            form.fadeToggle(100);
        } 
        else if (!$(e.target).closest(form).length) {
            form.fadeOut(100);
        }
    });

    let url = new URL(window.location.href);
    let params = new URLSearchParams(url.search);

    let branche = params.get("branch");

    if (params.toString() !== `branch=${branche}`) {
        let newUrl = branche ? `books.php?branch=${branche}` : "books.php";
        window.history.replaceState(null, "", newUrl);
    }
    
});