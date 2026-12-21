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

    let win;

    var drcr = $("div.panel div.controls.toggle span:last-child div.toggle");

    var books = $("div.books-table");

    let entry = 1;

    let url = new URL(window.location.href);
    let params = new URLSearchParams(url.search);
    let branch = params.get("branch");

    var bookmenu = $("div.books-menu div.menu div ul a");

    let date = $("div.trans form input[name=date]");
    
    let today = new Date();

    date.val(today.toISOString().split("T")[0]);

    // bookmenu.click( function(){
    //     var id = $(this).attr("id");

    //     win = id;
        
    //     if(id === "sales"){

    //         $.ajax({
    //             url: "/admin/partials/books/sales.php",
    //             type: "POST",
    //             data: {branch, menu: JSON.stringify(id)},
    //             success: function(response){
    //                 books.html(response);
    //                 load();
    //             },
    //             error: function(xhr, status, error){
    //                 console.error("Error:", error);
    //             }
    //         });
    //     }
    // });

    function load(){
        let selectedDate = date.val(); 
        let newMonthName = getMonthName(selectedDate); 
    
        setTimeout( function(){
            $("div.table table.header td:last-child span#month").html(newMonthName);
        }, 300);
    };

    function getMonthName(dateString) {
        let dateObj = new Date(dateString);
        return dateObj.toLocaleString("en-US", { month: "long" });
    }

    $(document).ready( function(){
        if(win === "sales"){
            
            date.on("input", function(){
                let selectedDate = $(this).val(); 
                let newMonthName = getMonthName(selectedDate); 
                
                setTimeout(function(){
                    $("div.table table.header td:last-child span#month").html(newMonthName);
                }, 300);
            });
    
            load();
    
            $("div.trans span#add").click( function(e){
                e.preventDefault();

                var begBalField = $("div.trans input.numbers#receive");
                var begBalField1 = $("div.trans input.numbers#sales");
                var begBalField2 = $("div.trans input.numbers#output");

                var begBalValue = parseFloat(begBalField.val().replace(/,/g, "")) || 0;
                var begBalValue1 = parseFloat(begBalField1.val().replace(/,/g, "")) || 0;
                var begBalValue2 = parseFloat(begBalField2.val().replace(/,/g, "")) || 0;

                begBalField.val(begBalValue.toFixed(2));
                begBalField1.val(begBalValue1.toFixed(2));
                begBalField2.val(begBalValue2.toFixed(2));

                var data = $("form.sales").serializeArray();
                var formData = {};
                $.each(data, function (index, field) {
                    formData[field.name] = field.value;
                });

                $.ajax({
                    url: "/admin/partials/books/ins-sales.php",
                    type: "POST",
                    dataType: "json",
                    data: {data: JSON.stringify(formData)},
                    success: function (response) {
                        if(response.action === "insert"){
                            msg(
                                response.m,
                                response.t,
                                response.d
                            )
                        }else{
                            msg(
                                response.m,
                                response.t,
                                response.d
                            )
                        }

                        // books.html(response);
                        books.load("/admin/partials/books/sales.php");
                        $("div.trans form.sales")[0].reset();
                        load();
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            });

            begbal();

            function begbal(){
                var inputField = $("div.trans input.numbers");

                function formatNumber(value) {
                    value = value.replace(/[^0-9.]/g, "");
                    let parts = value.split(".");

                    if (parts.length > 2) {
                        value = parts[0] + "." + parts.slice(1).join("");
                    }

                    let num = parseFloat(value.replace(/,/g, "")) || 0;
                    return num.toLocaleString("en-US", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }

                function begbal(value) {
                    value = value.replace(/[^0-9]/g, "");
                    let num = parseFloat(value) || 0;
                    return num.toString();
                }

                inputField.on("input", function (e) {
                    let $this = $(this);
                    let raw = $this.val().replace(/,/g, "");
                    let numericValue = raw.replace(/[^0-9]/g, "");

                    if (numericValue === "") {
                        $this.val("0.00");
                        return;
                    }

                    let formattedValue = (parseFloat(numericValue) / 100).toFixed(2);
                    let formatted = formatNumber(formattedValue);

                    let input = this;
                    let selectionStart = input.selectionStart;
                    let oldLength = input.value.length;

                    $this.val(formatted);

                    let newLength = formatted.length;
                    let diff = newLength - oldLength;

                    input.setSelectionRange(selectionStart + diff, selectionStart + diff);
                });

                inputField.on("blur", function () {
                    if ($(this).val().trim() === "") {
                        $(this).val("0.00");
                    }
                });

                inputField.val("0.00");
            }

            $("input[name=ref]").on("input", function(){
                this.value = this.value.replace(/[^0-9]/g, "");
            });

            $("input[name=tax]").on("input", function(){
                let value = $(this).val().replace(/[^0-9]/g, "");

                if (value.length > 15) {
                    value = value.slice(0, 15)
                };

                let formatted = value;

                if (value.length > 8) {
                    formatted = value.slice(0, 4) + "-" + value.slice(4, 8) + "-" + value.slice(8);
                } else if (value.length > 4) {
                    formatted = value.slice(0, 4) + "-" + value.slice(4);
                }

                $(this).val(formatted);
            });

            $("input[name=cust]").on("input", function(){
                var tname = $("input[name=tname]");

                let fullName = $(this).val().trim();
                let firstName = fullName.split(' ')[0];
                if (firstName !== "") {
                    tname.val('AR_' + firstName);
                } else {
                    tname.val('');
                }
            });

            $("div.books-table").on("click", "span.del-sal img", function(e){

                var id = $(this).data("id")

                $.ajax({
                    url: "/admin/partials/books/del-sales.php",
                    type: "POST",
                    dataType: "json",
                    data: {data: id},
                    success: function (response) {
                        if(response.action === "delete"){
                            msg(
                                response.m,
                                response.t,
                                response.d
                            )
                        }else{
                            msg(
                                response.m,
                                response.t,
                                response.d
                            )
                        }

                        // books.html(response);
                        books.load("/admin/partials/books/sales.php");
                        $("div.trans form.sales")[0].reset();
                        load();
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            });

        }
    });

    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
});