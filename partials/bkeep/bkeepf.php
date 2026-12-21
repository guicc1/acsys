<?php
session_start();
include __DIR__ . "../../conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';



$ClientID = $_SESSION['ClientID'];

$sql = "SELECT Bkeepname, BkeeperID, Bkeepemail, BkpStat, UserID FROM bkeeper WHERE BkpStat = 'Active' AND ClientID = ? GROUP BY BkeeperID";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ClientID); 
$stmt->execute();
$result = $stmt->get_result();

// Fetch business data
$bkbusinesssql = "SELECT BusinessID, BusinessName, BranchAddress, BranchCode FROM businessprofile WHERE ClientID = ?"; 
$bkstmt = $conn->prepare($bkbusinesssql);
$bkstmt->bind_param("s", $ClientID); 
$bkstmt->execute();
$bkresult = $bkstmt->get_result();

$bkbusinesses = []; 

if ($bkresult->num_rows > 0) {
    while ($row = $bkresult->fetch_assoc()) {
        $bkbusinesses[] = [
            'BusinessID'   => htmlspecialchars($row['BusinessID'] ?? ''),  
            'BusinessName' => htmlspecialchars($row['BusinessName'] ?? ''),
            'BranchAddress' => htmlspecialchars($row['BranchAddress'] ?? ''),
            'BranchCode' => htmlspecialchars($row['BranchCode'] ?? '')
        ];
    }
}

// Print the result for debugging
// echo "<pre>";
// print_r($bkbusinesses);
// echo "</pre>";

// Close statement and connection
$bkstmt->close();


// Fetch bookkeeper data
$bkeepsql = "SELECT 
            bkeeper.UserID, 
            bkeeper.Bkeepname, 
            bkeeper.Bkeepemail,
            bkeeper.BkpStat,
            businessprofile.BusinessName, 
            businessprofile.BranchAddress,
            businessprofile.BusinessID
        FROM 
            bkeeper
        LEFT JOIN 
            businessprofile ON bkeeper.BusinessID = businessprofile.BusinessID
        WHERE 
            bkeeper.BkpStat = 'Active' 
            AND bkeeper.ClientID = ? 
            AND (bkeeper.BusinessID IS NOT NULL AND bkeeper.BusinessID != '')"; // Ensures BusinessID is not NULL or empty

$stmt = $conn->prepare($bkeepsql);
$stmt->bind_param("s", $ClientID); // Bind ClientID safely
$stmt->execute();
$bkeepresult = $stmt->get_result();

// Debugging
if (!$bkeepresult) {
    die("Query failed: " . $conn->error);
}

// Check if data exists
if ($bkeepresult->num_rows == 0) {
}

$sql_disabled = "SELECT UserID, BkeeperID, BusinessID, ClientID, Bkeepname, Bkeeppass, Bkeepemail, BkpStat 
                 FROM bkeeper 
                 WHERE BkpStat = 'Disabled'";

$result_disabled = $conn->query($sql_disabled);

