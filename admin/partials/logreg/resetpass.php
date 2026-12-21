<?php

session_start(); // Start session at the top

$success_message = "";
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the session message after showing it
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <?php
     include("../logheader.php");
    ?>
    <style>
        /* Reset body styles */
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
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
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

        /* Styling the link */
        .back-to-login {
            display: block;
            text-align: right; /* Aligns the text to the right */
            margin-right: 20px; /* Matches the margin of .form-container */
            color: #1F1F1F; /* Customize the color */
            font-weight: bold;
            text-decoration: none;
            text-align: center;
        }

        .back-to-login:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="forgot-pass-container">

    <a href="adminlogin.php" class="back-to-login">Go back to login page</a>

</div>
<script>
  $(document).ready(function() {
        var successMessage = "<?php echo $success_message; ?>";
        if (successMessage.trim() !== "") {
            $("div.remind span#message").html(successMessage);
            $("div.remind").fadeIn(1000).fadeOut(3000);
        }
    });
</script>

</body>
</html>
