<?php
session_start(); 

include "../../../partials/conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../phpmailer/src/Exception.php';
require '../../phpmailer/src/PHPMailer.php';  
require '../../phpmailer/src/SMTP.php';

// For admin login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"]) && $_POST["action"] === "resend_otp") {
    
    if (!isset($_SESSION["otp_email"])) {
        echo json_encode(["status" => "error", "message" => "No email associated with OTP."]);
        exit();
    }

    $logemail = $_SESSION["otp_email"]; // Get the stored email
    $otp = rand(100000, 999999); // Generate new OTP

    $_SESSION["otp"] = $otp; // Update OTP in session

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = 'mail.portfolio';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->Username = 'Place your user mail here';
        $mail->Password = 'Place your mail pass here';

        $mail->setFrom('Place your user mail here', 'Acsys');
        $mail->From = "support@glenn-portfolio.x10.mx";
        $mail->addAddress($logemail);

        $mail->isHTML(true);
        $mail->Subject = "Accounts Creation Verification - Acsys";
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
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Mailer error: " . $mail->ErrorInfo]);
    }
    exit();
}

if (isset($_POST['login_email']) && isset($_POST['login_password'])) {
    function validate($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $logemail = validate($_POST['login_email']);
    $logpass = validate($_POST['login_password']);

    // superadmin user start - 
    $supid = "Add some hashed value here"; // Replace with your actual hashed value
    $supkey = "Add some hashed value here"; // Replace with your actual hashed value
    $suprole = "1";

    $supidhash = hash("sha256", $logemail);
    $supkeyhash = hash("sha256", $logpass);

    // superadmin user end - 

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
            // Check if account exists and retrieve login attempts
            $sql = "SELECT * FROM accounts WHERE Email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $logemail);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                // 🔴 Check if the user is locked
                if ($row['status'] === 'Locked') {
                    echo json_encode(["status" => "error", "message" => "Your account is locked due to multiple failed login attempts. Please contact support."]);
                    exit();
                }

                // 🔴 Check if the user is an Admin
                if ($row['user_role'] !== '1') {
                    echo json_encode(["status" => "error", "message" => "Access Denied. Only Admins can login."]);
                    exit();
                }

                // 🔴 Check if the password is correct
                if (!password_verify($logpass, $row['Password'])) {
                    // Increment login attempts
                    $attempts = $row['Attempts'] + 1;

                    if ($attempts >= 3) {
                        // Lock the account if 3 failed attempts are reached
                        $updateSql = "UPDATE accounts SET status = 'Locked' WHERE Email = ?";
                        $stmt = $conn->prepare($updateSql);
                        $stmt->bind_param("s", $logemail);
                        $stmt->execute();

                        // ✅ Send Email Notification for Account Lock
                        $mail = new PHPMailer(true);
                        try {
                            $mail->isSMTP();
                            $mail->SMTPDebug = 0;
                            $mail->Host = 'Place your host mail here';
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = 587;
                            $mail->SMTPAuth = true;
                            $mail->Username = 'Place your user mail here';
                            $mail->Password = 'Place your mail pass here';

                            $mail->setFrom('Place your user mail here', 'Acsys');
                            $mail->addAddress($logemail);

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
                            // Email sending failed, but don't block the process
                        }

                        echo json_encode(["status" => "error", "message" => "Too many failed attempts. Your account is now locked."]);
                    } else {
                        // Update login attempts count
                        $updateSql = "UPDATE accounts SET Attempts = ? WHERE Email = ?";
                        $stmt = $conn->prepare($updateSql);
                        $stmt->bind_param("is", $attempts, $logemail);
                        $stmt->execute();

                        echo json_encode(["status" => "error", "message" => "Incorrect Email or Password. Attempt $attempts of 3."]);
                    }
                    exit();
                }

                // ✅ Reset login attempts on successful login
                $updateSql = "UPDATE accounts SET Attempts = 0 WHERE Email = ?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param("s", $logemail);
                $stmt->execute();

                // ✅ Generate OTP
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_email'] = $logemail;
                $_SESSION['user_data'] = $row;
                $_SESSION["logged"] = json_decode($_POST["login_email"], true);

                // ✅ Send OTP via Email
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->SMTPDebug = 0;
                    $mail->Host = 'mail.portfolio';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->SMTPAuth = true;
                    $mail->Username = 'Place your user mail here';
                    $mail->Password = 'Place your mail pass here';

                    $mail->setFrom('Place your user mail here', 'Acsys');
                    $mail->From = "Place your user mail here";
                    $mail->addAddress($logemail);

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
                    if ($mail->send()) {
                        echo json_encode(["status" => "otp_sent", "email" => $logemail]);
                    } else {
                        echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
                    }
                } catch (Exception $e) {
                    echo json_encode(["status" => "error", "message" => "Mailer error: " . $mail->ErrorInfo]);
                }
                exit();
            } else {
                echo json_encode(["status" => "error", "message" => "Incorrect Email or Password."]);
                exit();
            }
        }
    }
}
// ✅ Step 4: Verify OTP
if (isset($_POST["otp_code"])) {
    
    if (!isset($_SESSION['otp'])) {
        echo json_encode(["status" => "error", "message" => "No OTP found. Please request a new OTP."]);
        exit();
    }

    $otp_code = trim($_POST["otp_code"]);
    $stored_otp = $_SESSION['otp'];

    if ($stored_otp != $otp_code) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP code"]);
    } else {
        unset($_SESSION['otp']); // Remove OTP after successful verification
        if (isset($_SESSION['otp_email'])) { // Ensure otp_email exists
            $_SESSION['verified_email'] = $_SESSION['otp_email'];
        }
        
        if (isset($_SESSION['user_data'])) {
            $_SESSION['user_id'] = $_SESSION['user_data']['ClientID'];
            $_SESSION['lastname'] = $_SESSION['user_data']['Lastname'];
            $_SESSION['firstname'] = $_SESSION['user_data']['Firstname'];
            $_SESSION['middlename'] = $_SESSION['user_data']['Middlename'];
            $_SESSION['email'] = $_SESSION['user_data']['Email'];
            $_SESSION['profpic'] = $_SESSION['user_data']['profpic'];
            $_SESSION['password'] = $_SESSION['user_data']['Password'];
            $_SESSION['userrole'] = $_SESSION['user_data']['user_role'];
        }

        echo json_encode(["status" => "success"]);
    }
}

?>