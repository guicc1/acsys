<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/../../partials/conn.php";

//********************************** Clients Module Function ********************************

$clientsql = "SELECT 
    a.ClientID, 
    CONCAT(a.Firstname, ' ', COALESCE(a.Middlename, ''), ' ', a.Lastname) AS Fullname, 
    a.Firstname, 
    a.Middlename, 
    a.Lastname, 
    a.suffix,
    a.Email, 
    p.clientpic,  
    p.CProfileID,
    COALESCE(p.DateStart, '') AS DateStart, 
    COALESCE(p.DateEnd, '') AS DateEnd, 
    COALESCE(p.Validity, 'N/A') AS Validity, 
    COALESCE(p.TIN, 'N/A') AS TIN,
    COALESCE(p.Contact, 'N/A') AS Contact,  
    b.BusinessID,
    COALESCE(b.BusinessName, 'N/A') AS BusinessName,
    COALESCE(b.BranchAddress, 'N/A') AS BranchAddress,
    COALESCE(b.BranchCode, 'N/A') AS BranchCode,
    COALESCE(b.Category, 'N/A') AS Category,
    COALESCE(b.BusinessTIN, 'N/A') AS BusinessTIN
FROM accounts a
LEFT JOIN profile p ON a.ClientID = p.ClientID
LEFT JOIN businessprofile b ON a.ClientID = b.ClientID  
WHERE a.user_role = '2' AND a.status = '2' OR a.status = '1'";

$clientresult = $conn->query($clientsql);



// Add business function with activity log and BusinessID generation
if (isset($_POST['add-business'])) {
    $clientID = $_POST['client-ids'];
    $businessName = $_POST['add-business-name'];
    $businessAddress = $_POST['add-business-address'];
    $branchCode = $_POST['add-branch-code'];
    $category = $_POST['addbusiness-category'];
    $businessTIN = $_POST['addbusiness-tin-value'];

    // Generate unique BusinessID
    $datePrefix = date('Ymd');
    $randomSuffix = strtoupper(substr(uniqid(), -6));
    $businessID = "BID-{$datePrefix}-{$randomSuffix}";

    // Insert into businessprofile
    $sql = "INSERT INTO businessprofile (BusinessID, ClientID, BusinessName, BranchAddress, BranchCode, Category, BusinessTIN) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $businessID, $clientID, $businessName, $businessAddress, $branchCode, $category, $businessTIN);

    if ($stmt->execute()) {
        // Activity logging
        $userID = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'superadmin';
        $location = "Business Profile Page";
        $action = "Added New Business";
        $changes = "Added business '$businessName' (ID: $businessID) for Client ID '$clientID'";

        $logSQL = "INSERT INTO actlogs (UsersID, Location, Action, Changes) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logSQL);
        $logStmt->bind_param("ssss", $userID, $location, $action, $changes);
        $logStmt->execute();

        echo "<script>alert('Business added successfully with ID: $businessID'); window.location.href='/admin/clients.php';</script>";
    } else {
        echo "<script>alert('Error adding business: " . $stmt->error . "');</script>";
    }
}


// Update business function with proper activity logging
if (isset($_POST['update-btn'])) {
    $businessID = $_POST['bussID'];
    $clientID = $_POST['clientsID'];
    $newBusinessName = $_POST['businessName'];
    $newBranchAddress = $_POST['branchAddress'];
    $newCategory = $_POST['modal-category'];
    $newBranchCode = $_POST['branchCode'];
    $newBusinessTIN = $_POST['businessTIN'];

    // Identify user or superadmin
    $actor = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'superadmin';

    // Get current data
    $getCurrentQuery = "SELECT BusinessName, BranchAddress, Category, BranchCode, BusinessTIN 
                        FROM businessprofile 
                        WHERE BusinessID = ? AND ClientID = ?";
    $currentStmt = $conn->prepare($getCurrentQuery);
    $currentStmt->bind_param("si", $businessID, $clientID);
    $currentStmt->execute();
    $currentResult = $currentStmt->get_result();

    if ($currentResult->num_rows > 0) {
        $currentData = $currentResult->fetch_assoc();
        $changes = [];

        if ($currentData['BusinessName'] != $newBusinessName) {
            $changes[] = "BusinessName: '{$currentData['BusinessName']}' → '$newBusinessName'";
        }
        if ($currentData['BranchAddress'] != $newBranchAddress) {
            $changes[] = "BranchAddress: '{$currentData['BranchAddress']}' → '$newBranchAddress'";
        }
        if ($currentData['Category'] != $newCategory) {
            $changes[] = "Category: '{$currentData['Category']}' → '$newCategory'";
        }
        if ($currentData['BranchCode'] != $newBranchCode) {
            $changes[] = "BranchCode: '{$currentData['BranchCode']}' → '$newBranchCode'";
        }
        if ($currentData['BusinessTIN'] != $newBusinessTIN) {
            $changes[] = "BusinessTIN: '{$currentData['BusinessTIN']}' → '$newBusinessTIN'";
        }

        // Only proceed if there are changes
        if (!empty($changes)) {
            // Update query
            $updateQuery = "UPDATE businessprofile 
                            SET BusinessName = ?, BranchAddress = ?, Category = ?, BranchCode = ?, BusinessTIN = ? 
                            WHERE BusinessID = ? AND ClientID = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("ssssssi", $newBusinessName, $newBranchAddress, $newCategory, $newBranchCode, $newBusinessTIN, $businessID, $clientID);

            if ($updateStmt->execute()) {
                // Log the action
                $changesText = implode(', ', $changes);
                $location = "Client Business Page";
                $action = "Updated Business Details";

                $logQuery = "INSERT INTO actlogs (UsersID, Location, Action, Changes) VALUES (?, ?, ?, ?)";
                $logStmt = $conn->prepare($logQuery);
                $logStmt->bind_param("ssss", $actor, $location, $action, $changesText);
                $logStmt->execute();

                // Optional: Success feedback
                $_SESSION['success'] = "Business profile updated successfully.";
            } else {
                $_SESSION['error'] = "Failed to update business profile.";
            }
        } else {
            $_SESSION['info'] = "No changes were made.";
        }
    } else {
        $_SESSION['error'] = "Business record not found.";
    }

    // Redirect back or wherever needed
    header("Location: ../somepage.php"); // Update with actual redirect
    exit();
}

// Disabled Account Function
if (isset($_POST['client-disablebtn'])) {
    include __DIR__ . "/../actlog/actlogf.php";

    // Retrieve client ID
    $clientID = $_POST['clientsID'];

    // Update only the status column
    $sql = "UPDATE accounts SET status = 'Disabled' WHERE ClientID = ?";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $clientID);

        if (mysqli_stmt_execute($stmt)) {
            // Logging part
            $userID = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'superadmin';
            $location = "Business Profile Page";
            $action = "Disabled Business Account";
            $changes = "Client ID '$clientID' account status changed to 'Disabled'.";

            addActivityLog($conn, $userID, $location, $action, $changes);

            echo "<script>
                alert('The client account has been disabled successfully.');
                window.location.href = 'clients.php';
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

