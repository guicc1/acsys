<?php
session_start();
include "../partials/conn.php";

$AdminID = $_SESSION['user_id'] ?? '';

if (empty($AdminID  )) {
    echo json_encode(["status" => "error", "message" => "Client ID is not set in the session."]);
    exit;
}


$sql = $sql = "SELECT Bkeepname, Bkeepemail, BkpStat, UserID, ClientID 
FROM bkeeper WHERE BkpStat ='Active' ";
$result = $conn->query($sql);

// Fetch all business data (without filtering by AdminID)
if (isset($_POST['bclientids']) && !empty($_POST['bclientids'])) {
    $clientId = $_POST['bclientids'];

    $stmt = $conn->prepare("SELECT BusinessID, BusinessName, BranchAddress FROM businessprofile WHERE ClientID = ?");
    $stmt->bind_param("s", $clientId);
    $stmt->execute();
    $result = $stmt->get_result();

    $businesses = [];
    while ($row = $result->fetch_assoc()) {
        $businesses[] = $row;
    }

    $stmt->close();
    echo json_encode($businesses); // Return JSON data
    exit;
}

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
            bkeeper.BusinessID IS NOT NULL AND bkeeper.BkpStat ='Active'"; // Ensures only assigned bookkeepers are shown

$bkeepresult = $conn->query($bkeepsql);

// Debug: Check if query failed
if (!$bkeepresult) {
    die("Query failed: " . $conn->error);
}

// Debug: Check if data exists
if ($bkeepresult->num_rows == 0) {
    
}


$bkeepcountsql = "SELECT 
                accounts.ClientID,
                CONCAT(accounts.Firstname, ' ', 
                    COALESCE(accounts.Middlename, ''), ' ', 
                    accounts.Lastname, ' ', 
                    COALESCE(accounts.Suffix, '')) AS ClientFullName,
                COUNT(bkeeper.BkeeperID) AS TotalBookkeepers
            FROM 
                accounts
            LEFT JOIN 
                bkeeper ON bkeeper.ClientID = accounts.ClientID
            WHERE 
                accounts.user_role = '2'
            GROUP BY 
                accounts.ClientID, ClientFullName;"; // Grouping only by Client ID and Name

$bkeepcountresult = $conn->query($bkeepcountsql);

$sql_disabled = "SELECT UserID, BkeeperID, BusinessID, ClientID, Bkeepname, Bkeeppass, Bkeepemail, BkpStat 
                 FROM bkeeper 
                 WHERE BkpStat = 'Disabled'";

$result_disabled = $conn->query($sql_disabled);

if (!$result_disabled) {
    die("Query failed: " . $conn->error);
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

//FOR BOOKKEEPERS INFORMATION FUNCTIONS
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
            $mail->Host = 'Place your mail host here';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->SMTPAuth = true;
            $mail->Username = 'Place your mail user here';
            $mail->Password = 'Place your mail pass here';

            $mail->setFrom('Place your mail user here', 'Acsys');
            $mail->From = "Place your user mail here";
            $mail->addAddress($email);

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
    include __DIR__ . "/../actlog/actlogf.php";
    
    // Retrieve form data and trim whitespace
    $bkeepName = trim($_POST['bookkeeper_name']); 
    $bkeepPassword = trim($_POST['bkeeper-password']); 
    $bkeepEmail = trim($_POST['bkeeper_email_hidden']); 
    $bclientID = trim($_POST['bclient_id']); 

    // Check if the bookkeeper already exists
    $checkSql = "SELECT BkeeperID FROM bkeeper WHERE Bkeepname = ? AND Bkeepemail = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($checkStmt, "ss", $bkeepName, $bkeepEmail);
    mysqli_stmt_execute($checkStmt);
    mysqli_stmt_bind_result($checkStmt, $existingBkeepID);
    mysqli_stmt_fetch($checkStmt);
    mysqli_stmt_close($checkStmt);

    // If the bookkeeper exists, use the existing BkeeperID; otherwise, generate a new one
    if ($existingBkeepID) {
        $BkeepID = $existingBkeepID;
    } else {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $BkeepID = substr(str_shuffle($letters), 0, 4) . rand(10, 99);
    }

    // Generate a new UserID for the bookkeeper
    $Bkeepuserletters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $BkeepuserID = substr(str_shuffle($Bkeepuserletters), 0, 4) . rand(10, 99);

    // Hash the password securely
    $hashedPassword = password_hash($bkeepPassword, PASSWORD_BCRYPT);

    // Default status and role
    $status = "Active"; 
    $Bkrole = 3; // Assign Bookkeeper role

    // Prepare SQL statement for insertion (added Bkrole)
    $sql = "INSERT INTO bkeeper (UserID, BkeeperID, ClientID, Bkeepname, Bkeeppass, Bkeepemail, BkpStat, Bkrole) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // Bind parameters including Bkrole
        mysqli_stmt_bind_param($stmt, "sssssssi", $BkeepuserID, $BkeepID, $bclientID, $bkeepName, $hashedPassword, $bkeepEmail, $status, $Bkrole);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $userID = $_SESSION['user_id'];
            $location = "Bookkeeper Page";
            $action = "Added Bookkeeper";
            $changes = "Created Bookkeeper with ID: $BkeepID and Email: $bkeepEmail";
            addActivityLog($conn, $userID, $location, $action, $changes);
            echo "<script>
            alert('Account has been added successfully.');
            window.location.href = '/admin/bkeep.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Failed to insert data: " . mysqli_error($conn) . "');</script>";
        }

        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Failed to prepare statement: " . mysqli_error($conn) . "');</script>";
    }
}

