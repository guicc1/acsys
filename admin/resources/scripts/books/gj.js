$( function(){

    var maincoa = $("div.panel div.controls.coa span select");
    var accInput = $("div.panel div.controls.coa span input[name=main_code]");

    var subcoa = $("div.panel div.controls.subcoa span");
    var cat = $("div.panel div.controls.cat span");

    maincoa.on("change", function(e, presel){

        var main_code = $("option:selected", maincoa).val();
        var main_cat = $("option:selected", maincoa).data("cat");

        accInput.val(main_code);

        $.ajax({
            url: "/admin/partials/books/subcoa.php",
            type: "POST",
            data: {main_code: accInput.val()},
            success: function(response){
                subcoa.html(response);

                if (presel) {
                    var subSelect = subcoa.find("select[name=subcoa]");
                    subSelect.val(presel);
                }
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



    $("div.books-table").on("click", "table.main-tab tr", function(){

        if (!$(this).data("id")) return;

        maincoa.trigger("change");

        // inputs
        var date = $("div.panel div.controls.date span form input[name=date]");
        var main = $("div.panel div.controls.coa span form select[name=coa]");
        var maincode = $("div.panel div.controls.coa span form input[name=main_code]");
        var sub = $("div.panel div.controls.subcoa span form select[name=subcoa]");
        var part = $("div.panel div.controls.part form textarea[name=pr]");
        
        // columns
        var first = $(this).find("td").eq(0).text().trim();
        var second = $(this).find("td").eq(1).text().trim();
        var third = $(this).find("td").eq(2).text().trim();

        console.log(first);

        var current = new Date(date.val());

        if (!isNaN(current)) {
            var newDate = `${current.getFullYear()}-${String(current.getMonth() + 1).padStart(2, "0")}-${String(first).padStart(2, "0")}`;
            date.val(newDate);
        } else {
            console.warn("Invalid current date input:", date.val());
        }

        if(second.includes(" - ")) {
            var parts = second.split(" - ").map(p => p.trim());
            main.val(parts[0]);
            maincode.val(parts[0]);
            sub.val(parts[1]);

            maincoa.trigger("change", [parts[1]]);
        }else{
            main.val(second.trim());
            maincode.val(second.trim());
            sub.val("");
        }

        part.val(third);

    });
});