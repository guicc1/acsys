<?php
 include("../conn.php");
 if (isset($_POST['clientID'])) {
    $clientID = $_POST['clientID'];

    // Query para kunin ang businesses ng client kasama ang BranchCode
    $query = "SELECT BusinessID, BusinessName, BranchCode FROM `businessprofile` WHERE `ClientID` = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $clientID); // "s" dahil string ang ClientID
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $businessID = $row["BusinessID"];
            $businessName = $row["BusinessName"];
            $branchCode = $row["BranchCode"];

            // Output option with BusinessName - BranchCode
            echo "<option value='$businessName'>$businessName - $branchCode</option>";
        }
    } else {
        echo "<option value=''>No Business Found</option>";
    }
}





session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["businessName"]) && isset($_POST["dates"])) {
    $_SESSION["selectedBusiness"] = $_POST["businessName"];
    $_SESSION["dates"] = $_POST["dates"];   
}

?>