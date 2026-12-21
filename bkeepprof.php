<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--BOXICONS-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>
        Bookkeeper - Profile
    </title>
    <?php
        include("partials/header.php");

        include "../acsys/partials/bprofile/bprofile.php";

    ?>

    <link rel="stylesheet" href="resources/styles/bkeepprof/bkeepprof.css"/>
    <script src="resources/scripts/bkeepprof/bkeepprof.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

    <div class="main-cont">
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Profile
                </span>
            </div>
        </div>

        <div class="content-cont">

    <!-- Top Section: Bookkeeper & Client Info -->
    <div class="bkeeper-container">

        <!-- Left Panel: Bookkeeper Info -->
    <div class="bkeeper-prof-left">
        <form action = "bkeepprof.php" method="POST" id="BprofForm">
        <div class="bkeeper-prof-header">
            <p class="bkeeper-prof-ID">Bookkeeper ID: <?php echo htmlspecialchars($BkeepID); ?></p>
            <div class="bkeeper-prof-buttonact">
            <button type="button" class="bkeeper-editbtn" name="bkeeper-editbtn" id="bkeeper-editbtn">Edit</button>
            <button type="submit" class="bkeeper-updtbtn" name="bkeeper-updtbtn" id="bkeeper-updtbtn"  style="display: none;">Update</button>
            <button type="button" class="bkeeper-cancelbtn" name="bkeeper-cancelbtn"  id="bkeeper-cancelbtn" style="display: none;">Cancel</button>
            </div>
        </div>

        <h3 class="bkeeper-prof-title">Bookkeeper Information</h3>

        <div class="bkeeper-prof-info">
            <label>Full Name:</label>
            <input type="text" name="bkeeper-name" id="bkeeper-name" value="<?php echo $bkeep_name; ?>" disabled>
        </div>

        <div class="bkeeper-prof-info">
            <label>Email:</label>
            <div class="bkeeper-input-group">
                <input type="email" name="bkeeper-email" id="bkeeper-email" value="<?php echo $bkeep_email; ?>" disabled>
                <i class='bx bxs-check-circle' style="color: #4CA745;"></i>
            </div>
        </div>

        <div class="bkeeper-prof-info">
            <label>Password:</label>
            <div class="bkeeper-input-group">
                <input type="password" name="bkeeper-password" id="bkeeper-password" value="" disabled>
                <i class='bx bx-low-vision' onclick="togglePassword('bkeeper-password', this)"></i>
            </div>
        </div>

        <!-- Confirm Password (Hidden Initially) -->
        <div class="bkeeper-prof-info" id="confirm-password-container" style="display: none;">
            <label>Confirm Password:</label>
            <div class="bkeeper-input-group">
                <input type="password" id="bkeeper-confirm-password" name="bkeeper-confirm-password" value="" disabled>
                <i class='bx bx-low-vision' onclick="togglePassword('bkeeper-confirm-password', this)"></i>
            </div>
        </div>
        </form>
    </div>
  

        <!-- Right Panel: Client Info -->
        <div class="bkeeper-prof-right">
            <h3 class="bkeeper-right-title">Client Information</h3>

            <div class="bkeeper-prof-info">
                <label>Last Name:</label>
                <p><?php echo $client_lastname; ?></p>
            </div>

            <div class="bkeeper-prof-info">
                <label>First Name:</label>
                <p><?php echo $client_firstname; ?></p>
            </div>

            <div class="bkeeper-prof-info">
                <label>Middle Name:</label>
                <p><?php echo $client_middlename; ?></p>
            </div>

            <div class="bkeeper-prof-info">
                <label>Email:</label>
                <div class="bkeeper-input-group">
                <p><?php echo $client_email; ?>
                    <i class='bx bxs-check-circle'></i>
                </div>
            </div>

        </div>

    </div>

    <!-- Business Profile Section -->
    <h2>Business Profile</h2>

    <?php foreach ($businesses as $business) : ?>
    <div class="bkeeper-businesscont">
        <!-- Centered Business Name -->
        <div class="bkeeper-business-name">Business Name: <?php echo $business['BusinessName']; ?></div>

        <!-- Business Info: Left & Right Sections -->
        <div class="bkeeper-businessinfo">
            <div class="bkeeper-business-left">
                <label>Business Address:</label>
                <p><?php echo $business['BranchAddress']; ?></p>

                <label>Branch Code:</label>
                <p><?php echo $business['BranchCode']; ?></p>
            </div>
            <div class="bkeeper-business-right">
                <label>Category:</label>
                <p><?php echo $business['Category']; ?></p>

                <label>TIN:</label>
                <p><?php echo $business['BusinessTIN']; ?></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>

    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>