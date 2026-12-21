<?php
// Ensure session is started if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . "/../../partials/conn.php";

function addActivityLog($conn, $userID, $location, $action, $changes) {
    // Check if userID is provided
    if (!$userID) {
        error_log("Error: User ID not provided for activity log");
        return false;
    }
    
    $sql = "INSERT INTO actlogs (UsersID, Location, Action, Changes, `Date`) 
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssss", $userID, $location, $action, $changes);
        
        $result = $stmt->execute();
        if (!$result) {
            error_log("Error executing activity log statement: " . $stmt->error);
            $stmt->close();
            return false;
        }
        $stmt->close();
        return true;
    } else {
        error_log("Error in preparing activity log statement: " . $conn->error);
        return false;
    }
}
// Default query to fetch all activity logs (non-archived, status is NULL or 0)
$sql = "SELECT 
            al.LogID, 
            al.UsersID, 
            CONCAT(a.Firstname, ' ', a.Middlename, ' ', a.Lastname) AS FullName, 
            a.Email, 
            a.user_role, 
            al.Location, 
            al.Action, 
            al.Changes, 
            al.Date,
            al.status
        FROM 
            actlogs al
        LEFT JOIN 
            accounts a ON al.UsersID = a.ClientID
        WHERE 
            al.status IS NULL OR al.status = 0
        ORDER BY 
            al.Date DESC";



// Check if we're viewing archived logs
if (isset($_GET['view']) && $_GET['view'] == 'archived') {
    $sql = "SELECT 
                al.LogID, 
                al.UsersID, 
                CONCAT(a.Firstname, ' ', a.Middlename, ' ', a.Lastname) AS FullName, 
                a.Email, 
                a.user_role, 
                al.Location, 
                al.Action, 
                al.Changes, 
                al.Date,
                al.status
            FROM 
                actlogs al
            LEFT JOIN 
                accounts a ON al.UsersID = a.ClientID
            WHERE 
                al.status = 1
            ORDER BY 
                al.Date DESC";
}

$result = $conn->query($sql);

// Check for errors
if (!$result) {
    die("Query failed: " . $conn->error);
}

// Process archive action if submitted
if (isset($_POST['archive_log']) && isset($_POST['log_id'])) {
    $logId = $_POST['log_id'];
    $updateSql = "UPDATE actlogs SET status = 1 WHERE LogID = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("i", $logId);
    
    if ($stmt->execute()) {
        // Redirect to refresh the page
        header("Location: actlogs.php");
        exit;
    } else {
        echo "Error archiving log: " . $conn->error;
    }
}

// Process unarchive action if submitted
if (isset($_POST['unarchive_log']) && isset($_POST['log_id'])) {
    $logId = $_POST['log_id'];
    $updateSql = "UPDATE actlogs SET status = 0 WHERE LogID = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("i", $logId);
    
    if ($stmt->execute()) {
        // Redirect to refresh the page
        header("Location: actlogs.php?view=archived");
        exit;
    } else {
        echo "Error unarchiving log: " . $conn->error;
    }
}

// Determine current view
$isArchiveView = isset($_GET['view']) && $_GET['view'] == 'archived';
?>