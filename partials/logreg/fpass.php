<?php
session_start();
include "../../partials/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['token'], $_POST['new_password'], $_POST['confirm_password'])) {
    $token = $_POST['token'] ?? ($_GET['token'] ?? null);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        echo "Passwords do not match.";
        exit;
    }

    if (!isset($_POST['token'])) {
        echo "Token is missing!";
        exit();
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);


    // Check if token exists and is not expired
    $stmt = $conn->prepare("SELECT emailres, expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['emailres'];
        $expiresAt = new DateTime($row['expires_at'], new DateTimeZone('Asia/Manila'));

        // Check if the token is expired
        if ($expiresAt->getTimestamp() < time()) {
            echo json_encode(["status" => "error", "message" => "This link is expired or has already been used."]);
            exit;
        }

       // Check if the email exists in accounts table
        $accountStmt = $conn->prepare("SELECT * FROM accounts WHERE Email = ?");
        $accountStmt->bind_param("s", $email);
        $accountStmt->execute();
        $accountResult = $accountStmt->get_result();

        if ($accountResult->num_rows > 0) {
            $updateStmt = $conn->prepare("UPDATE accounts SET Password = ? WHERE Email = ?");
        } else {
            // If not found in accounts, check the bkeeper table
            $bkeeperStmt = $conn->prepare("SELECT * FROM bkeeper WHERE Bkeepemail = ?");
            $bkeeperStmt->bind_param("s", $email);
            $bkeeperStmt->execute();
            $bkeeperResult = $bkeeperStmt->get_result();

            if ($bkeeperResult->num_rows > 0) {
                $updateStmt = $conn->prepare("UPDATE bkeeper SET Bkeeppass = ? WHERE Bkeepemail = ?");
            } else {
                echo json_encode(["status" => "error", "message" => "No matching user found."]);
                exit();
            }
        }

        $updateStmt->bind_param("ss", $hashedPassword, $email);
        $updateStmt->execute();

        $deleteStmt = $conn->prepare("DELETE FROM password_resets WHERE emailres = ?");
        $deleteStmt->bind_param("s", $email);
        $deleteStmt->execute();

        echo json_encode(["status" => "success"]);
        exit();
    } else {
        echo json_encode(["status" => "error", "message" => "This link is expired or has already been used. "]);
        exit();
    }
} 


$expiresAt = null;
$expired = false;

// Check if the token exists in the URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Fetch token data from the database
    $stmt = $conn->prepare("SELECT expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $expiresAt = new DateTime($row['expires_at'], new DateTimeZone('Asia/Manila'));

        // Check if the token is expired
        if ($expiresAt->getTimestamp() < time()) {
            $expired = true;
        }
    } else {
        $expired = true; // Token does not exist
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <?php
        include("../loghead.php");
    ?>
    <style>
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

    /* Reset input box styling */
    .reset-input-box {
        position: relative;
        width: 100%;
        max-width: 300px;
        margin-bottom: 10px;
    }

    .reset-input-box input {
    width: 100%;
    padding: 10px 40px 10px 10px;
    border: 1px solid #ccc;
    border-radius: 20px;
    font-size: 16px;
    outline: none;
    text-align: left;
}

    /* Styling the input fields */
    .reset-input-box input[type="password"] {
        width: 100%;
        padding: 10px 40px 10px 10px; /* Add padding on the right for the icon */
        border: 1px solid #ccc;
        border-radius: 20px;
        font-size: 16px;
        outline: none;
        text-align: left;
    }

    .reset-input-box i {
    position: absolute;
    right: 10px; /* Position to the right */
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
    cursor: pointer;
    color: #4CA745;
}

    /* Styling the button */
    .reset-confirm{
        margin-top: 15px;
        padding: 10px 20px;
        max-width: 300px; /* Aligns with inputs */
        background-color: #6DA06C;
        color: white;
        border: none;
        border-radius: 20px;
        font-size: 16px;
        cursor: pointer;
    }

    .reset-confirm:hover {
        background-color: #5a8f5a;
    }
    </style>
</head>
<body>

<div class="forgot-pass-container">

    <?php if ($expired): ?> 
        <!-- If link is expired, show this message -->
        <h2>Link Expired</h2>
        <p>This link is already expired or has been used.</p>
    <?php else: ?> 
        <!-- If link is valid, show reset form -->
        <div class="acsys-logo"></div>
        <h2>Reset Password</h2>
        <p>Enter your new password:</p>
        <form method="POST" action="fpass.php" id="resetForm">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); ?>">
            <div class="reset-input-box">
                <input type="password" name="new_password" id="new_password" placeholder="Enter New Password">
                <i class='bx bx-low-vision' onclick="togglePassword('new_password', this)"></i>
            </div>
            <div class="reset-input-box">
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                <i class='bx bx-low-vision' onclick="togglePassword('confirm_password', this)"></i>
            </div>
            <button type="submit" class="reset-confirm" name="confirm-pass" id="confirm-pass">Confirm</button>
        </form>
    <?php endif; ?>  
</div>

<script>
document.getElementById("resetForm").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent default form submission

    let form = this;
    let formData = new FormData(form);
    let newPassword = document.getElementById("new_password").value.trim();
    let confirmPassword = document.getElementById("confirm_password").value.trim();

    if (newPassword === "" || confirmPassword === "") {
        $("div.remind span#message").html("Both password fields are required.");
        $("div.remind").fadeIn(1000).fadeOut(3000);
        return;
    }

    if (newPassword !== confirmPassword) {
        $("div.remind span#message").html("Passwords do not match.");
        $("div.remind").fadeIn(1000).fadeOut(3000);
        return;
    }

    // Send form data using fetch API
    fetch("fpass.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json()) // Parse JSON response
    .then(data => {
        if (data.status === "success") {
            $("div.remind span#message").html("The password has been reset successfully. You may now log in.");
            $("div.remind").fadeIn(300).fadeOut(300, function() {
                window.location.href = "logreg.php"; // Redirect AFTER fadeOut completes
            });
        } else  if (data.status === "error") { 
            $("div.remind span#message").html(data.message); // Fix the syntax
            $("div.remind").fadeIn(1000).fadeOut(3000); // Show error message with fade effect
        }
    })
    .catch(error => {
    console.error("Error:", error);
    alert("An error occurred. Please try again.");
    });
});

function togglePassword(inputId, icon) {
    let input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('bx-low-vision', 'bx-show');
    } else {
        input.type = "password";
        icon.classList.replace('bx-show', 'bx-low-vision');
    }
}
</script>
</body>
</html>
