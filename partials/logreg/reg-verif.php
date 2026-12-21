<?php

    include("../conn.php");

    $otp = $_SESSION["otp"];

    if(isset($_POST["otp"])){

        $input = $_POST["otp"];

        if(!empty($input)){

            if($input === $otp){
                echo json_encode(["s" => "success", "m" => "Email address verification successful", "t" => "4", "d" => 1500]);
            }else{
                echo json_encode(["s" => "failed", "m" => "You have entered an invalid or incorrect code. Please try again.", "t" => "3", "d" => 1500]);
            }
        }else{
            echo json_encode(["s" => "empty", "m" => "Input is empty!", "t" => "3", "d" => 2000]);
        }
    }

    if(isset($_POST["regform"])){

        function validatePass($password) {
            $pattern = '/^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\'":\\\\|,.<>\/?]).{8,}$/';
        
            if (preg_match($pattern, $password)) {
                return true;
            } else {
                return false;
            }
        }

        function ClientID() {
            return substr(strtoupper(bin2hex(random_bytes(4))), 0, 6);
        }

        $regform = json_decode($_POST["regform"], true);

        if(!empty($regform)){

            $last = $regform["last"];
            $first = $regform["first"];
            $middle = $regform["middle"];
            $suffix = $regform["suffix"];

            $email = $regform["email"];
            $cpass = $regform["cpass"];

            $hashed = hash("SHA256", $cpass);
            $clientid = ClientID();

            $select = "SELECT * FROM `accounts` WHERE `Email` = '$email'";

            $result = mysqli_query($conn, $select);

            if($result){
                if(mysqli_num_rows($result) > 0){
                    echo json_encode(["status" => "3", "m" => "This email has been registered already. Please login instead.", "t" => "2", "d" => 1500]);
                }else{
                    $insert = "INSERT INTO `accounts`(`ClientID`, `Firstname`, `Middlename`, `Lastname`, `Email`, `Password`, `suffix`) VALUES ('$clientid','$first','$middle','$last','$email','$hashed','$suffix')";

                    $result = mysqli_query($conn, $insert);
        
                    if($result){
                        echo json_encode(["status" => "1", "m" => "You have been registered successfully! Redirecting you to login...", "t" => "4", "d" => 1500]);
                    }else{
                        echo json_encode(["status" => "2", "m" => "An error occured. Please try again or contact support team.", "t" => "3", "d" => 2000]);
                    }

                    $_SESSION["info"] = [
                        "email" => $email,
                        "name" => $last . ", " . $first . " " . $suffix . " " . $middle,
                        "cid" => $clientid
                    ];
                }
            }
        }
    }

    if(isset($_POST["modal"])){
        if(!empty($_POST["modal"])){
            function ProfileID() {
                return substr(strtoupper(bin2hex(random_bytes(4))), 0, 7);
            }

            function BusinessID() {
                return substr(strtoupper(bin2hex(random_bytes(4))), 0, 8);
            }

            $modal = json_decode($_POST["modal"], true);

            $tin = $modal["tin"];
            $mobile = $modal["mobile"];
            $busname = $modal["bus-name"];
            $busadd = $modal["bus-add"];
            $brcode = $modal["br-code"];
            $buscat = $modal["bus-cat"];
            $bustin = $modal["br-tin"];
            $name = $_SESSION["info"]["name"];
            $cid = $_SESSION["info"]["cid"];
            $email = $_SESSION["info"]["email"];
            $profid = ProfileID();
            $busid = BusinessID();

            $insbus = "INSERT INTO `businessprofile`(`BusinessID`, `ClientID`, `BusinessName`, `BranchAddress`, `BranchCode`, `Category`, `BusinessTIN`) VALUES ('$busid','$cid','$busname','$busadd','$brcode','$buscat','$bustin')";

            mysqli_query($conn, $insbus);

            $insprof = "INSERT INTO `profile`(`CProfileID`, `ClientID`, `Email`, `TIN`, `Contact`, `clientpic`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]')";
        }
    }
?>