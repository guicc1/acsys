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

    $("div.page-title span:last-child").load("/admin/partials/datetime.php");

    setInterval( function(){
        $("div.page-title span:last-child").load("/admin/partials/datetime.php");
    }, 1000)
});