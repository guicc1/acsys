    
<?php
session_start(); 
include "../../partials/conn.php";
include("mailers/mailer.php");

// Handle OTP Sending
if (isset($_POST['email'])) {

    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email format"]);
        exit();
    }

    // Check if email already exists in the database
    $checksql = "SELECT Email FROM accounts WHERE Email = ?";
    $checkstmt = mysqli_prepare($conn, $checksql);
    if ($checkstmt) {
        mysqli_stmt_bind_param($checkstmt, "s", $email);
        mysqli_stmt_execute($checkstmt);
        mysqli_stmt_store_result($checkstmt);

        if (mysqli_stmt_num_rows($checkstmt) > 0) {
            echo json_encode(["status" => "error", "message" => "This email is already registered."]);
            mysqli_stmt_close($checkstmt);
            exit();
        }
        mysqli_stmt_close($checkstmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
        exit();
    }

    // Generate OTP
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_email'] = $email; // Store email for verification
}

// Handle OTP Verification
if (isset($_POST["otp_code"])) {
    $otp_code = trim($_POST["otp_code"]);
    $stored_otp = $_SESSION['otp'] ?? null;
    $stored_email = $_SESSION['otp_email'] ?? null;

    if (!$stored_otp || !$stored_email) {
        echo json_encode(["status" => "error", "message" => "Please enter verification code first to confirm."]);
        exit();
    }

    if ($stored_otp != $otp_code) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP code"]);
    } else {
        unset($_SESSION['otp']); // Remove OTP after successful verification
        $_SESSION['verified_email'] = $stored_email; // Store verified email
        echo json_encode(["status" => "success", "message" => "Verification successful! You may now register."]);
    }
    exit();
}

    // Handle Account Insertion (Only After OTP Verification)
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hidden_email'])) {
        $firstname = trim($_POST['firstname']);
        $middlename = trim($_POST['middlename']);
        $lastname = trim($_POST['lastname']);
        $email = trim($_POST['hidden_email']); 
        $suffixes = trim($_POST['suffixes']);
        $password = $_POST['password'];
        $confirmpassword = $_POST['confirmpassword'];
        $user_role = "2";
        $user_status = "Active";
    
        // Store session data
        $_SESSION['client_email'] = $email;
        $_SESSION['client_fname'] = $firstname;
        $_SESSION['client_mname'] = $middlename;
        $_SESSION['client_lname'] = $lastname;
    
        if (empty($firstname) || empty($middlename) || empty($lastname) || empty($email) || empty($password) || empty($confirmpassword) || empty($suffixes)) {
            echo json_encode(["status" => "error", "message" => "Please fill up all the fields before signing up."]);
            exit();
        }
    
        if (!isset($_SESSION['verified_email']) || $_SESSION['verified_email'] !== $email) {
            echo json_encode(["status" => "error", "message" => "You must verify your email before signing up."]);
            exit();
        }
    
        if ($password !== $confirmpassword) {
            echo json_encode(["status" => "error", "message" => "Passwords do not match!"]);
            exit();
        }
    
        // Check if email already exists
        $checksql = "SELECT Email FROM accounts WHERE Email = ?";
        $checkstmt = mysqli_prepare($conn, $checksql);
        if ($checkstmt) {
            mysqli_stmt_bind_param($checkstmt, "s", $email);
            mysqli_stmt_execute($checkstmt);
            mysqli_stmt_store_result($checkstmt);
    
            if (mysqli_stmt_num_rows($checkstmt) > 0) {
                echo json_encode(["status" => "error", "message" => "This email is already registered."]);
                mysqli_stmt_close($checkstmt);
                exit();
            }
            mysqli_stmt_close($checkstmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
            exit();
        }
    
        // Generate unique ClientID
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $clientID = substr(str_shuffle($letters), 0, rand(4, 5)) . substr(str_shuffle($numbers), 0, 2);
        $clientID = str_shuffle($clientID);
    
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
        $sql = "INSERT INTO accounts (ClientID, Firstname, Middlename, Lastname, Email, `Password`, suffix, user_role, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssssss", $clientID, $firstname, $middlename, $lastname, $email, $hashedPassword, $suffixes, $user_role, $user_status);
            if (mysqli_stmt_execute($stmt)) {
                echo json_encode([
                    "status" => "success",
                    "clientID" => $clientID,
                    "client_fname" => $firstname,
                    "client_mname" => $middlename,
                    "client_lname" => $lastname,
                    "client_email" => $email
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['client-eml'])) {
       

        if (!isset($_SESSION['client_email'])) {
            echo json_encode(["status" => "error", "message" => "Email not found in session."]);
            exit();
        }
          
        $clientid = trim($_POST['client-id']);
        $ctin = trim($_POST['clienttin']);
        $contactno = trim($_POST['contactno']);
        $clienteml = trim($_POST['client-eml']);
        $datestart = trim($_POST['date-start']);
        $dateend = trim($_POST['date-end-hidden']);
        $validity = trim($_POST['validity']);

        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $CprofileID = substr(str_shuffle($letters), 0, rand(4, 5)) . substr(str_shuffle($numbers), 0, 2);
        $CprofileID = str_shuffle($CprofileID);
      
    
        // ✅ Image Upload
        $cprofpic = "clientpic/default.png"; // Default profile picture

        if (isset($_FILES["profile-upload"]) && $_FILES["profile-upload"]["error"] == UPLOAD_ERR_OK) {
            $targetDir = $_SERVER['DOCUMENT_ROOT'] . "/acsys/clientpic/"; // Absolute path for saving files
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $clientProfile = "Client_" . $clientid . "_" . time();
            $fileType = strtolower(pathinfo($_FILES["profile-upload"]["name"], PATHINFO_EXTENSION));
            
            // Allowed image types
            $allowImageTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($fileType, $allowImageTypes)) {
                echo json_encode(["status" => "error", "message" => "Only JPG, JPEG, PNG, & GIF images are allowed."]);
                exit();
            }

            // ✅ Use relative path for database
            $cprofpic = "clientpic/" . $clientProfile . "." . $fileType;

            // ✅ Use absolute path for saving the file
            $absolutePath = $_SERVER['DOCUMENT_ROOT'] . "/" . $cprofpic;

            if (!move_uploaded_file($_FILES["profile-upload"]["tmp_name"], $absolutePath)) {
                    echo json_encode(["status" => "error", "message" => "Image upload failed."]);
                    exit();
                }
            } 
            
    
        // ✅ File Upload (PDF, Word, Excel)
        $clientFile = ""; // Default file if upload fails

        if (isset($_FILES["file-upload"]) && $_FILES["file-upload"]["error"] == UPLOAD_ERR_OK) {
            $fileTargetDir = $_SERVER['DOCUMENT_ROOT'] . "/acsys/clientpic/documents/"; // Absolute path for saving
        
            if (!is_dir($fileTargetDir)) {
                mkdir($fileTargetDir, 0777, true);
            }
        
            $clientFileName = "File_" . $clientid . "_" . time();
            $fileType = strtolower(pathinfo($_FILES["file-upload"]["name"], PATHINFO_EXTENSION));
        
            // ✅ Use relative path for database storage
            $clientFile = "clientpic/documents/" . $clientFileName . "." . $fileType;
        
            // ✅ Use absolute path for saving the file
            $absoluteFilePath = $_SERVER['DOCUMENT_ROOT'] . "/" . $clientFile;
        
            // Allowed document types
            $allowFileTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
            if (in_array($fileType, $allowFileTypes)) {
                if (!move_uploaded_file($_FILES["file-upload"]["tmp_name"], $absoluteFilePath)) {
                    error_log("File upload failed for ClientID: $clientid");
                    $clientFile = ""; // Reset to default if upload fails
                }
            } else {
                error_log("Invalid file type uploaded for ClientID: $clientid");
                $clientFile = ""; // Reset to default if invalid file
            }
        }
    
        // ✅ Insert into database
        $sql = "INSERT INTO profile (CProfileID, ClientID, Email, TIN, Contact, DateStart, DateEnd, Validity, File, clientpic) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssssssss",
                $CprofileID, $clientid, $clienteml, $ctin, $contactno,
                $datestart, $dateend, $validity, $clientFile, $cprofpic
            );
    
            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(["status" => "success", "clientID" => $clientid, "profileImage" => $cprofpic, "uploadedFile" => $clientFile]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database insertion failed: " . mysqli_error($conn)]);
            }
    
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to prepare statement: " . mysqli_error($conn)]);
        }
    }
   
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['client-id'])) {
     
        $clientid = trim($_POST['client-id']);
        $businessname = trim($_POST['business-name']);
        $branchcode = trim($_POST['branch-code']);
        $branchaddress = trim($_POST['branch-address']);
        $category = trim($_POST['category']);
        $tinfield = trim($_POST['tin-field']);
    
        // Validate required fields
        if (empty($businessname) || empty($branchcode) || empty($branchaddress) || empty($category) || empty($tinfield)) {
            echo json_encode(["status" => "error", "message" => "Please fill up all required fields."]);
            exit();
        }
    
        // Generate unique BusinessID
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $BusinessID = substr(str_shuffle($letters), 0, rand(4, 5)) . substr(str_shuffle($numbers), 0, 2);
        $BusinessID = str_shuffle($BusinessID);
    
        // Prepare SQL query
        $sql = "INSERT INTO businessprofile (BusinessID, ClientID, BusinessName, BranchAddress, BranchCode, Category, BusinessTIN) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
    
        $stmt = mysqli_prepare($conn, $sql);
    
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", 
                $BusinessID, $clientid, $businessname, $branchaddress, $branchcode, 
                $category, $tinfield
            );
    
            $result = mysqli_stmt_execute($stmt);
    
            if ($result) {
                echo json_encode(["status" => "success", "clientID" => $clientid]);
            } else {
                echo json_encode(["status" => "error", "message" => "Database insertion failed: " . mysqli_error($conn)]);
            }
    
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to prepare statement: " . mysqli_error($conn)]);
        }
    }
    
    
?>

