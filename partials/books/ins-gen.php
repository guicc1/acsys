<?php
    include("../conn.php");

    clearstatcache();

    if(isset($_POST["data"])){
        $data = json_decode($_POST["data"], true);

        if(!empty($data)){

            $coaid = $data["sub_code"];
            $clientid = $_SESSION["ClientID"];
            $busid = $_SESSION["branch"];
            $brcode = $_SESSION["brCode"];
            $bookdate = $data["date"];
            $glid = $data["acc_code"];
            $slid = $data["sub_code"];
            $custom = $data["custom"];
            $cuscode = $data["cus_code"];
            $input = $data["input"];
            $part = $data["part"];
            $entry = $data["entries"];

            $select = "SELECT * FROM `books` WHERE `gl_id` = '$glid' AND `book_date` = '$bookdate' AND `client_id` = '$clientid' AND `coa_id` = '$coaid' AND `bus_id` = '$busid' AND `brcode` = '$brcode'";

            $result = mysqli_query($conn, $select);

            if($result){
                if(mysqli_num_rows($result) > 0){
                    $row = mysqli_fetch_assoc($result);

                    if($entry === "1"){
                        $dr = $input;
                        $cr = 0;

                        $drm = $input;
                        $crm = 0;
                    }else{
                        $dr = 0;
                        $cr = $input;

                        $drm = 0;
                        $crm = $input;
                    }

                    $id = $row["id"];

                    $update = "UPDATE `books` SET `part` = '$part', `dr_bal` = `dr_bal` + '$dr', `cr_bal` = `cr_bal` + '$cr', `edited` = CURDATE() WHERE `id` = '$id'";

                    mysqli_query($conn, $update);

                    $update1 = "UPDATE `sub_coa` 
                                SET 
                                `dr_bal` = `dr_bal` + $dr, 
                                `cr_bal` = `cr_bal` + $cr 
                                WHERE `acc_code` = '$glid' AND `sub_code` = '$coaid' AND `client_id` = '$clientid' AND `busid` = '$busid' AND `brcode` = '$brcode'";

                    mysqli_query($conn, $update1);

                    $updmain = "UPDATE `main_coa` SET 
                                `dr_bal` = `dr_bal` + $drm, 
                                `cr_bal` = `cr_bal` + $crm 
                                WHERE `client_id` = '$clientid' 
                                AND `acc_code` = '$glid'";

                    mysqli_query($conn, $updmain);

                    if($result){
                        echo json_encode(["action" => "update", "m" => "$glid - $slid has been updated.", "t" => "4", "d" => 1000]);
                    }else{
                        echo json_encode(["action" => "failed", "m" => "An error occured when updating the transaction. Please contact support team for assistance.", "t" => "1", "d" => 1000]);
                    }
                }else{

                    if($entry === "1"){
                        $dr = $input;
                        $cr = 0.00;
                    }else{
                        $dr = 0.00;
                        $cr = $input;
                    }

                    $select = "SELECT `coa_id` FROM `books` WHERE `sl_id` = '$slid' AND `gl_id` = '$glid' AND `client_id` = '$clientid' AND `bus_id` = '$busid' AND `brcode` = '$brcode' LIMIT 1";

                    $result = mysqli_query($conn, $select);
                    
                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            $row = mysqli_fetch_assoc($result);

                            $code = $row["coa_id"];
                        }else{
                            
                            $select = "SELECT MAX(`coa_id`) AS `latest` FROM `books` WHERE `gl_id` = '$glid' AND `client_id` = '$clientid' AND `bus_id` = '$busid' AND `brcode` = '$brcode'";

                            $result = mysqli_query($conn, $select);

                            if($result){
                                $row = mysqli_fetch_assoc($result);

                                if($row["latest"] !== null){
                                    $code = $row["latest"] + 1;
                                }else{
                                    $code = 100;
                                }
                            }                            
                        }
                    }

                    $insert = "INSERT INTO `books`(`coa_id`, `client_id`, `bus_id`, `brcode`, `book_date`, `part`, `gl_id`, `sl_id`, `dr_bal`, `cr_bal`, `status`, `edited`) VALUES ('$code','$clientid','$busid','$brcode','$bookdate','$part','$glid','$code','$dr','$cr','1', NOW())";

                    $result1 = mysqli_query($conn, $insert);

                    $check = "SELECT * FROM `sub_coa` WHERE `acc_code` = '$glid' AND `sub_code` = '$code' AND `client_id` = '$clientid' AND `brcode` = '$brcode' AND `busid` = '$busid'";

                    $checkres = mysqli_query($conn, $check);

                    if($checkres){
                        if(mysqli_num_rows($checkres) > 0){
                            $row = mysqli_fetch_assoc($checkres);

                            $curr = $row["id"];

                            $update1 = "UPDATE `sub_coa` 
                                        SET 
                                        `dr_bal` = `dr_bal` + $dr, 
                                        `cr_bal` = `cr_bal` + $cr 
                                        WHERE `id` = '$curr'";

                            mysqli_query($conn, $update1);

                        }else{
                            $inssub = "INSERT INTO `sub_coa` (`client_id`, `brcode`, `busid`, `acc_code`, `sub_code`, `sub_name`, `sub_cat`, `dr_bal`, cr_bal) VALUES ('$clientid', '$brcode', '$busid', '$glid', '$code', '$custom', '$cuscode', '$dr', '$cr')";

                            mysqli_query($conn, $inssub);
                        }

                        $updmain = "UPDATE `main_coa` SET 
                                    `dr_bal` = `dr_bal` + $dr, 
                                    `cr_bal` = `cr_bal` + $cr 
                                    WHERE `client_id` = '$clientid' 
                                    AND `acc_code` = '$glid'";

                        mysqli_query($conn, $updmain);
                    }

                    if($result1){
                        echo json_encode(["action" => "insert", "m" => "New Transaction: $glid - $code.", "t" => "4", "d" => 1000]);
                    }else{
                        echo json_encode(["action" => "failed", "m" => "An error occured when updating the transaction. Please contact support team for assistance.", "t" => "3", "d" => 1000]);
                    }
                }
            }
        }
    }
?>