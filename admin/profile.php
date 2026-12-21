<?php

include "partials/adminprofile/prof.php";
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: adminlogin.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>
        Admin - Profile
    </title>
   
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/profile/profile.css"/>
    <script src="resources/scripts/profile/profile.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

    <style>
        span.switcher{
            opacity: 0 !important;
        }
    </style>

    <div class="main-cont">
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Admin Profile
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont">
        <div class="adminfrofile-cont">

<!-- ADMIN PROFILE HEADER -->


        <!-- ADMIN PROFILE PERSONAL INFO CONT -->

        <div class="adminprof-personalinfo-cont">
        <!-- Header -->
        <div class="personalinfo-cont-header">
        <form action="profile.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="adminID" value="<?php echo htmlspecialchars($adminID); ?> ?>">
        <h3>Personal Information</h3>
        </div>

        <div class="adminprof-content">
        <!-- Profile Picture -->
        <div class="adminprof-profilepic-left">
        <img src="<?= htmlspecialchars($profilePic) ?>" class="admin-profile" alt="Profile Picture" id="profileImage">
            <div class="add-profile-overlay">Add Profile</div>
            <input type="file" name="admin-profile" id="admin-profile" accept="image/*" style="display: none;">
        </div>

        <!-- Information Fields -->
        <div class="adminprof-info">
            <div class="adminprof-info-item">
                <label>Last Name:</label>
                <input type="text" name="admin-lname" id="admin-lname" value="<?php echo htmlspecialchars($lastname); ?>" disabled >
            </div>

            <div class="adminprof-info-item">
                <label>Email:</label>
                <input type="text" name="admin-email" id="admin-email" value="<?php echo htmlspecialchars($email); ?>" disabled>
            </div>

            <div class="adminprof-info-item">
                <label>First Name:</label>
                <input type="text" name="admin-fname" id="admin-name"value="<?php echo htmlspecialchars($firstname); ?>" disabled>
            </div>

            <div class="adminprof-info-item">
                <label>Password:</label>
                <input type="password" name="admin-pword" id="admin-pword" value="<?php echo htmlspecialchars($password); ?>" placeholder="********" disabled>
            </div>

            <div class="adminprof-info-item">
                <label>Middle Name:</label>
                <input type="text" name="admin-mname"  id="admin-mname" value="<?php echo htmlspecialchars($middlename); ?>" disabled>
            </div>
        </div>
        </div>

        <!-- Edit Button -->
        <div class="adminprof-editbtn">
        <button type="button" name="admin-edit" id="admin-edit">Edit</button>
        <button type="submit" class="admin-update" name="admin-update" id="admin-update" style="display: none;">Update</button>
        </div>
        </div>

        </form>
        </div>

                </div>
            </div>

    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>