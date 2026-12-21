<?php
    include("../conn.php");

    clearstatcache();

    if(isset($_POST["data"])){
        $data = json_decode($_POST["data"], true);

        $clientid = $_SESSION["ClientID"];
        $busid = $_SESSION["branch"];
        $brcode = $_SESSION["brCode"];

        if(!empty($data)){

            $date = $data["date"];
            $cust = $data["cust"];
            $tname = $data["tname"];
            $addr = $data["add"];
            $ref = $data["ref"];
            $tax = $data["tax"];
            $receive = $data["receive"];
            $sales = $data["sales"];
            $output = $data["output"];

            if($cust === "" || $cust === NULL){
                echo json_encode(["empty" => "true", "m" => "Enter any name on Customer Name field.", "t" => "2", "d" => 1000]);
                exit;
            }else if(($receive === "0.00" || $receive === NULL) || ($sales === "0.00" || $sales === NULL) && ($output === "0.00" || $output === NULL)){
                echo json_encode(["empty" => "true", "m" => "<b> Account Receivable </b> or <b> Sales </b> must have a value to proceed.", "t" => "2", "d" => 1000]);
                exit;
            }else{

                $insert = "INSERT INTO `sales`(`client_id`, `bus_id`, `brcode`, `date`, `cust`, `trans`, `addr`, `ref`, `taxid`, `receive`, `sales`, `output`) VALUES ('$clientid','$busid','$brcode','$date','$cust','$tname','$addr','$ref','$tax','$receive','$sales','$output')";

                $result = mysqli_query($conn, $insert);

                if($result){

                    $selar = "SELECT `sub_code` FROM `sub_coa` WHERE `acc_code` = '102' AND `client_id` = '$clientid' AND `brcode` = '$brcode' AND `busid` = '$busid' LIMIT 1";

                    $selout = "SELECT `sub_code` FROM `sub_coa` WHERE `acc_code` = '205' AND `client_id` = '$clientid' AND `brcode` = '$brcode' AND `busid` = '$busid' LIMIT 1";

                    $selsales = "SELECT `sub_code` FROM `sub_coa` WHERE `acc_code` = '401' AND `client_id` = '$clientid' AND `brcode` = '$brcode' AND `busid` = '$busid' LIMIT 1";

                    $resar = mysqli_query($conn, $selar);
                    $ressal = mysqli_query($conn, $selsales);
                    $resout = mysqli_query($conn, $selout);

                    if($resar){
                        if(mysqli_num_rows($resar) > 0){
                            $row = mysqli_fetch_assoc($resar);

                            if($row["sub_code"] !== NULL || !empty($row["sub_code"])){
                                $code = $row["sub_code"] + 1;
                            }else{
                                $code = 100;
                            }
                        }else{
                            $code = 100;
                        }

                        $insar = "INSERT INTO `sub_coa`(`client_id`, `brcode`, `busid`, `acc_code`, `sub_code`, `sub_name`, `sub_cat`, `dr_bal`, `cr_bal`) VALUES ('$clientid','$brcode','$busid','102','$code','$tname','1','$receive','0.00')";

                        mysqli_query($conn, $insar);
                    }
                    
                    if($ressal){
                        if(mysqli_num_rows($ressal) > 0){
                            $row = mysqli_fetch_assoc($ressal);

                            if($row["sub_code"] !== NULL || !empty($row["sub_code"])){
                                $code = $row["sub_code"] + 1;
                            }else{
                                $code = 100;
                            }
                        }else{
                            $code = 100;
                        }

                        $inssal = "INSERT INTO `sub_coa`(`client_id`, `brcode`, `busid`, `acc_code`, `sub_code`, `sub_name`, `sub_cat`, `dr_bal`, `cr_bal`) VALUES ('$clientid','$brcode','$busid','401','$code','$tname','5','$sales','0.00')";

                        mysqli_query($conn, $inssal);
                    }

                    if($resout){
                        if(mysqli_num_rows($resout) > 0){
                            $row = mysqli_fetch_assoc($resout);

                            if($row["sub_code"] !== NULL || !empty($row["sub_code"])){
                                $code = $row["sub_code"] + 1;
                            }else{
                                $code = 100;
                            }
                        }else{
                            $code = 100;
                        }

                        $insout = "INSERT INTO `sub_coa`(`client_id`, `brcode`, `busid`, `acc_code`, `sub_code`, `sub_name`, `sub_cat`, `dr_bal`, `cr_bal`) VALUES ('$clientid','$brcode','$busid','205','$code','$tname','3','0.00','$output')";

                        mysqli_query($conn, $insout);
                    }

                    echo json_encode(["action" => "insert", "m" => "New Transaction: $tname has been added successfully!", "t" => "4", "d" => 1000]);
                }else{
                    echo json_encode(["action" => "error", "m" => "An error occured while inserting <b> $tname </b>", "t" => "3", "d" => 1000]);
                }
            }
        }
    }
?>