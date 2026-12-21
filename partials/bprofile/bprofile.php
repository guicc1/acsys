<?php
// session_start();
// include "../acsys/partials/conn.php";

// Use session variables
$BkeepUserID = $_SESSION['UserID'] ?? '';
$BkeepID = $_SESSION['BkeeperID'] ?? '';
$BusID = $_SESSION['BusinessID'] ?? '';
$ClID = $_SESSION['ClientID'] ?? '';

$bkeepname = $_SESSION['Bkeepname'] ?? '';
$bkeepemail = $_SESSION['Bkeepemail'] ?? '';
$bkpstat = $_SESSION['BkpStat'] ?? ''; 
$bprofilePic = $_SESSION['bprofpic'] ?? '/assets/profile-fill.png';

$client_firstname = $client_middlename = $client_lastname = $client_email = "";
$bkeep_name = $bkeep_email = "";
$businesses = []; // Array to store multiple businesses

if (!empty($ClID) && !empty($BkeepID)) { // Use BkeepID instead of UserID
    $bprofsql = "SELECT 
                    a.ClientID, a.Firstname, a.Middlename, a.Lastname, a.Email,
                    b.UserID, b.BkeeperID, b.BusinessID, b.Bkeepname, b.Bkeepemail,
                    bp.BusinessName, bp.BranchAddress, bp.BranchCode, bp.Category, bp.BusinessTIN 
                FROM accounts a 
                JOIN bkeeper b ON a.ClientID = b.ClientID 
                JOIN businessprofile bp ON b.BusinessID = bp.BusinessID 
                WHERE b.ClientID = ? AND b.BkeeperID = ?"; // Use BkeeperID instead of UserID

    if ($bprofstmt = mysqli_prepare($conn, $bprofsql)) {
        mysqli_stmt_bind_param($bprofstmt, "ss", $ClID, $BkeepID); // Bind BkeeperID instead of UserID
        mysqli_stmt_execute($bprofstmt);
        $bprofresult = mysqli_stmt_get_result($bprofstmt);

        $businesses = []; // Reset businesses array
        while ($row = mysqli_fetch_assoc($bprofresult)) {
            // Store client and bookkeeper info only once
            if (empty($client_firstname)) {
                $client_firstname = htmlspecialchars($row['Firstname'] ?? '');
                $client_middlename = htmlspecialchars($row['Middlename'] ?? '');
                $client_lastname = htmlspecialchars($row['Lastname'] ?? '');
                $client_email = htmlspecialchars($row['Email'] ?? '');

                $bkeep_name = htmlspecialchars($row['Bkeepname'] ?? '');
                $bkeep_email = htmlspecialchars($row['Bkeepemail'] ?? '');
            }

            // Store business details
            $businesses[] = [
                'BusinessName'  => htmlspecialchars($row['BusinessName'] ?? ''),
                'BranchAddress' => htmlspecialchars($row['BranchAddress'] ?? ''),
                'BranchCode'    => htmlspecialchars($row['BranchCode'] ?? ''),
                'Category'      => htmlspecialchars($row['Category'] ?? ''),
                'BusinessTIN'   => htmlspecialchars($row['BusinessTIN'] ?? '')
            ];
        }

        mysqli_stmt_close($bprofstmt);
    } else {
        echo "Query preparation failed: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Missing session data.');</script>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["bkeeper-updtbtn"])) {
    include __DIR__ . "/../cactlogs/c_actlogs.php";

    $BkeepUserID = $_SESSION['UserID'];
    $Bkeepname = $_POST['bkeeper-name'];
    $Bkeepeml = $_POST['bkeeper-email'];
    $Bkeeppass = $_POST['bkeeper-password'];
    $Bkeepcpass = $_POST['bkeeper-confirm-password'];

    // Fetch existing bookkeeper details before update
    $fetchSql = "SELECT Bkeepname, Bkeepemail, Bkeeppass FROM bkeeper WHERE UserID = ?";
    $fetchStmt = $conn->prepare($fetchSql);
    $fetchStmt->bind_param("i", $BkeepUserID);
    $fetchStmt->execute();
    $fetchStmt->bind_result($oldName, $oldEmail, $existingPassword);
    $fetchStmt->fetch();
    $fetchStmt->close();

    // Check if password fields are empty
    if (empty($Bkeeppass) && empty($Bkeepcpass)) {
        $hashed_password = $existingPassword; // Keep existing password
    } else {
        // Password validation
        if ($Bkeeppass !== $Bkeepcpass) {
            echo "<script>
                    alert('Passwords do not match!');
                    history.back(); // Go back to the previous page
                  </script>";
            exit();
        }
        // Hash the new password
        $hashed_password = password_hash($Bkeeppass, PASSWORD_DEFAULT);
    }

    // Prepare update query dynamically (only update changed fields)
    $sqlParts = [];
    $params = [];
    $types = "";

    if (!empty($Bkeepname) && $Bkeepname !== $oldName) {
        $sqlParts[] = "Bkeepname = ?";
        $params[] = $Bkeepname;
        $types .= "s";
    }

    if (!empty($Bkeepeml) && $Bkeepeml !== $oldEmail) {
        $sqlParts[] = "Bkeepemail = ?";
        $params[] = $Bkeepeml;
        $types .= "s";
    }

    if (!empty($Bkeeppass)) {
        $sqlParts[] = "Bkeeppass = ?";
        $params[] = $hashed_password;
        $types .= "s";
    }

    // Execute update only if there are changes
    if (!empty($sqlParts)) {
        $sql = "UPDATE bkeeper SET " . implode(", ", $sqlParts) . " WHERE UserID = ?";
        $params[] = $BkeepUserID;
        $types .= "i";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            // Identify changes for logging
            $changes = [];
            if (!empty($Bkeepname) && $Bkeepname !== $oldName) {
                $changes[] = "Name: $Bkeepname";
            }
            if (!empty($Bkeepeml) && $Bkeepeml !== $oldEmail) {
                $changes[] = "Email: $Bkeepeml";
            }
            if (!empty($Bkeeppass)) {
                $changes[] = "Password: Updated"; // Do not store passwords in logs
            }

            // Convert changes array to string
            $changesText = !empty($changes) ? implode(", ", $changes) : "No changes detected";

            // Activity log
            $ClID = $_SESSION['ClientID'] ?? '';
            $location = "Bookkeeper Profile";
            $action = "Updated Bookkeeper Profile";

            addActivityLog($conn, $ClID, $BkeepUserID, $Bkprole, $UserRole, $location, $action, $changesText);

            echo "<script>
            sessionStorage.setItem('showRemind', 'true'); // Set flag before refresh
            window.location.href = 'bkeepprof.php'; // Refresh AFTER fadeout
            </script>";
        } else {
            echo "<script>
                    alert('Error updating profile.');
                    history.back(); // Go back if there's an error
                  </script>";
        }
        $stmt->close();
    } else {
        echo "<script>
        alert('No changes made.');
        window.location.href = 'bkeepprof.php';
        </script>";
    }
}























