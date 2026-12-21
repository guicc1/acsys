$( function(){
    var pic = $("div.mod-cont div.mod-left div.user label[for=pic]");
    var picpath = $("div.mod-cont div.mod-left div.user input[type=file]");

    picpath.on("change", function () {
        var file = this.files[0];
    
        if (file) {
            var reader = new FileReader();
    
            reader.onload = function (e) {
                imageDataUrl = e.target.result;
            };
    
            reader.readAsDataURL(file);
        }
    });

    pic.hover( function(){
        pic.find("span").stop(true, true).fadeIn(100);

    }, function(){
        pic.find("span").stop(true, true).fadeOut(100);

        pic.css({
            "background-image" : "url(" + imageDataUrl + ")",
            "background-size" : "10dvh"
        });

        pic.find("span").html("Change");
    });


    var modalform = $("form#reg-modal-form");

    modalform.on("input", "input[name=tin]", function(){
        let raw = $(this).val().replace(/\D/g, "");

        let parts = [];
        if (raw.length > 0) parts.push(raw.substring(0, 3));
        if (raw.length > 3) parts.push(raw.substring(3, 6));
        if (raw.length > 6) parts.push(raw.substring(6, 9));
        if (raw.length > 9) parts.push(raw.substring(9, 14));
    
        $(this).val(parts.join("-"));
    });

    modalform.on("input", "input[name=br-tin]", function(){
        let raw = $(this).val().replace(/\D/g, "");

        let parts = [];
        if (raw.length > 0) parts.push(raw.substring(0, 3));
        if (raw.length > 3) parts.push(raw.substring(3, 6));
        if (raw.length > 6) parts.push(raw.substring(6, 9));
        if (raw.length > 9) parts.push(raw.substring(9, 14));
    
        $(this).val(parts.join("-"));
    });
});