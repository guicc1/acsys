$( function(){

    var navLink = $("ul:last-child a#profile");
    var navLink1 = $("ul:first-child a");
    var switcher = $("span.switcher");

    var cont = $("div.nav-cont");

    navLink.click( function(){

        var index = 2
        actives = index

        $("li", navLink).removeClass("active");
        $("li", navLink1).removeClass("active");
        $("li", this).addClass("active");

        $("li span", navLink).removeClass("active");
        $("li span", navLink1).removeClass("active");
        $("li span", this).addClass("active");

        switcher.css({ display: "none" });
    });

    navLink.click();

    setTimeout(function () {

        if(actives == 1 || actives == 0){
            $("div.navs").css("border-radius", "30px 30px");
        }else{
            $("div.navs").css("border-radius", "30px 30px");
        }
        
    }, 0);

    cont.hover( function(){
        cont.addClass("open");

        $("div.navs").css("border-radius", "30px 30px");

    }, function(){
        cont.removeClass("open");

        setTimeout(function () {
            $("div.navs").css("border-radius", "30px 30px");
        }, 0);
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const editButton = document.getElementById("admin-edit");
    const updateButton = document.getElementById("admin-update");
    const inputs = document.querySelectorAll(".adminprof-info input");
    const profileImage = document.getElementById("profileImage");
    const profileOverlay = document.querySelector(".add-profile-overlay");
    const fileInput = document.getElementById("admin-profile");

    let isEditing = false;

    // Initially hide the overlay and remove any text inside it
    profileOverlay.style.display = "none";
    profileOverlay.innerHTML = "";

    editButton.addEventListener("click", function () {
        inputs.forEach(input => input.removeAttribute("disabled"));
        editButton.style.display = "none";
        updateButton.style.display = "inline-block";

        // Show profile overlay with label when editing starts
        profileOverlay.style.display = "flex"; // Make it visible
        profileOverlay.style.opacity = "1";
        profileOverlay.style.cursor = "pointer";
        profileOverlay.classList.add("clickable");
        profileOverlay.innerHTML = "<span class='profile-label'>Change Profile</span>";

        isEditing = true;
    });

    updateButton.addEventListener("click", function (event) {
        let allFilled = true;
    
        inputs.forEach(input => {
            // Exclude the password field from validation
            if (input.name !== "admin-pword" && !input.value.trim()) {
                allFilled = false;
            }
        });
    
        if (!allFilled) {
            showRemind("Please fill all required fields before updating.");
            event.preventDefault();
        } else {
            // Hide overlay and reset state after updating
            profileOverlay.style.display = "none";
            profileOverlay.innerHTML = ""; // Remove label
            isEditing = false;
        }

        function showRemind(message) {
            $("div.remind span#message").html(message);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });
    // Open file input when clicking the overlay
    profileOverlay.addEventListener("click", function () {
        if (isEditing) {
            fileInput.click();
        }
    });

    // Display selected image
    fileInput.addEventListener("change", function () {
        const file = fileInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                profileImage.src = e.target.result; // Preview image
            };
            reader.readAsDataURL(file);
        }
    });
});