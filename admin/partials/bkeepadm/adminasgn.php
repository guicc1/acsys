<?php
session_start();
include "../conn.php";

$AdminID = $_SESSION['user_id'] ?? '';

if (empty($AdminID)) {
    echo json_encode(["status" => "error", "message" => "Client ID is not set in the session."]);
    exit;
}

if (isset($_POST['bkeepsave'])) {
    include __DIR__ . "/../actlog/actlogf.php";
    $bkeepid = $_POST['bkeep-business'];  // BusinessID to set
    $bkeeperids = $_POST['bkeeperids'];  // Bookkeeper ID to update

    // If not assigned, proceed with the update
    $sql = "UPDATE bkeeper SET BusinessID = ? WHERE UserID = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $bkeepid, $bkeeperids);

        if (mysqli_stmt_execute($stmt)) {
            $userID = $_SESSION['user_id'];
            $location = "Bookkeeper Page";
            $action = "Assigned Business";
            $changes = "Assigned BusinessID: $bkeepid to BookkeeperID: $bkeeperids";
            addActivityLog($conn, $userID, $location, $action, $changes);
            echo "<script>
                alert('Business assigned successfully.');
                window.location.href = '/admin/bkeep.php';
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


// if (isset($_POST['bkeep-business'], $_POST['bkeeperids'])) {
//     $bkeepid = $_POST['bkeep-business'];  // BusinessID to check
//     $bkeeperids = $_POST['bkeeperids'];  // Bookkeeper ID to check

//     // Check if the bookkeeper is already assigned
//     $checkSql = "SELECT BusinessID FROM bkeeper WHERE UserID = ? AND BusinessID = ?";
//     $checkStmt = mysqli_prepare($conn, $checkSql);

//     if ($checkStmt) {
//         mysqli_stmt_bind_param($checkStmt, "ss", $bkeeperids, $bkeepid);
//         mysqli_stmt_execute($checkStmt);
//         mysqli_stmt_store_result($checkStmt);

//         if (mysqli_stmt_num_rows($checkStmt) > 0) {
//             echo "exists"; // Send response to AJAX
//         } else {
//             echo "available"; // Send response if available
//         }

//         mysqli_stmt_close($checkStmt);
//     }

// }

?>