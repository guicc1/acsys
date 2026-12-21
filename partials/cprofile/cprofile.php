<?php
// session_start();
// include "../acsys/partials/conn.php";


$ClientID = $_SESSION['ClientID'] ?? '';
$BkeepUserID = $_SESSION['UserID'] ?? '';



if (!empty($ClientID)) {
    $query = "SELECT 
                a.ClientID, a.Firstname, a.Middlename, a.Lastname, a.Email, a.Password, a.suffix, a.user_role, a.status,
                p.CProfileID, p.TIN, p.Contact, p.DateStart, p.DateEnd, p.Validity, p.File, p.clientpic,
                b.BusinessID, b.BusinessName, b.BranchAddress, b.BranchCode, b.Category, b.BusinessTIN 
            FROM accounts a
            LEFT JOIN profile p ON a.ClientID = p.ClientID
            LEFT JOIN businessprofile b ON a.ClientID = b.ClientID
            WHERE a.ClientID = ?;";
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $ClientID);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        $userData = mysqli_fetch_assoc($result); // Fetch the first row separately
        
        $businesses = [];
        if ($userData) {
            $businesses[] = $userData; // Store the first row
        }
        
        while ($row = mysqli_fetch_assoc($result)) {
            $businesses[] = $row; // Store remaining rows
        }
        
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['update-clientsbtn'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";
    
    // Ensure database connection
    if (!isset($conn)) {
        die("<script>alert('Database connection error.');</script>");
    }

    // Get ClientID from session or post
    $ClientID = $_POST['clientID'] ?? $_SESSION['ClientID'] ?? null;
    if (!$ClientID) {
        echo "<script>alert('Invalid client ID.'); window.history.back();</script>";
        exit();
    }

    // Trim input values
    $cltin = trim($_POST['clienttin']);
    $cllname = trim($_POST['clientlname']);
    $clfname = trim($_POST['clientfname']);
    $clmname = trim($_POST['clientmname']);
    $clsuffixes = trim($_POST['clsuffixes']);
    $clcontact = trim($_POST['clientcontact']);
    $cleml = trim($_POST['clienteml']);
    $clpsw = trim($_POST['clientpsw']);
    $clds = trim($_POST['clientds']);
    $clde = trim($_POST['clientde']);
    $clval = trim($_POST['clientval']);

    // Validate required fields
    if (empty($cllname) || empty($cleml) || empty($clmname) || empty($cltin) || empty($clcontact)) {
        echo "<script>alert('Please fill all required fields before updating.'); window.history.back();</script>";
        exit();
    }

    // Fetch the current client details before update
    $query = $conn->prepare("SELECT p.clientpic, a.Password, a.Firstname, a.Lastname, a.Middlename, a.Email, a.suffix, 
                                p.TIN, p.Contact, p.DateStart, p.DateEnd, p.Validity 
                                FROM profile p 
                                LEFT JOIN accounts a ON p.ClientID = a.ClientID 
                                WHERE p.ClientID = ?");
    $query->bind_param("s", $ClientID);
    $query->execute();
    $result = $query->get_result();
    $row = $result->fetch_assoc();
    $query->close();

    if (!$row) {
        echo "<script>alert('Client not found.'); window.history.back();</script>";
        exit();
    }

    $existingClientPic = $row['clientpic'] ?? "clientpic/default.png";

    // Handle File Upload
    $targetDir = "clientpic/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $clientpic = $existingClientPic;
    if (isset($_FILES["avatar-upload"]) && $_FILES["avatar-upload"]["error"] === UPLOAD_ERR_OK) {
        $clientProfile = "Client_" . $ClientID . "_" . time();
        $fileType = strtolower(pathinfo($_FILES["avatar-upload"]["name"], PATHINFO_EXTENSION));
        $targetFilePath = $targetDir . $clientProfile . "." . $fileType;
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["avatar-upload"]["tmp_name"], $targetFilePath)) {
                $clientpic = $targetFilePath;
                $_SESSION['clientpic'] = $clientpic;

                if ($existingClientPic !== "clientpic/default.png" && file_exists($existingClientPic)) {
                    unlink($existingClientPic);
                }
            } else {
                echo "<script>alert('Error uploading the file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, JPEG, PNG, and GIF allowed.');</script>";
        }
    }

    // Prepare update query dynamically
    $sqlParts = [];
    $params = [];
    $types = "";
    $changes = [];

    if ($cllname !== $row['Lastname']) {
        $sqlParts[] = "a.Lastname = ?";
        $params[] = $cllname;
        $types .= "s";
        $changes[] = "Lastname: $cllname";
    }

    if ($clfname !== $row['Firstname']) {
        $sqlParts[] = "a.Firstname = ?";
        $params[] = $clfname;
        $types .= "s";
        $changes[] = "Firstname: $clfname";
    }

    if ($clmname !== $row['Middlename']) {
        $sqlParts[] = "a.Middlename = ?";
        $params[] = $clmname;
        $types .= "s";
        $changes[] = "Middlename: $clmname";
    }
    if ($cleml !== $row['Email']) {
        $sqlParts[] = "a.Email = ?";
        $params[] = $cleml;
        $types .= "s";
        $changes[] = "Email: $cleml";
    }
    if ($clsuffixes !== $row['suffix']) {
        $sqlParts[] = "a.suffix = ?";
        $params[] = $clsuffixes;
        $types .= "s";
        $changes[] = "Suffix: $clsuffixes";
    }
    if ($cltin !== $row['TIN']) {
        $sqlParts[] = "p.TIN = ?";
        $params[] = $cltin;
        $types .= "s";
        $changes[] = "TIN: $cltin";
    }
    if ($clcontact !== $row['Contact']) {
        $sqlParts[] = "p.Contact = ?";
        $params[] = $clcontact;
        $types .= "s";
        $changes[] = "Contact: $clcontact";
    }
    if ($clds !== $row['DateStart']) {
        $sqlParts[] = "p.DateStart = ?";
        $params[] = $clds;
        $types .= "s";
        $changes[] = "Date Start: $clds";
    }
    if ($clde !== $row['DateEnd']) {
        $sqlParts[] = "p.DateEnd = ?";
        $params[] = $clde;
        $types .= "s";
        $changes[] = "Date End: $clde";
    }
    if ($clval !== $row['Validity']) {
        $sqlParts[] = "p.Validity = ?";
        $params[] = $clval;
        $types .= "s";
        $changes[] = "Validity: $clval";
    }
    if (!empty($clpsw)) {
        $sqlParts[] = "a.Password = ?";
        $params[] = password_hash($clpsw, PASSWORD_BCRYPT);
        $types .= "s";
        $changes[] = "Password updated";
    }
    if ($clientpic !== $existingClientPic) {
        $sqlParts[] = "p.clientpic = ?";
        $params[] = $clientpic;
        $types .= "s";
        $changes[] = "Profile picture updated";
    }

    if (!empty($sqlParts)) {
        $updateSQL = "UPDATE accounts a 
                      LEFT JOIN profile p ON a.ClientID = p.ClientID 
                      SET " . implode(", ", $sqlParts) . " 
                      WHERE a.ClientID = ?";
        $params[] = $ClientID;
        $types .= "s";

        $updateStmt = $conn->prepare($updateSQL);
        $updateStmt->bind_param($types, ...$params);

        if ($updateStmt->execute()) {
            $_SESSION['clientpic'] = $clientpic;

            // Activity Logging
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Client Page";
            $action = "Updated Client Profile";
            $changesText = !empty($changes) ? implode(", ", $changes) : "No changes detected";
            addActivityLog($conn, $ClID, $ClientID, $Bkprole, $UserRole, $location, $action, $changesText);

            echo "<script>
            alert('Client profile updated successfully.');
            window.location.href = '/profiles.php';
            </script>";
        } else {
            echo "<script>alert('Update failed: " . $conn->error . "');</script>";
        }
        $updateStmt->close();
    } else {
        echo "<script>alert('No changes made.'); window.location.href = window.location.href;</script>";
    }
}


