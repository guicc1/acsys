$( function(){
    $("div.remind").fadeOut(1000);

    function msg(message, type){
        if(type === "1"){
            image = "/admin/assets/info.png";
            bgc = "#BBDEFB";
        }else if(type === "2"){
            image = "/admin/assets/reminder.png";
            bgc = "#FCF4D9";
        }

        $("div.remind span#message").html(message);
        $("div.remind span#icon").css({"background-image": "url("+ image + ")"});
        $("div.remind-tab").css({"background-color": bgc});
        $("div.remind").fadeIn(100).fadeOut(1000);
    }
});