if (!$result_disabled) {
    die("Query failed: " . $conn->error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action == "send_otp") {
        $email = trim($_POST['bkeeper_email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["status" => "error", "message" => "Invalid email address."]);
            exit();
        }

        $otp = rand(100000, 999999); // Generate 6-digit OTP
        $_SESSION['otp'] = $otp; // Store OTP in session
        $_SESSION['otp_email'] = $email;

        $mail = new PHPMailer(true);
        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'Place your host mail here';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->SMTPAuth = true;
            $mail->Username = 'Place your user mail here';
            $mail->Password = 'Place your mail pass here';    // Consider using environment variables for security

            // Email Headers
            $mail->setFrom('acsys-email@glenn-portfolio.x10.mx', 'Acsys');
            $mail->From = "Place your user mail here";
            $mail->addAddress($email);

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "Bookkeeper Accounts Verification - Acsys";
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
                        <p>Your new OTP for account verification is:</p>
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
                echo json_encode(["status" => "success", "message" => "OTP sent successfully"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to send OTP"]);
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Mailer error: " . $mail->ErrorInfo]);
        }
        exit();
    }

    if ($action == "verify_otp") {
        $otpCode = trim($_POST['otp_code']);
        if (isset($_SESSION['otp']) && $_SESSION['otp'] == $otpCode) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid OTP."]);
        }
        exit();
    }
}

if (isset($_POST['bkeep-savebtn'])) { 
    include __DIR__ . "/../cactlogs/c_actlogs.php";    

    // Retrieve form data and trim whitespace
    $bkeepName = trim($_POST['bookkeeper_name']); 
    $bkeepPassword = trim($_POST['bkeeper-password']); 
    $bkeepEmail = trim($_POST['bkeeper_email_hidden']); 

    // Check if the bookkeeper already exists
    $checkSql = "SELECT BkeeperID FROM bkeeper WHERE Bkeepname = ? AND Bkeepemail = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "ss", $bkeepName, $bkeepEmail);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_bind_result($checkStmt, $existingBkeepID);
    mysqli_stmt_fetch($checkStmt);
    mysqli_stmt_close($checkStmt);

    // If exists, use existing BkeeperID; otherwise, generate a new one
    if ($existingBkeepID) {
        $BkeepID = $existingBkeepID;
    } else {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $BkeepID = substr(str_shuffle($letters), 0, 4) . rand(10, 99);
    }

    // Generate UserID for bookkeeper
    $Bkeepuserletters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $BkeepuserID = substr(str_shuffle($Bkeepuserletters), 0, 4) . rand(10, 99);

    // Hash the password securely
    $hashedPassword = password_hash($bkeepPassword, PASSWORD_BCRYPT);

    // Default status and role
    $status = "Active"; 
    $Bkrole = 3; // Assign Bookkeeper role

    // Insert into database
    $sql = "INSERT INTO bkeeper (UserID, BkeeperID, ClientID, Bkeepname, Bkeeppass, Bkeepemail, BkpStat, Bkrole) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssssi", $BkeepuserID, $BkeepID, $ClientID, $bkeepName, $hashedPassword, $bkeepEmail, $status, $Bkrole);

        if (mysqli_stmt_execute($stmt)) {
            // Logging
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Page";
            $action = "Added Bookkeeper";
            $changes = "Added Bookkeeper";
            addActivityLog($conn, $ClID, $BkeepID, $Bkrole, $_SESSION['UserRole'], $location, $action, $changes);

            // Send email with credentials
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'Place your host mail here';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'Place your user mail here';
                $mail->Password   = 'Place your mail pass here';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('Place your user mail here', 'Acsys');
                $mail->addAddress($bkeepEmail, $bkeepName);

                $mail->isHTML(true);
                $mail->Subject = 'Bookkeeper Account Credentials';
                $mail->Body    = "
                    <h3>Welcome, $bkeepName!</h3>
                    <p>Your bookkeeper account has been created successfully.</p>
                    <p><strong>Client ID:</strong> $ClientID</p>
                    <p><strong>Email:</strong> $bkeepEmail</p>
                    <p><strong>Password:</strong> $bkeepPassword</p>
                    <p>Please change your password after logging in.</p>
                    <br>
                    <p>Best regards,</p>
                    <p>Acsys</p>
                ";

                $mail->send();
                echo "<script>
                    alert('Account has been added successfully. Credentials sent to email.');
                    window.location.href = '/bkeep.php';
                </script>";
                exit();
            } catch (Exception $e) {
                echo "<script>alert('Email could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
            }
        } else {
            echo "<script>alert('Failed to insert data: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Failed to prepare statement: " . mysqli_error($conn) . "');</script>";
    }
}

