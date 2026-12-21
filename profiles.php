
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>
        Acsys - Profile
    </title>
    <?php
        include("partials/header.php");
        include "partials/cprofile/cprofile.php";
    ?>

    <link rel="stylesheet" href="resources/styles/profiles/profiles.css"/>
    <script src="resources/scripts/profiles/profiles.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

    <div class="main-cont">
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Profiles
                </span>
            </div>
        </div>

        <div class="content-cont">
        <div class="clientprofile-cont">
        
        <!-- CLIENT PROFILE HEADER -->
      
        <form action="profiles.php" method="POST" enctype="multipart/form-data" id="CProfileForm">
        <div class="clientinfo-content">
    <!-- Client ID -->
    <div class="clientprof-id">
    <p>Client ID: <?= htmlspecialchars($userData['ClientID'] ?? 'N/A') ?>
    </div>

    <!-- Client Avatar & Taxpayer Info -->
    <div class="clientsideinfo-leftsec">
                <div class="clientside-avatar">
                <label for="avatar-upload" class="avatar-label">
                <img id="avatar-preview" 
                src="<?= !empty($userData['clientpic']) ? htmlspecialchars($userData['clientpic']) : '/assets/bkeep-fill.png'; ?>" 
                alt="User Avatar" 
                class="user-avatar">

                </label>
                <input type="file" id="avatar-upload" name="avatar-upload" accept="image/*" style="display: none;" disabled> 
                <div class="client-info-item client-tin-info">
                    <label>Taxpayer Identification Number</label>
                    <input type="text" name="clienttin" id="clienttin" class="client-tins" value="<?= htmlspecialchars($userData['TIN'] ?? 'N/A') ?>" disabled>
                </div>
            </div>
    </div>

    <!-- Personal Information -->
    <div class="clientside-details">
        <h2 class="clientdetails-title">Personal Information</h2>
        <div class="clientside-info-item">
            <label>Last Name:</label>
            <input type="text" name="clientlname" id="clientlname" class="edit-input" value="<?= htmlspecialchars($userData['Lastname'] ?? '') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>First Name:</label>
            <input type="text" name="clientfname" id="clientfname" class="edit-input" value="<?= htmlspecialchars($userData['Firstname'] ?? '') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>Middle Name:</label>
            <input type="text" name="clientmname" id="clientmname" class="edit-input" value="<?= htmlspecialchars($userData['Middlename'] ?? '') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>Suffix:</label>
            <select class="edit-input" name="clsuffixes" id="clsuffixes" disabled>
                <option value="N/A"></option>
                <option value="Jr" <?= ($userData['suffix'] ?? '') == 'Jr' ? 'selected' : '' ?>>Jr</option>
                <option value="Sr" <?= ($userData['suffix'] ?? '') == 'Sr' ? 'selected' : '' ?>>Sr</option>
            </select>
        </select>
        </div>
        <div class="clientside-info-item">
            <label>Contact No:</label>
            <input type="text" name="clientcontact" id="clientcontact" class="edit-input" value="<?= htmlspecialchars($userData['Contact'] ?? '') ?>" disabled>
        </div>
        <div class="clientside-info-item email-item">
            <label>Email:</label>
            <div class="email-container">
            <input type="email" name="clienteml" id="clienteml" class="edit-input" value="<?= htmlspecialchars($userData['Email'] ?? '') ?>" disabled >
                <i class='bx bxs-check-circle' style="color: #4CA745;"></i>
            </div>
        </div>
        <div class="clientside-info-item">
            <label>Password:</label>
            <input type="password" name="clientpsw" id="clientpsw" class="edit-input password-field" placeholder="******" disabled>    
            <i class='bx bx-hide password-toggle'></i>
        </div>
    </div>

    <!-- Contract Details -->
    <div class="clientsideinfo-rightsec">
        <h2 class="clientcontract-title">Contract Details</h2>
        <div class="clientside-info-item">
            <label>Date Start:</label>
            <input type="date" name="clientds" id="clientds" class="edit-input" value="<?= htmlspecialchars($userData['DateStart'] ?? 'N/A') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>Date End:</label>
            <input type="date" name="clientde" id="clientde"class="edit-input" value="<?= htmlspecialchars($userData['DateEnd'] ?? 'N/A') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>Validity:</label>
            <input type="text" name="clientval"  id="clientval" class="edit-input" value="<?= htmlspecialchars($userData['Validity'] ?? 'N/A') ?>" disabled>
        </div>
        <div class="clientside-info-item">
            <label>File Upload:</label>
            <button type="button" name="clientprof-viewbtn" id="clientprof-viewbtn" class="clientprof-viewbtn" >View</button>
        </div>
    </div>

    <!-- Edit Button -->
    <div class="clientprof-editbtn">
        <button type="button" class="editbtn-clients" id="editbtn-clients" name="editbtn-clients">Edit</button>
        <button type="submit" class="update-clientsbtn" id="update-clientsbtn" name="update-clientsbtn" hidden>Update</button>
        <button type="button" class="cancelbtn-clients" id="cancelbtn-clients" name="cancelbtns-clients" hidden>Cancel</button>
    </div>
