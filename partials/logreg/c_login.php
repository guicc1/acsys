<?php
session_start();
include "../../partials/conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../phpmailer/src/Exception.php';
require '../../phpmailer/src/PHPMailer.php';  
require '../../phpmailer/src/SMTP.php';


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "client_resend_otp") {
    
    if (!isset($_SESSION["otp_email"])) { // Ensure the email is stored from the login process
        echo json_encode(["status" => "error", "message" => "No email associated with OTP."]);
        exit();
    }

    $logemail = $_SESSION["otp_email"]; // Retrieve the stored email
    $otp = rand(100000, 999999); // Generate new OTP

    $_SESSION["otp"] = $otp; // Update OTP in session

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'Place your host mail here';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->Username = 'Place your user mail here';
        $mail->Password = 'Place your mail pass here'; // Use App Password

        $mail->setFrom('Place your user mail here', 'Acsys');
        $mail->addAddress($logemail);

        $mail->isHTML(true);
        $mail->Subject = "New OTP - Acsys";
        $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 8px; }
                .header { background-color: #5a8f5a; color: #fff; padding: 10px; text-align: center; border-radius: 8px; }
                .otp { font-size: 24px; font-weight: bold; color: #5a8f5a; }
                .footer { margin-top: 20px; text-align: center; font-size: 12px; color: #888; }
                .footer a { color: #5a8f5a; text-decoration: none; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Acsys</h2>
                </div>
                <p>Dear User,</p>
                <p>Your new OTP for login verification is:</p>
                <div style='text-align: center;'>
                    <p class='otp'>$otp</p>
                </div>
                <p>If you did not request this, ignore this email.</p>
                <div class='footer'>
                    <p>For support, contact <a href='mailto:Place your email here'>Place your email here</a>.</p>
                    <p>© 2025 Acsys</p>
                </div>
            </div>
        </body>
        </html>";

        if ($mail->send()) {
            echo json_encode(["status" => "success", "message" => "New OTP sent successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to send new OTP."]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Mailer error: " . $mail->ErrorInfo]);
    }
    exit();
}

if (isset($_POST['user_login_email']) && isset($_POST['user_login_password'])) {
    function validate($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $logemail = validate($_POST['user_login_email']);
    $logpass = validate($_POST['user_login_password']);

    $supid = "Add some hashed value here"; // Replace with your actual hashed value
    $supkey = "Add some hashed value here"; // Replace with your actual hashed value
    $suprole = "1";

    $supidhash = hash("sha256", $logemail);
    $supkeyhash = hash("sha256", $logpass);

    if (empty($logemail) || empty($logpass)) {
        echo json_encode(["status" => "error", "message" => "Email and Password are required."]);
        exit();
    
    }else{
        if($supidhash === $supid && $supkeyhash === $supkey){

            $_SESSION["temp"] = $logemail;
            $_SESSION["user_role"] = $suprole;

            echo json_encode(["status" => "supadmin", "url" => "/admin/dash.php"]);
            exit();
        }else{

            $sql = "SELECT * FROM accounts WHERE Email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $logemail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if ($row['status'] == 'Locked') {
                    sendLockNotification($logemail);
                    echo json_encode(["status" => "error", "message" => "Your account has been locked. Check your email for more info."]);
                    exit();
                }

                if ($row['user_role'] !== 2) {
                    echo json_encode(["status" => "error", "message" => "Access Denied. Only Clients and Bookkeeper can login."]);
                    exit();
                }

                if ($supkeyhash === $row['Password']) {
                    $attempts = $row['Attempts'] + 1;
                    if ($attempts >= 3) {
                        $sql = "UPDATE accounts SET status = 'Locked' WHERE Email = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("s", $logemail);
                        $stmt->execute();
                        echo json_encode(["status" => "error", "message" => "Account is locked due to multiple failed login attempts."]);
                    } else {
                        $sql = "UPDATE accounts SET Attempts = ? WHERE Email = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("is", $attempts, $logemail);
                        $stmt->execute();
                        echo json_encode(["status" => "error", "message" => "Incorrect Email or Password. Attempt $attempts of 3."]);
                    }
                    exit();
                }

                $sql = "UPDATE accounts SET Attempts = 0 WHERE Email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $logemail);
                $stmt->execute();

                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_email'] = $logemail;
                $_SESSION['user_role'] = "2";

                sendOTPEmail($logemail, $otp);

                echo json_encode(["status" => "otp_sent", "user_role" => "2", "email" => $logemail]);
                exit();
            }else{

                $sql = "SELECT * FROM bkeeper WHERE Bkeepemail = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $logemail);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    if ($row['BkpStat'] == 'Locked') {
                        sendLockNotification($logemail);
                        echo json_encode(["status" => "error", "message" => "Your account has been locked. Check your email for more info."]);
                        exit();
                    }
                
                    if ($row['Bkrole'] !== '3') {
                        echo json_encode(["status" => "error", "message" => "Access Denied. Only Clients and Bookkeeper can login."]);
                        exit();
                    }


                    if (!password_verify($logpass, $row['Bkeeppass'])) {
                        $attempts = $row['battempts'] + 1;
                        if ($attempts >= 3) {
                            $sql = "UPDATE bkeeper SET BkpStat = 'Locked' WHERE Bkeepemail = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $logemail);
                            $stmt->execute();
                            echo json_encode(["status" => "error", "message" => "Account is locked due to multiple failed login attempts."]);
                        } else {
                            $sql = "UPDATE bkeeper SET battempts = ? WHERE Bkeepemail = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("is", $attempts, $logemail);
                            $stmt->execute();
                            echo json_encode(["status" => "error", "message" => "Incorrect Email or Password. Attempt $attempts of 3."]);
                        }
                        exit();
                    }

                    $sql = "UPDATE bkeeper SET battempts = 0 WHERE Bkeepemail = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $logemail);
                    $stmt->execute();

                    $otp = rand(100000, 999999);
                    $_SESSION['otp'] = $otp;
                    $_SESSION['otp_email'] = $logemail;
                    $_SESSION['user_role'] = "3";

                    sendOTPEmail($logemail, $otp);

                    echo json_encode(["status" => "otp_sent", "user_role" => "3", "email" => $logemail]);
                    exit();
                }

                echo json_encode(["status" => "error", "message" => "Incorrect Email or Password."]);
                exit();
            }
        }
    }

    //  end
}

function sendOTPEmail($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'Place your host mail here';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->Username = 'Place your user mail here';
        $mail->Password = 'Place your mail pass here'; 

        $mail->setFrom('Place your user mail here', 'Acsys');
        $mail->From = "Place your user mail here";
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Account Login Verification - Acsys";
            $mail->Body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 8px; }
                    .header { background-color: #5a8f5a; color: #fff; padding: 10px; text-align: center; border-radius: 8px; }
                    .otp { font-size: 24px; font-weight: bold; color: #5a8f5a; }
                    .footer { margin-top: 20px; text-align: center; font-size: 12px; color: #888; }
                    .footer a { color: #5a8f5a; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Welcome to Acsys</h2>
                    </div>
                    <p>Dear Valued User,</p>
                    <p>We received a request to verify your login for your account with <strong>Acsys</strong>.</p>
                    <p>Please use the following One-Time Password (OTP) to complete your login process:</p>
                    <div style='text-align: center;'>
                        <p class='otp'>$otp</p>
                    </div>
                    <p>If you did not request this login verification, please disregard this message.</p>
                    <p>Thank you for choosing <strong>Acsys</strong>.</p>
                    <div class='footer'>
                        <p>For support, contact us at <a href='mailto:Place your email here'>Place your email here</a>.</p>
                        <p>© 2025 Acsys | All Rights Reserved</p>
                    </div>
                </div>
            </body>
            </html>
            ";       

        $mail->send();
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Mailer error: " . $mail->ErrorInfo]);
        exit();
    }
}

function sendLockNotification($email) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'Place your host mail here';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->Username = 'Place your user mail here';
        $mail->Password = 'Place your mail pass here';

        $mail->setFrom('Place your user mail here', 'Acsys');
        $mail->From = "Place your user mail here";
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Account Locked - Acsys";
                    $mail->Body = "
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 8px; }
                            .header { background-color: #d9534f; color: #fff; padding: 10px; text-align: center; border-radius: 8px; }
                            .footer { margin-top: 20px; text-align: center; font-size: 12px; color: #888; }
                            .footer a { color: #d9534f; text-decoration: none; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h2>Account Locked</h2>
                            </div>
                            <p>Dear User,</p>
                            <p>Your account has been locked due to 3 failed login attempts.</p>
                            <p>Please contact our support team at <a href='mailto:Place your email here'>Place your email here</a> to unlock your account.</p>
                            <div class='footer'>
                                <p>© 2025 Acsys | All Rights Reserved</p>
                            </div>
                        </div>
                    </body>
                    </html>
                    ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Mailer error: " . $mail->ErrorInfo);
    }
}

// ✅ Step 4: Verify OTP
if (isset($_POST["otp_code"]) && isset($_POST["user_role"])) {
    if (!isset($_SESSION['otp'])) {
        echo json_encode(["status" => "error", "message" => "No OTP found. Please request a new OTP."]);
        exit();
    }

    $otp_code = trim($_POST["otp_code"]);
    $stored_otp = $_SESSION['otp'];

    if ($stored_otp != $otp_code) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP code"]);
        exit();
    }

    unset($_SESSION['otp']); // Remove OTP after verification
    $verified_email = $_SESSION['otp_email'];
    $_SESSION['verified_email'] = $verified_email; // Store verified email

    // ✅ Verify user role and store session data
    if ($_POST["user_role"] === "2") {
        $_SESSION['user_role'] = "2";

        $sql = "SELECT * FROM accounts WHERE Email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $verified_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $_SESSION['ClientID'] = $row['ClientID'];
            $_SESSION['Firstname'] = $row['Firstname'];
            $_SESSION['Middlename'] = $row['Middlename'];
            $_SESSION['Lastname'] = $row['Lastname'];
            $_SESSION['Email'] = $row['Email'];

            echo json_encode(["status" => "success", "message" => "Client login successful"]);
            exit();
        }
    } elseif ($_POST["user_role"] === "3") {
        $_SESSION['user_role'] = "3";

        $sql = "SELECT * FROM bkeeper WHERE Bkeepemail = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $verified_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $_SESSION['BkeeperID'] = $row['BkeeperID'];
            $_SESSION['BusinessID'] = $row['BusinessID'];
            $_SESSION['ClientID'] = $row['ClientID'];
            $_SESSION['Bkeepname'] = $row['Bkeepname'];
            $_SESSION['Bkeepemail'] = $row['Bkeepemail'];
            $_SESSION['BkpStat'] = $row['BkpStat'];
            $_SESSION['bprofpic'] = $row['bprofpic'];

            echo json_encode(["status" => "success", "message" => "Bookkeeper login successful"]);
            exit();
        }
    }

    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit();
}
?>