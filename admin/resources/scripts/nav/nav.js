// 
$( function(){
    var navLink = $("ul:first-child a"); 
    var switcher = $("span.switcher");
    var nav = $("ul:first-child");

    var cont = $("div.nav-cont");
    var page_title = $("div.page-title span");

    let actives = 0;

    navLink.click( function(){

        var currNav = $(this);
        var index = currNav.index();
        actives = index

        $("li", navLink).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", this).addClass("active");

        setTimeout(function () {
            var navHeight = currNav.position().top;

            switcher.animate({ top: (navHeight) + "px" }, 100);

                if(index == 1){
                    switcher.addClass("switch");
                    switcher.removeClass("switch1");
                }else{
                    switcher.removeClass("switch");
                    switcher.addClass("switch1");
                }
        }, 0);
    });

    // $(cont).hover( function(){
    //     $("div.navs ul li p").fadeIn(200);
    // }, function(){
    //     $("div.navs ul li p").fadeOut(10);
    // });

    cont.addClass("open");

    // $("div.navs").css("border-radius", "30px 30px");

    $("div.logo img").fadeOut(150, function(){
        $(this).attr("src", "assets/acsys-admin-w.png").fadeIn(1);
    });

    // page_title.css("display", "none");

    switcher.css("display", "none");

    $("div.navs ul li p").css("display", "block");


    // cont.hover( function(){
    //     cont.addClass("open");

    //     $("div.navs").css("border-radius", "30px 30px");

    //     $("div.logo img").fadeOut(150, function(){
    //         $(this).attr("src", "assets/acsys-admin-w.png").fadeIn(1);
    //     });

    //     page_title.fadeTo(1, 0);

    //     switcher.fadeTo(1, 0);

    // }, function(){
    //     cont.removeClass("open");

    //     $("div.logo img").fadeOut(1, function(){
    //         $(this).attr("src", "assets/acsys-white.png").fadeIn(300);
    //     });

    //     page_title.fadeTo(300, 1);

    //     switcher.delay(50).fadeTo(100, 1);

    //     setTimeout(function () {

    //         if(actives == 1 || actives == 0){
    //             $("div.navs").css("border-radius", "16px 5px 30px 30px");
    //         }else{
    //             $("div.navs").css("border-radius", "30px 30px");
    //         }
    //     }, 0);
    // });
});