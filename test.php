<!--  -->
<?php
    session_start();

    if(isset($_POST["accept"])){
        echo $_SESSION["alpha"] = json_decode($_POST["accept"], true);
    }
?>