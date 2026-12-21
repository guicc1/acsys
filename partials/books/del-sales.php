<?php
    include("../conn.php");

    clearstatcache();

    if(isset($_POST["data"])){

        $clientid = $_SESSION["ClientID"];
        $busid = $_SESSION["branch"];
        $brcode = $_SESSION["brCode"];

        if(!empty($data)){

            $id = $_POST["data"];

            if($id === "" || $id === NULL){
                echo json_encode(["empty" => "true", "m" => "Nothing to delete here.", "t" => "3", "d" => 1000]);
                exit;
            }else{

                $insert = "SELECT * FROM `sales` WHERE `id` = '$id'";

                $result = mysqli_query($conn, $insert);

                if($result){

                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);

                        // DELETE sa sales table, sub_coa table magdeduct dapat, and main_coa magdeduct dapat
                    }

                    echo json_encode(["action" => "insert", "m" => "New Transaction: $tname has been added successfully!", "t" => "4", "d" => 1000]);
                }else{
                    echo json_encode(["action" => "error", "m" => "An error occured while inserting <b> $tname </b>", "t" => "3", "d" => 1000]);
                }
            }
        }
    }
?>