// Handle Update Request
if (isset($_POST['bkeepprof-update'])) {
    $fullname = trim($_POST['bkeep-fullname']);
    $email = trim($_POST['bkeep-email']);
    $bkeeppword = trim($_POST['bkeep-pword']);

    // Validate required fields
    if (empty($fullname) || empty($email) || empty($bkeeppword)) {
        echo "<script>alert('Please fill all fields before updating.'); window.history.back();</script>";
        exit();
    }

    $hashedPassword = password_hash($bkeeppword, PASSWORD_BCRYPT);
    $BkeepID = $_SESSION['BkeeperID']; // Ensure this is set correctly

    // Fetch current profile picture
    $query = "SELECT profpic FROM bkeeper WHERE BkeeperID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $BkeepID);
    $stmt->execute();
    $stmt->bind_result($currentProfilePic);
    $stmt->fetch();
    $stmt->close();

    // Handle profile picture upload
    $profilePicPath = $currentProfilePic; // Default to existing image
    if (!empty($_FILES['bkeep-profile']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES['bkeep-profile']['name']);
        $targetFilePath = $targetDir . time() . "_" . $fileName; // Prevent duplicate names
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $validExtensions)) {
            if (move_uploaded_file($_FILES['bkeep-profile']['tmp_name'], $targetFilePath)) {
                $profilePicPath = $targetFilePath;
            } else {
                echo "<script>alert('Error uploading profile picture.'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid image format. Only JPG, JPEG, PNG, and GIF are allowed.'); window.history.back();</script>";
            exit();
        }
    }

    // Split fullname into first, middle, and last names

    // Update database
    $updateSQL = "UPDATE bkeeper SET bkeepname = ?, Bkeepemail = ?, Bkeepass = ?, bprofpic = ? WHERE BkeeperID = ?";
    $updateStmt = $conn->prepare($updateSQL);
    $updateStmt->bind_param("sssss", $fullname , $email, $hashedPassword, $profilePicPath, $BkeepID);

    if ($updateStmt->execute()) {
        // Update session data
        $_SESSION['Bkeepname'] = $fullname;
        $_SESSION['Bkeepemail'] = $email;
        $_SESSION['bprofpic'] = $profilePicPath; // Store updated image path

        // Log the update action
        $location = "Bookkeeper Profile Page";
        $action = "Updated Profile";
        $changes = "$fname $mname $lname ($email)";
        addActivityLog($conn, $adminID, $location, $action, $changes);

        echo "<script>
                alert('Profile updated successfully');
                window.location.href = window.location.href;
              </script>";
    } else {
        echo "<script>alert('Update failed: " . $conn->error . "');</script>";
    }

    $updateStmt->close();


}
$conn->close();





?>