<?php
include "../acsys/partials/conn.php";


$BkeepID = $_SESSION['BkeeperID'] ?? '';
$BusID = $_SESSION['BusinessID'] ?? '';
$Bkprole = $_SESSION['BkpRole'] ?? '';
$UserRole = $_SESSION['user_role'] ?? '';
$bkeepname = $_SESSION['Bkeepname'] ?? '';
$bkeepemail = $_SESSION['Bkeepemail'] ?? '';
$bkpstat = $_SESSION['BkpStat'] ?? ''; 
$bprofilePic = $_SESSION['bprofpic'] ?? '/assets/profile-fill.png';

// Debugging: Check if session user_id exists
// if (!isset($_SESSION['user_id'])) {
//     echo "Session user_id is not set in actlogf.php.<br>";
// } else {
//     echo "Session user_id is set: " . $_SESSION['user_id'] . "<br>";
// }

$ClID = $_SESSION['ClientID'] ?? '';
$BkeepUserID = $_SESSION['UserID'] ?? '';
function addActivityLog($conn, $ClID, $BkeepUserID, $Bkprole, $UserRole, $location, $action, $changes) {
    // Determine the correct UsersID to log
    if ($Bkprole == 3) {
        $UsersID = $BkeepUserID;  // Bookkeeper's UserID from the bkeeper table
    } elseif ($UserRole == 2) {
        $UsersID = $ClID;  // Client's ClientID from the accounts table
    } else {
        return; // If the role is neither, do not log anything
    }

    // Insert activity log
    $sql = "INSERT INTO actlogs (UsersID, Location, Action, Changes, `Date`) 
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssss", $UsersID, $location, $action, $changes);
        
        if (!$stmt->execute()) {
            error_log("Error executing statement: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("Error in preparing statement: " . $conn->error);
    }
}

$actlogssql = "
  SELECT 
    a.LogID,  
    a.UsersID, 
    CONCAT(acc.Firstname, ' ', acc.Middlename, ' ', acc.Lastname) AS FullName, 
    acc.Email, 
    COALESCE(ur_acc.user_role, ur_bk.user_role, 'Unknown') AS user_role, 
    bk.Bkeepname, 
    COALESCE(ur_bk.user_role, 'Unknown') AS Bkrole,  
    bk.Bkeepemail, 
    a.Location, 
    a.Action, 
    a.Changes, 
    a.Date
FROM actlogs a
LEFT JOIN accounts acc ON a.UsersID = acc.ClientID  
LEFT JOIN userrole ur_acc ON acc.user_role = ur_acc.roleid  

-- Join Bkeeper (Users who are bookkeepers)
LEFT JOIN Bkeeper bk ON a.UsersID = bk.UserID  
LEFT JOIN userrole ur_bk ON bk.Bkrole = ur_bk.roleid  

WHERE bk.ClientID = '$ClID' OR acc.ClientID = '$ClID';
";
$result = $conn->query($actlogssql);

date_default_timezone_set('Asia/Manila'); 


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_log"])) {
    $LogID = $_POST["delete_log"];

    $stmt = $conn->prepare("DELETE FROM actlogs WHERE LogID = ?");
    $stmt->bind_param("i", $LogID);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }

    $stmt->close();
    exit(); // ✅ Prevents further output
}
?>
