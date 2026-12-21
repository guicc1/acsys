<?php
    include(__DIR__ . "/../conn.php");

    clearstatcache();

    if(isset($_SESSION["drtot"]) && isset($_SESSION["crtot"])){

        $drtot = $_SESSION["drtot"];
        $crtot = $_SESSION["crtot"];

        echo json_encode(["drtot" => $drtot, "crtot" => $crtot]);
        exit;
    }else{
        $drtot = "0.00";
        $crtot = "0.00";

        echo json_encode(["drtot" => $drtot, "crtot" => $crtot]);
        exit;
    }
?>