if (isset($_POST['save'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";

    // Retrieve form data
    $bkeepID = $_POST['bkeep_id']; 
    $bkeepName = $_POST['bookkeeper_name']; 
    $bkeepPassword = $_POST['bkeeper-password']; 
    $bkeepEmail = $_POST['bkeeper_email_hidden']; 

    // Fetch existing bookkeeper details before update
    $fetchSql = "SELECT Bkeepname, Bkeepemail FROM bkeeper WHERE BkeeperID = ?";
    $fetchStmt = mysqli_prepare($conn, $fetchSql);
    mysqli_stmt_bind_param($fetchStmt, "s", $bkeepID);
    mysqli_stmt_execute($fetchStmt);
    mysqli_stmt_bind_result($fetchStmt, $oldName, $oldEmail);
    mysqli_stmt_fetch($fetchStmt);
    mysqli_stmt_close($fetchStmt);

    // Hash the password if it's being updated
    $hashedPassword = !empty($bkeepPassword) ? password_hash($bkeepPassword, PASSWORD_BCRYPT) : null;

    // Prepare SQL statement for update
    $sqlParts = [];
    $params = [];
    $types = "";

    if (!empty($bkeepName) && $bkeepName !== $oldName) {
        $sqlParts[] = "Bkeepname = ?";
        $params[] = $bkeepName;
        $types .= "s";
    }

    if (!empty($bkeepPassword)) {
        $sqlParts[] = "Bkeeppass = ?";
        $params[] = $hashedPassword;
        $types .= "s";
    }

    if (!empty($bkeepEmail) && $bkeepEmail !== $oldEmail) {
        $sqlParts[] = "Bkeepemail = ?";
        $params[] = $bkeepEmail;
        $types .= "s";
    }

    // Only update if there are changes
    if (!empty($sqlParts)) {
        $sql = "UPDATE bkeeper SET " . implode(", ", $sqlParts) . " WHERE BkeeperID = ?";
        $params[] = $bkeepID;
        $types .= "s";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, $types, ...$params);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // Identify only changed values
            $changes = [];
            if (!empty($bkeepName) && $bkeepName !== $oldName) {
                $changes[] = "Name: $bkeepName";
            }
            if (!empty($bkeepPassword)) {
                $changes[] = "Password: Updated"; // Don't store passwords in logs
            }
            if (!empty($bkeepEmail) && $bkeepEmail !== $oldEmail) {
                $changes[] = "Email: $bkeepEmail";
            }

            // Convert changes array to a string for logging
            $changesText = !empty($changes) ? implode(", ", $changes) : "No changes detected";

            // Activity log
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Page";
            $action = "Updated Bookkeeper Details";

            addActivityLog($conn, $ClID, $bkeepID, $Bkprole, $UserRole, $location, $action, $changesText);

            echo "<script>
            alert('Bookkeeper details updated successfully.');
            window.location.href = '/bkeep.php';
            </script>";
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>
        alert('No changes made.');
        window.location.href = '/bkeep.php';
        </script>";
        exit();
    }
}

if (isset($_POST['disable'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";
    // Retrieve bookkeeper ID
    $bkeepID = $_POST['bkeep_id'];

    // Update only the status to "Inactive"
    $sql = "UPDATE bkeeper SET BkpStat = 'Disabled' WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $bkeepID);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {

            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Page";
            $action = "Disabling Bookkeeper Accounts";
            $changes = "Status: Disabled";

            addActivityLog($conn, $ClID, $BkeepUserID, $Bkprole, $UserRole, $location, $action, $changes);
            echo "<script>
            alert('Bookkeeper disabled successfully.');
            window.location.href = '/bkeep.php';
            </script>";
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Failed to prepare statement: " . mysqli_error($conn);
    }
}


if (isset($_POST['busnbtn-delete'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";
    $userId = $_POST['users_id']; 

    if (!empty($userId)) {
        // Prepare the statement
        $sql = "UPDATE bkeeper SET BusinessID ='', brcode ='' WHERE UserID = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // Bind parameter (assuming UserID is an integer)
            $stmt->bind_param("s", $userId);
            
            // Execute query
            if ($stmt->execute()) {

                $ClID = $_SESSION['ClientID'] ?? '';
                $location = "Bookkeeper Page";
                $action = "Deassigned Bookkepeer";
                $changes = "Business is removed";
    
                addActivityLog($conn, $ClID, $BkeepUserID, $Bkprole, $UserRole, $location, $action, $changes);
                echo "<script>
                alert('Bookkeeper deassigned successfully.');
                window.location.href = '/bkeep.php';
                </script>";
                exit();
            } else {
                echo "<script>alert('Failed to remove BusinessID.');</script>";
            }

            // Close statement
            $stmt->close();
        } else {
            echo "<script>alert('Query preparation failed.');</script>";
        }
    } else {
        echo "<script>alert('User ID is missing.');</script>";
    }
}


if (isset($_POST['bkeepsave'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";
    
    $bkeepid = $_POST['bkeep-business'];  
    $bkeeperids = $_POST['bkeeperids']; 
    $branchCode = $_POST['business-branch-code']; 

    // Check if the bookkeeper is already assigned to this BusinessID
    $checkSql = "SELECT BusinessID FROM bkeeper WHERE UserID = ? AND BusinessID = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);

    if ($checkStmt) {
        mysqli_stmt_bind_param($checkStmt, "ss", $bkeeperids, $bkeepid);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            echo "<script>
                alert('This bookkeeper is already assigned to the selected business.');
                window.location.href = '../../bkeep.php';
                </script>";
            exit();
        }
        mysqli_stmt_close($checkStmt);
    }

    // If not assigned, update BusinessID and BranchCode
    $sql = "UPDATE bkeeper SET BusinessID = ?, brcode = ? WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $bkeepid, $branchCode, $bkeeperids);

        if (mysqli_stmt_execute($stmt)) {
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Page";
            $action = "Assigned Bookkeeper to Business";
            $changes = "Assigned Business";

            addActivityLog($conn, $ClID, $BkeepUserID, $Bkprole, $UserRole, $location, $action, $changes);

            echo "<script>
                alert('Business assigned successfully.');
                window.location.href = '../../bkeep.php';
                </script>";
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Failed to prepare statement: " . mysqli_error($conn);
    }
}


if (isset($_POST["delete_email"])) {
    $email = $_POST["delete_email"];
    $stmt = $conn->prepare("DELETE FROM bkeeper WHERE Bkeepemail = ?");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(["success" => true]); // ✅ Always return JSON
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
    exit(); // ✅ Important: Prevent further output
} 

if (isset($_POST["enable_email"])) {
    $email = $_POST["enable_email"];
    $stmt = $conn->prepare("UPDATE bkeeper SET BkpStat = 'Active' WHERE Bkeepemail = ?");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(["success" => true]); // ✅ Always return JSON
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
    exit(); // ✅ Important: Prevent further output
}

?>