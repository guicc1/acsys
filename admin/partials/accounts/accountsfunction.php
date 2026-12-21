<?php
session_start();
include "../partials/conn.php";

$sql = "SELECT a.*, b.*, b.user_role AS 'roles', CONCAT(Lastname, ', ', Firstname, ' ', Middlename, ' ', suffix) AS Fullname FROM accounts a 
        INNER JOIN userrole b ON 
        a.user_role = b.roleid WHERE `status` = 2";

$result = $conn->query($sql);
if (!$result) {
    die("Query failed: " . $conn->error);
}

$sql_disabled = "SELECT a.*, b.*, b.user_role AS 'roles', CONCAT(Lastname, ', ', Firstname, ' ', Middlename, ' ', suffix) AS Fullname FROM accounts a 
        INNER JOIN userrole b ON 
        a.user_role = b.roleid WHERE `status` = 4";

$result_disabled = $conn->query($sql_disabled);
if (!$result_disabled) {
    die("Query failed: " . $conn->error);
}

// VERIFY PHP 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';

    if ($action == "send_otp") {
        $email = trim($_POST['user_emails']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["status" => "error", "message" => "Invalid email address."]);
            exit();
        }

        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;

        $mail = new PHPMailer(true);
        try {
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
            $mail->Subject = "Account Creation Verification - Acsys";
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
        if ($_SESSION['otp'] == $otpCode) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid OTP."]);
        }
        exit();
    }
}

if (isset($_POST['addacc'])) {
    include __DIR__ . "/../actlog/actlogf.php";

    $data = json_decode($_POST['addacc'], true);

    $accrole = $data['role'];
    $userfirstname = $data['firstname'];
    $usermiddlename = $data['middlename'];
    $userlastname = $data['lastname'];
    $suffix = $data['suffix'];
    $useremail = $data['email'];
    $userpassword = $data['password'];

    // Validate required fields
    if (!$accrole || !$userfirstname || !$userlastname || !$useremail || !$userpassword) {
        echo json_encode(["status" => "false", "m" => "Missing required fields.", "t" => "2", "d" => 1500]);
        exit;
    }

    // Check if the account already exists
    $checkaccSQL = "SELECT * FROM accounts WHERE Email = ?";
    $checkaccStmt = mysqli_prepare($conn, $checkaccSQL);

    if ($checkaccStmt) {
        mysqli_stmt_bind_param($checkaccStmt, "s", $useremail);
        mysqli_stmt_execute($checkaccStmt);
        mysqli_stmt_store_result($checkaccStmt);

        if (mysqli_stmt_num_rows($checkaccStmt) > 0) {
            echo json_encode(["status" => "false", "m" => "An account with this email already exists.", "t" => "2", "d" => 1500]);
            exit();
        }
        mysqli_stmt_close($checkaccStmt);
    } else {
        echo json_encode(["status" => "false", "m" => "DB error: " . mysqli_error($conn), "t" => "3", "d" => 1500]);
        exit();
    }

    // Generate a random ClientID (4 letters + 2 digits)
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $clientID = substr(str_shuffle($letters), 0, 4) . rand(10, 99);

    // Hash password securely
    $hashedPassword = hash("sha256", $userpassword);

    // Set default status
    $status = "Active"; 

    // Insert account
    $sql = "INSERT INTO accounts (ClientID, Firstname, Middlename, Lastname, Email, `Password`, suffix, user_role, `status`) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssssii", $clientID, $userfirstname, $usermiddlename, $userlastname, 
                               $useremail, $hashedPassword, $suffix, $accrole, $status);

        if (mysqli_stmt_execute($stmt)) {
            // Add Activity Log
            $userID = $_SESSION['user_id'] ?? null;
            if ($userID) {
                $location = "Accounts Page";
                $action = "Added Account";
                $changes = "$userfirstname $usermiddlename $userlastname ($useremail) with role $accrole";
                addActivityLog($conn, $userID, $location, $action, $changes);
            }

            echo json_encode(["status" => "true", "m" => "Account successfully added.", "t" => "1", "d" => 1500]);
            exit();  
        } else {
            echo json_encode(["status" => "false", "m" => "Insert failed: " . mysqli_error($conn), "t" => "3", "d" => 1500]);
            exit(); 
        }

        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "false", "m" => "Prepare failed: " . mysqli_error($conn), "t" => "3", "d" => 1500]);
        exit(); 
    }
}

