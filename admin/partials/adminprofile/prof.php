<?php
session_start();
include "../partials/conn.php";

$adminID = $_SESSION['user_id'] ?? '';
$lastname = $_SESSION['lastname'] ?? '';
$firstname = $_SESSION['firstname'] ?? '';
$middlename = $_SESSION['middlename'] ?? '';
$email = $_SESSION['email'] ?? '';
$password = $_SESSION['password'] ?? ''; 
$profilePic = $_SESSION['profpic'] ?? '/assets/profile-fill.png';

// Handle Update Request
if (isset($_POST['admin-update'])) {
    include __DIR__ . "/../actlog/actlogf.php";

    $lname = trim($_POST['admin-lname']);
    $email = trim($_POST['admin-email']);
    $fname = trim($_POST['admin-fname']);
    $adminpword = trim($_POST['admin-pword']);
    $mname = trim($_POST['admin-mname']);

    if (empty($lname) || empty($email) || empty($fname) || empty($mname)) {
        echo "<script>alert('Please fill all fields before updating.'); window.history.back();</script>";
        exit();
    }

    $adminID = $_SESSION['user_id']; // Ensure this is set correctly

    // ✅ Fetch existing password and profile picture from the database
    $query = "SELECT Password, profpic FROM accounts WHERE ClientID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $adminID);
    $stmt->execute();
    $stmt->bind_result($existingPassword, $currentProfilePic);
    $stmt->fetch();
    $stmt->close();

    $hashedPassword = !empty($adminpword) ? password_hash($adminpword, PASSWORD_BCRYPT) : $existingPassword;

    // Handle profile picture upload
    $profilePicPath = $currentProfilePic; // Retain existing image by default
    if (!empty($_FILES['admin-profile']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES['admin-profile']['name']);
        $targetFilePath = $targetDir . time() . "_" . $fileName; // Prevent duplicate names
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $validExtensions)) {
            if (move_uploaded_file($_FILES['admin-profile']['tmp_name'], $targetFilePath)) {
                $profilePicPath = $targetFilePath;
            } else {
                echo "<script>alert('Error uploading profile picture.');</script>";
            }
        } else {
            echo "<script>alert('Invalid image format. Only JPG, JPEG, PNG, and GIF are allowed.');</script>";
            exit();
        }
    }

    $updateSQL = "UPDATE accounts SET Lastname = ?, Email = ?, Firstname = ?, Password = ?, Middlename = ?, profpic = ? WHERE ClientID = ?";
    $updateStmt = $conn->prepare($updateSQL);
    $updateStmt->bind_param("sssssss", $lname, $email, $fname, $hashedPassword, $mname, $profilePicPath, $adminID);

    if ($updateStmt->execute()) {
        $_SESSION['lastname'] = $lname;
        $_SESSION['email'] = $email;
        $_SESSION['firstname'] = $fname;
        $_SESSION['middlename'] = $mname;
        $_SESSION['profpic'] = $profilePicPath;

        $location = "Admin Profile Page";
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

?>