</div>
    </form>
    
        <!-- Add Business Button & Business Profile -->
        <div class="clientprof-addbusiness-btn">
            <button class="addbusinessbtn-clientprof">
                <i class='bx bx-plus-circle'></i> Add Business
            </button>
        </div>
    
        <h3 class="sec-title">Business Profile</h3>

<?php if (!empty($businesses)) : ?>
    <?php foreach ($businesses as $userData) : ?>
        <div class="businessdata-container">
            <form method="POST" action="profiles.php">
            <input type="hidden" name="BusinessID" value="<?= $userData['BusinessID'] ?>">
            <input type="hidden" name="BclientID" value="<?= $userData['ClientID'] ?>">
                <div class="business-buttonhandler">
                    <button type="submit" class="busupdate-btn" name="busupdate-btn" id="busupdate-btn" style="display: none;">Update</button>
                    <button type="button" class="cancelbtns-clients" id="cancelbtns-clients" name="cancelbtns-clients" style="display: none;">Cancel</button>
                    <button type="button" class="round-btn editbus-btn" name="editbus-btn" id="editbus-btn"></button>
                    <button type="submit" class="round-btn deletebus-btn" name="deletebus-btn" id="deletebus-btn" ></button>
                </div>

                <div class="business-uppermiddle-section">
                    <label for="businessName">Business Name</label>
                    <div class="uppermiddle-input-container">
                        <input type="text" name="businessName" value="<?= htmlspecialchars($userData['BusinessName'] ?? 'N/A') ?>" disabled>
                    </div>
                </div>

                <div class="business-left-right">
                    <div class="business-left-section">
                        <label for="businessAddress">Business Address</label>
                        <div class="input-container">
                            <input type="text" name="businessAddress" value="<?= htmlspecialchars($userData['BranchAddress'] ?? 'N/A') ?>" disabled>
                        </div>

                        <label for="branchCode">Branch Code</label>
                        <div class="input-container">
                            <input type="text" name="branchCode" value="<?= htmlspecialchars($userData['BranchCode'] ?? 'N/A') ?>" disabled>
                        </div>
                    </div>

                    <div class="business-right-section">
                        <label for="category">Category</label>
                        <div class="input-container">
                            <select name="Category" disabled>
                                <option value="Micro Enterprises" <?= ($userData['Category'] ?? 'N/A') == 'Micro Enterprises' ? 'selected' : '' ?>>Micro Enterprises</option>
                                <option value="Small Enterprises" <?= ($userData['Category'] ?? 'N/A') == 'Small Enterprises' ? 'selected' : '' ?>>Small Enterprises</option>
                                <option value="Medium Enterprises" <?= ($userData['Category'] ?? 'N/A') == 'Medium Enterprises' ? 'selected' : '' ?>>Medium Enterprises</option>
                            </select>
                        </div>

                        <label for="tin">TIN</label>
                        <div class="input-container">
                            <input type="text" name="BusinessTIN" value="<?= htmlspecialchars($userData['BusinessTIN'] ?? '') ?>" disabled>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

  </div>
        </div>
    </div>

    <!-- Add Business Modals-->

    <div id="addBusModal" class="addbus-modal">
    <div class="addbus-modal-content">
    <span class="addbus-close" onclick="closeModal()">&times;</span>
        <h2>Add Business</h2>
        <form id="addBusForm" method="POST" action="profiles.php">
            <input type="hidden" name="busclientid" value="<?= htmlspecialchars($userData['ClientID']) ?>">

            <label for="Busname">Business Name:</label>
            <input type="text" id="Busname" name="Busname">

            <label for="Busadd">Business Address:</label>
            <input type="text" id="Busadd" name="Busadd" >

            <label for="Busbcode">Branch Code:</label>
            <input type="text" id="Busbcode" name="Busbcode">

            <label for="Buscat">Category:</label>
            <select id="Buscat" name="Buscat">
                <option value="Micro Enterprises">Micro Enterprises</option>
                <option value="Small Enterprises">Small Enterprises</option>
                <option value="Medium Enterprises">Medium Enterprises</option>
            </select>

            <label for="BustinSelector">Business Tin: <label>
            <select id="BustinSelector" name="BustinSelector">
                <option value="N/A">Select</option>
                <option value="NON-VAT-REG-TIN">NON-VAT-REG-TIN</option>
                <option value="VAT-REG-TIN">VAT-REG-TIN</option>
            </select>

            <div id="bustinField" style="display: none;">
                <input type="text" id="Bustin" name="Bustin">
            </div>

            <button type="submit" name="addbus-btn" id="addbus-btn">Add Business</button>
        </form>
    </div>
</div>

<script>

//Enable and Show Input Fields and Selection Box



</script>
    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>