//Edit Account Function
if (isset($_POST['editacc'])) {
    include __DIR__ . "/../actlog/actlogf.php";

    $editdata = json_decode($_POST['editacc'], true);

    $clientID = $editdata['client-id'];
    $accrole = trim($editdata['role']);
    $userfirstname = trim($editdata['firstname']);
    $usermiddlename = trim($editdata['middlename']);
    $userlastname = trim($editdata['lastname']);
    $suffix = trim($editdata['suffix']);
    $useremail = trim($editdata['email']);
    $userpassword = trim($editdata['password']);

    // Fetch old account data
    $query = "SELECT Firstname, Middlename, Lastname, Email, `Password`, suffix, user_role FROM accounts WHERE ClientID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $clientID);
    $stmt->execute();
    $stmt->bind_result($oldFirstname, $oldMiddlename, $oldLastname, $oldEmail, $existingPassword, $oldSuffix, $oldRole);
    $stmt->fetch();
    $stmt->close();

    // Prepare update parts
    $sqlParts = [];
    $params = [];
    $types = "";

    if ($userfirstname !== $oldFirstname) {
        $sqlParts[] = "Firstname = ?";
        $params[] = $userfirstname;
        $types .= "s";
    }
    if ($usermiddlename !== $oldMiddlename) {
        $sqlParts[] = "Middlename = ?";
        $params[] = $usermiddlename;
        $types .= "s";
    }
    if ($userlastname !== $oldLastname) {
        $sqlParts[] = "Lastname = ?";
        $params[] = $userlastname;
        $types .= "s";
    }
    if ($useremail !== $oldEmail) {
        $sqlParts[] = "Email = ?";
        $params[] = $useremail;
        $types .= "s";
    }

    // Only update password if a new one was provided
    if (!empty($userpassword)) {
        $hashedPassword = hash("sha256", $userpassword);
        $sqlParts[] = "Password = ?";
        $params[] = $hashedPassword;
        $types .= "s";
    }
    
    if ($suffix !== $oldSuffix) {
        $sqlParts[] = "suffix = ?";
        $params[] = $suffix;
        $types .= "s";
    }
    if ($accrole !== $oldRole) {
        $sqlParts[] = "user_role = ?";
        $params[] = $accrole;
        $types .= "i";
    }

    if (!empty($sqlParts)) {
        $sql = "UPDATE accounts SET " . implode(", ", $sqlParts) . " WHERE ClientID = ?";
        $params[] = $clientID;
        $types .= "s";

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                $changes = [];
                if ($userfirstname !== $oldFirstname) $changes[] = "First Name: $userfirstname";
                if ($usermiddlename !== $oldMiddlename) $changes[] = "Middle Name: $usermiddlename";
                if ($userlastname !== $oldLastname) $changes[] = "Last Name: $userlastname";
                if ($useremail !== $oldEmail) $changes[] = "Email: $useremail";
                if (!empty($userpassword)) $changes[] = "Password: Updated";
                if ($suffix !== $oldSuffix) $changes[] = "Suffix: $suffix";
                if ($accrole !== $oldRole) $changes[] = "Role: $accrole";

                $changesText = implode(", ", $changes);
                
                $userID = $_SESSION['user_id'] ?? 'system';
                $location = "Accounts Page";
                $action = "Edited Account";
                addActivityLog($conn, $userID, $location, $action, $changesText);

                echo json_encode(["status" => "true", "m" => "Account successfully updated.", "t" => "1", "d" => 1500]);
                exit(); 
            } else {
                echo json_encode(["status" => "false", "m" => "Update failed: " . $conn->error, "t" => "3", "d" => 1500]);
                exit(); 
            }
            $stmt->close();
        } else {
            echo json_encode(["status" => "false", "m" => "Prepare failed: " . $conn->error, "t" => "3", "d" => 1500]);
            exit();
        }
    } else {
        echo json_encode(["status" => "true", "m" => "Account successfully updated.", "t" => "1", "d" => 1500]);
        exit(); 
    }
}

//Disabled Account Function
if (isset($_POST['disableacc'])) {
    include __DIR__ . "/../actlog/actlogf.php";

    $disabledata = json_decode($_POST['disableacc'], true);

    if (!$disabledata || !isset($disabledata['client-id'])) {
        echo json_encode(["status" => "false", "m" => "Invalid request: ClientID missing.", "t" => "3", "d" => 1500]);
        exit();
    }

    $clientID = $disabledata['client-id'];

    $sql = "UPDATE accounts SET status = 4 WHERE ClientID = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $clientID);

        if (mysqli_stmt_execute($stmt)) {
            // Add Activity Log
            $userID = $_SESSION['user_id'] ?? 'system';
            $location = "Accounts Page";
            $action = "Disabled Account";
            $changes = "Disabled user with ClientID: $clientID";
            addActivityLog($conn, $userID, $location, $action, $changes);

            echo json_encode(["status" => "true", "m" => "Account has been disabled successfully.", "t" => "1", "d" => 1500]);
            exit();
        } else {
            echo json_encode(["status" => "false", "m" => "Failed to disable account: " . mysqli_error($conn), "t" => "3", "d" => 1500]);
            exit();
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "false", "m" => "Failed to prepare statement: " . mysqli_error($conn), "t" => "3", "d" => 1500]);
        exit();
    }
}

//Delete Disabled Account
if (isset($_POST['deleteacc'])) {
    $deletedata = json_decode($_POST['deleteacc'], true);

    if (!$deletedata || !isset($deletedata['email'])) {
        echo json_encode(["status" => "false", "m" => "Invalid request: Email missing.", "t" => "3", "d" => 1500]);
        exit();
    }

    $email = $deletedata['email'];
    $stmt = $conn->prepare("DELETE FROM accounts WHERE Email = ?");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo json_encode(["status" => "true", "m" => "Account has been deleted successfully.", "t" => "1", "d" => 1500]);
    } else {
        echo json_encode(["status" => "false", "m" => "Failed to delete account: " . $stmt->error, "t" => "3", "d" => 1500]);
    }

    $stmt->close();
    exit();
}

if (isset($_POST['enableacc'])) {
    $enabledata = json_decode($_POST['enableacc'], true);

    if (!$enabledata || !isset($enabledata['email'])) {
        echo json_encode(["status" => "false", "m" => "Invalid request: Email missing.", "t" => "3", "d" => 1500]);
        exit();
    }

    $email = $enabledata['email'];
    $stmt = $conn->prepare("UPDATE accounts SET Status = 2 WHERE Email = ?");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo json_encode(["status" => "true", "m" => "Account has been enabled successfully.", "t" => "1", "d" => 1500]);
    } else {
        echo json_encode(["status" => "false", "m" => "Failed to enable account: " . $stmt->error, "t" => "3", "d" => 1500]);
    }

    $stmt->close();
    exit();
}
?>