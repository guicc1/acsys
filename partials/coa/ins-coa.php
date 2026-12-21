<?php
    include("../conn.php");

    if(isset($_POST["gencoa"])){
        $gencoa = json_decode($_POST["gencoa"], true);

        if(!empty($gencoa["code"]) && !empty($gencoa["name"])){
            $code =  $gencoa["code"];
            $cat =  $gencoa["cat"];
            $name =  $gencoa["name"];
            $client =  $_SESSION["client"];


            $select = "SELECT `acc_code` FROM `main_coa` WHERE `acc_code` = '$code' AND `client_id` = '$client'";

            $selres = mysqli_query($conn, $select);

            if($selres){
                if(mysqli_num_rows($selres) > 0){
                    $update = "UPDATE `main_coa` SET `acc_code`='$code', `acc_name`='$name', `cat`='$cat' WHERE `acc_code` = '$code' AND `client_id` = '$client'";

                    $result = mysqli_query($conn, $update);

                    echo json_encode(["update" => "true", "m" => "General Account has been updated successfully!", "t" => "4", "d" => 1500]);
                    exit;
                }else{
                    echo json_encode(["update" => "false", "m" => "An error has occured. Please contact support team immediately.", "t" => "3", "d" => 1500]);
                    exit;
                }
            }
        }else{
            echo json_encode(["update" => "false", "m" => "You have submitted an empty inputs. Please make sure you provided complete details.", "t" => "3", "d" => 1500]);
            exit;
        }
    }

    if(isset($_POST["add"])){
        $gencoa = json_decode($_POST["add"], true);

        if(!empty($gencoa["code"]) && !empty($gencoa["name"]) && !empty($gencoa["selected"]) && !empty($gencoa["client"])){
            $selected =  $gencoa["selected"];
            $code =  $gencoa["code"];
            $name = mysqli_real_escape_string($conn, $gencoa["name"]);
            $dr =  0.00;
            $cr =  0.00;
            $client =  $_SESSION["client"];

            $select = "SELECT `acc_code` FROM `main_coa` WHERE `acc_code` = '$code' AND `client_id` = '$client'";

            $selres = mysqli_query($conn, $select);

            if($selres){
                if(mysqli_num_rows($selres) > 0){
                    echo json_encode(["status" => "false", "m" => "This account is existing already. Please check General Accounts table.", "t" => "2", "d" => "1500"]);
                }else{
                    $insert = "INSERT INTO `main_coa`(`client_id`, `acc_code`, `acc_name`, `cat`, `dr_bal`, `cr_bal`) VALUES ('$client','$code','$name','$selected','$dr','$cr')";

                    $result = mysqli_query($conn, $insert);

                    echo json_encode(["status" => "true", "m" => "Account: $code - $name has been added successfully!", "t" => "4", "d" => "1500"]);
                }
            }
        }
    }
?>