// FOR BUSINESS INFORMATION UPDATE 
if (isset($_POST['busupdate-btn'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";

    if (!isset($conn)) {
        die("<script>alert('Database connection error.');</script>");
    }

    $businessID = $_POST['BusinessID'] ?? '';
    $bclientID = $_POST['BclientID'] ?? '';
    $businessName = trim($_POST['businessName'] ?? '');
    $businessAddress = trim($_POST['businessAddress'] ?? '');
    $branchCode = trim($_POST['branchCode'] ?? '');
    $category = trim($_POST['Category'] ?? '');
    $businessTIN = trim($_POST['BusinessTIN'] ?? '');

    if (empty($businessID)) {
        echo "<script>alert('Invalid business ID.'); window.history.back();</script>";
        exit();
    }

    $fetchSql = "SELECT BusinessName, BranchAddress, BranchCode, Category, BusinessTIN FROM businessprofile WHERE BusinessID = ?";
    $fetchStmt = $conn->prepare($fetchSql);
    $fetchStmt->bind_param("s", $businessID);
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();
    $row = $result->fetch_assoc();
    $fetchStmt->close();

    if (!$row) {
        echo "<script>alert('Business not found.'); window.history.back();</script>";
        exit();
    }

    $sqlParts = [];
    $params = [];
    $types = "";
    $changes = [];

    if ($businessName !== $row['BusinessName']) {
        $sqlParts[] = "BusinessName = ?";
        $params[] = $businessName;
        $types .= "s";
        $changes[] = "Business Name: $businessName";
    }
    if ($businessAddress !== $row['BranchAddress']) {
        $sqlParts[] = "BranchAddress = ?";
        $params[] = $businessAddress;
        $types .= "s";
        $changes[] = "Address: $businessAddress";
    }
    if ($branchCode !== $row['BranchCode']) {
        $sqlParts[] = "BranchCode = ?";
        $params[] = $branchCode;
        $types .= "s";
        $changes[] = "Branch Code: $branchCode";
    }
    if ($category !== $row['Category']) {
        $sqlParts[] = "Category = ?";
        $params[] = $category;
        $types .= "s";
        $changes[] = "Category: $category";
    }
    if ($businessTIN !== $row['BusinessTIN']) {
        $sqlParts[] = "BusinessTIN = ?";
        $params[] = $businessTIN;
        $types .= "s";
        $changes[] = "Business TIN: $businessTIN";
    }

    if (!empty($sqlParts)) {
        $updateSQL = "UPDATE businessprofile SET " . implode(", ", $sqlParts) . " WHERE BusinessID = ?";
        $params[] = $businessID;
        $types .= "s";

        $updateStmt = $conn->prepare($updateSQL);
        $updateStmt->bind_param($types, ...$params);

        if ($updateStmt->execute()) {
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Business Profile Page";
            $action = "Updated Business Profile";
            $changesText = !empty($changes) ? implode(", ", $changes) : "No changes detected";

            addActivityLog($conn, $ClID, $bclientID, $Bkprole, $UserRole, $location, $action, $changesText);

            echo "<script>alert('Business profile updated successfully.'); window.location.href = 'profiles.php';</script>";
        } else {
            echo "<script>alert('Update failed: " . $conn->error . "');</script>";
        }
        $updateStmt->close();
    } else {
        echo "<script>alert('No changes made.'); window.location.href = 'profiles.php';</script>";
    }
}

// FOR MODAL ADD BUSINESS 
if (isset($_POST['addbus-btn'])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";
    // Retrieve and sanitize form data
    $addclientsid = trim($_POST['busclientid']);
    $addbusiness = trim($_POST['Busname']);
    $addaddress = trim($_POST['Busadd']);
    $addbranch = trim($_POST['Busbcode']);
    $addcategory = trim($_POST['Buscat']);
    $addbtin = isset($_POST['Bustin']) ? trim($_POST['Bustin']) : NULL;

    // Generate Business ID (4 random letters + 2 digits)
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $BusinessID = substr(str_shuffle($letters), 0, 4) . rand(10, 99);

    // Prepare SQL statement
    $sql = "INSERT INTO businessprofile (BusinessID, ClientID, BusinessName, BranchAddress, BranchCode, Category, BusinessTIN) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        // Bind all parameters correctly
        mysqli_stmt_bind_param($stmt, "sssssss", $BusinessID, $addclientsid, $addbusiness, $addaddress, $addbranch, $addcategory, $addbtin);
        
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Page";
            $action = "Added Bookkeeper";
            $changes = "Added Bookkeeper";

            addActivityLog($conn, $ClID, $bkeepID, $Bkprole, $UserRole, $location, $action, $changesText);
            echo "<script>
                alert('Business has been added successfully.');
                window.location.href = 'profiles.php';
            </script>";
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }

        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Failed to prepare statement: " . mysqli_error($conn);
    }

    // Close database connection
    mysqli_close($conn);
}


