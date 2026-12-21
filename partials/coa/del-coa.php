<?php
    include("../conn.php");

    if(isset($_POST["row"])){
        $gencoa = json_decode($_POST["row"], true);

        $delmain = "DELETE FROM `main_coa` WHERE `id` = '$gencoa'";
        $mainres = mysqli_query($conn, $delmain);

        $delsub = "DELETE FROM `sub_coa` WHERE `acc_code` = '$gencoa'";
        $subres = mysqli_query($conn, $delsub);
    }

    if(isset($_POST["sub"])){
        $subcoa = $_POST["sub"];
        $client = $_SESSION["client"];

        $select = "SELECT * FROM `sub_coa` WHERE `id` = '$subcoa'";

        $result = mysqli_query($conn, $select);

        if($result){
            $row = mysqli_fetch_assoc($result);

            $drbal = $row["dr_bal"];
            $crbal = $row["cr_bal"];
            $subname = $row["sub_name"];
            $acccode = $row["acc_code"];
            $subcode = $row["sub_code"];
            $brcode = $row["brcode"];
            $busid = $row["busid"];

            $update = "UPDATE `main_coa` SET `dr_bal` = `dr_bal` - '$drbal', `cr_bal` = `cr_bal` - '$crbal' WHERE `acc_code` = '$acccode'";

            $result = mysqli_query($conn, $update);

            if($result){

                    $delete = "DELETE FROM `sub_coa` WHERE `id` = '$subcoa'";
                    
                    mysqli_query($conn, $delete);

                    $delete1 = "DELETE FROM `books` WHERE `gl_id` = '$acccode' AND `coa_id` = '$subcode' AND `client_id` = '$client' AND `brcode` = '$brcode' AND `bus_id` = '$busid'";

                    mysqli_query($conn, $delete1);

                    echo json_encode(["status" => "1", "message" => "Sub-account " . $subname . " has been deleted successfully", "type" => "4", "delay" => "1500"]);
                    
            }else{
                echo json_encode(["status" => "2", "message" => "An error occured. Please contact support immediately.", "type" => "3", "delay" => "1500"]);
            }
        }

        
    }
?>