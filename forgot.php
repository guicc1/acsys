<?php
session_start();
include "../../partials/conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../phpmailer/src/Exception.php';
require '../../phpmailer/src/PHPMailer.php';  
require '../../phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = [];

    // Get the email from the form input
    $femail = trim($_POST['forgot-eml']);

    // Check if input is empty
    if (empty($femail)) {
        echo json_encode(["status" => "error", "message" => "Please enter your email."]);
        exit();
    }

    // Check if the email is in valid format and ends with "@gmail.com"
    if (!filter_var($femail, FILTER_VALIDATE_EMAIL) || !preg_match("/@gmail\.com$/", $femail)) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid Gmail address (e.g., example@gmail.com)."]);
        exit();
    }

    // Check if email exists in accounts table (user_role = 2)
    $fsql = "SELECT ClientID, Firstname, Lastname FROM accounts WHERE Email = ? AND user_role = 2";
    $fstmt = $conn->prepare($fsql);
    $fstmt->bind_param("s", $femail);
    $fstmt->execute();
    $fresult = $fstmt->get_result();

    $found = false;
    $userID = null;
    $name = "";

    if ($fresult->num_rows > 0) {
        $row = $fresult->fetch_assoc();
        $userID = $row['ClientID'];
        $name = $row['Firstname'] . " " . $row['Lastname'];
        $found = true;
    } else {
        // If not found, check bkeeper table (user_role = 3)
        $bsql = "SELECT UserID, Bkeepname FROM bkeeper WHERE Bkeepemail = ? AND Bkrole = 3";
        $bstmt = $conn->prepare($bsql);
        $bstmt->bind_param("s", $femail);
        $bstmt->execute();
        $bresult = $bstmt->get_result();

        if ($bresult->num_rows > 0) {
            $row = $bresult->fetch_assoc();
            $userID = $row['UserID'];
            $name = $row['Bkeepname'];
            $found = true;
        }
        $bstmt->close();
    }
    
    $fstmt->close();

    if ($found) {
        // Generate a secure token
        $token = bin2hex(random_bytes(32));
        date_default_timezone_set('Asia/Manila');
        $expiry = (new DateTime('now', new DateTimeZone('Asia/Manila')))
            ->modify('+1 hour')
            ->format('Y-m-d H:i:s A');

        // Store token in database
        $insertTokenSQL = "INSERT INTO password_resets (emailres, token, expires_at) VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)";
        $tokenStmt = $conn->prepare($insertTokenSQL);
        $tokenStmt->bind_param("sss", $femail, $token, $expiry);
        $tokenStmt->execute();
        $tokenStmt->close();

        // Send email with reset link
        $mail = new PHPMailer(true);
        try {
            // SMTP Settings
            $mail->isSMTP();
            $mail->Host = 'Place your host mail here';
            $mail->SMTPAuth = true;
            $mail->Username = 'Place your user mail here';
            $mail->Password = 'Place your mail pass here';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Email Content
            $mail->setFrom('Place your user mail here', 'Acsys');
            $mail->addAddress($femail);
            $mail->isHTML(true);
            $mail->Subject = "Password Reset Request";
            $mail->Body = "
                <p>Hello <strong>$name</strong>,</p>
                <p>We received a request to reset your password. Click the link below to reset it:</p>
                <p><a href='http://acsys.glenn-portfolio.x10.mx/partials/logreg/fpass.php?token=$token'>Reset Password</a></p>
                <p>This link will expire in 1 hour.</p>
                <p>If you didn't request this, please ignore this email.</p>
                <br>
                <p>Best regards,<br>Your Company</p>
            ";

            $mail->send();
            $_SESSION['success_message'] = "We sent you a reset link please check your email.";
            echo json_encode(["status" => "success", "message" => "Check your email for the password reset link.", "redirect" => "resetpass.php"]);
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Email could not be sent. Mailer Error: " . $mail->ErrorInfo]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Email not found or not authorized!"]);
    }

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <?php
        include("../loghead.php");
    ?>
    <style>
        /* Centering the container */
        body {
            margin: 0;
            background: white;
            font-family: Arial, sans-serif;
        }

        /* Centering only the container */
        .forgot-pass-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            width: 400px;
            /* Centering the container */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Styling the logo */
        .acsys-logo {
            background-image: url('/assets/acsys-name.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            width: 150px; /* Increased width */
            height: 150px; /* Increased height */
            margin: 0 auto 20px; /* Adjusted margin */
        }

        /* Heading */
        h2 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Instructional text */
        p {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
        }

        /* Styling the input field */
        input[type="text"] {
            width: 90%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 20px;
            font-size: 16px;
            text-align: center;
            outline: none;
        }

        /* Styling the button */
        button {
            margin-top: 15px;
            padding: 10px 20px;
            width: 100px;
            background-color: #6DA06C;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #5a8f5a;
        }

    </style>
</head>
<body>

<div class="forgot-pass-container">
    <div class="acsys-logo"></div>
    <h2>Reset Password</h2>
    <p>Enter your email or username:</p>
    <form method="POST" action="forgot.php" id="forgotForm">
    <input type="text" name="forgot-eml" id="forgot-eml" placeholder="Enter your email">
    <button type="submit" name="confirm-eml" id="confirm-eml">Confirm</button>
  </form>
</div>


<script>
$(document).ready(function() {
    $("#forgotForm").submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        var email = $("#forgot-eml").val().trim();

        $("div.remind span#message").html("We sent you a reset link please check your email.");
        $("div.remind").fadeIn(1000).stop(true, true).fadeOut(3000);

        $.ajax({
            type: "POST",
            url: "forgot.php",
            data: { "forgot-eml": email },
            dataType: "json",
            success: function(response) {

                window.location.href = response.redirect;

                if (response.status === "error") {
                    $("div.remind span#message").html(response.message);
                    $("div.remind").fadeIn(1000).fadeOut(3000);
                }
            },
            error: function(xhr) {
                $("div.remind span#message").html("An error occurred. Please try again.");
                $("div.remind").fadeIn(1000).fadeOut(3000);
                console.log(xhr);
            }
        });
    });
});
</script>

</body>
</html>