// For Delete Business 
if (isset($_POST['confirm_delete'])) {
    $businessID = $_POST['BusinessID'] ?? '';

    if (!empty($businessID)) {
        // Prepare DELETE query
        $deleteQuery = "DELETE FROM businessprofile WHERE BusinessID = ?";
        $stmt = mysqli_prepare($conn, $deleteQuery);
        mysqli_stmt_bind_param($stmt, "s", $businessID);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
                    alert('Business profile deleted successfully');
                    window.location.href = 'profiles.php';
                  </script>";
        } else {
            echo "<script>alert('Delete failed: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Invalid Business ID');</script>";
    }
}

// Show confirmation dialog if delete button is clicked
if (isset($_POST['deletebus-btn'])) {
    $businessID = $_POST['BusinessID'] ?? '';
    echo "
        <script>
            var confirmation = confirm('Are you sure you want to delete this business?');
            if (confirmation) {
                document.write('<form method=\"POST\" action=\"profiles.php\" id=\"deleteForm\">');
                document.write('<input type=\"hidden\" name=\"BusinessID\" value=\"$businessID\">');
                document.write('<input type=\"hidden\" name=\"confirm_delete\">');
                document.write('</form>');
                document.getElementById('deleteForm').submit();
            } else {
                window.history.back();
            }
        </script>
    ";
    exit; // Stop further execution so it only shows the confirmation
}



?>