if (isset($_POST['save'])) {
    include __DIR__ . "/../actlog/actlogf.php";
    // Retrieve form data
    $bkeepID = $_POST['bkeep_id']; 
    $bkeepName = $_POST['bookkeeper_name']; 
    $bkeepPassword = $_POST['bkeeper-password']; 
    $bkeepEmail = $_POST['bkeeper_email_hidden']; 

    // Hash the password if it's being updated
    $hashedPassword = !empty($bkeepPassword) ? password_hash($bkeepPassword, PASSWORD_BCRYPT) : null;

    // Prepare SQL statement for update
    if ($hashedPassword) {
        $sql = "UPDATE bkeeper SET Bkeepname = ?, Bkeeppass = ?, Bkeepemail = ? WHERE UserID = ?";
    } else {
        $sql = "UPDATE bkeeper SET Bkeepname = ?, Bkeepemail = ? WHERE UserID = ?";
    }

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        if ($hashedPassword) {
            mysqli_stmt_bind_param($stmt, "ssss", $bkeepName, $hashedPassword, $bkeepEmail, $bkeepID);
        } else {
            mysqli_stmt_bind_param($stmt, "sss", $bkeepName, $bkeepEmail, $bkeepID);
        }

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // ✅ Log the action correctly
            $userID = $_SESSION['user_id']; // Ensure user_id is set in session
            $location = "Bookkeeper Page";
            $action = "Updated Bookkeeper";
            $changes = "Updated Bookkeeper ID: $bkeepID, Name: $bkeepName, Email: $bkeepEmail";
            
            if ($hashedPassword) {
                $changes .= " (Password Updated)";
            }

            addActivityLog($conn, $userID, $location, $action, $changes);

            // ✅ Success message
            echo "<script>
                alert('Bookkeeper details updated successfully.');
                window.location.href = '/admin/bkeep.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Error: Failed to prepare statement.');</script>";
    }
}




if (isset($_POST['disable'])) {
    include __DIR__ . "/../actlog/actlogf.php";
    // Retrieve bookkeeper ID
    $bkeepID = $_POST['bkeep_id'];

    // ✅ Fetch Bookkeeper details for logging (Name, Email)
    $query = "SELECT Bkeepname, Bkeepemail FROM bkeeper WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $bkeepID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $bkeepName, $bkeepEmail);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Error fetching bookkeeper details: " . mysqli_error($conn) . "');</script>";
        exit();
    }

    // ✅ Update only the status to "Disabled"
    $sql = "UPDATE bkeeper SET BkpStat = 'Disabled' WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $bkeepID);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // ✅ Log the action correctly
            $userID = $_SESSION['user_id']; // Ensure user_id is set in session
            $location = "Bookkeeper Page";
            $action = "Disabled Bookkeeper";
            $changes = "Bookkeeper ID: $bkeepID, Name: $bkeepName, Email: $bkeepEmail set to 'Disabled'.";

            addActivityLog($conn, $userID, $location, $action, $changes);

            // ✅ Success message
            echo "<script>
                alert('Bookkeeper disabled successfully.');
                window.location.href = '/admin/bkeep.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Error: Failed to prepare statement.');</script>";
    }
}

if (isset($_POST['busnbtn-delete'])) {
    include __DIR__ . "/../actlog/actlogf.php";
    $userId = $_POST['users_id']; // Ensure this matches the form input name

    if (!empty($userId)) {
        // ✅ Fetch Bookkeeper details for logging (Name, Email)
        $query = "SELECT Bkeepname, Bkeepemail FROM bkeeper WHERE UserID = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt) {
            $stmt->bind_param("s", $userId);
            $stmt->execute();
            $stmt->bind_result($bkeepName, $bkeepEmail);
            $stmt->fetch();
            $stmt->close();
        } else {
            echo "<script>alert('Error fetching bookkeeper details: " . $conn->error . "');</script>";
            exit();
        }

        // ✅ Update query: Remove BusinessID
        $sql = "UPDATE bkeeper SET BusinessID = '' WHERE UserID = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $userId);
            
            // Execute query
            if ($stmt->execute()) {
                // ✅ Log the action correctly
                $userID = $_SESSION['user_id']; // Ensure user_id is set in session
                $location = "Bookkeeper Page";
                $action = "Deassigned Bookkeeper";
                $changes = "Removed business for $userId, Name: $bkeepName, Email: $bkeepEmail.";

                addActivityLog($conn, $userID, $location, $action, $changes);

                // ✅ Success message
                echo "<script>
                    alert('Bookkeeper deassigned successfully.');
                    window.location.href = '/admin/bkeep.php';
                </script>";
                exit();
            } else {
                echo "<script>alert('Failed to remove BusinessID: " . $stmt->error . "');</script>";
            }

            // Close statement
            $stmt->close();
        } else {
            echo "<script>alert('Query preparation failed: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('User ID is missing.');</script>";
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