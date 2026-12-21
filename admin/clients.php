<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acsys - Clients</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <?php
        include("partials/header.php");
        include("partials/clients/clientsf.php")
    ?>
    <link rel="stylesheet" href="resources/styles/clients/clients.css"/>
    <script src="resources/scripts/clients/clients.js"></script>
    
    
</head>
<body>

    <!-- ADD BUSINESS MODAL -->
    <div class="addbusiness-modal-overlay-clients" style="display: none; opacity: 0;">
        <form action="partials/clients/clientsf.php" method="POST">
            <div class="addbusiness-cont-modal">
                <div class="client-id-section">
                    <input type="hidden" id="client-ids" name="client-ids" value="0001">
                </div>
                
                <!-- Left Content -->
                <div class="left-content">
                    <label for="business-name">Business Name:</label>
                    <input type="text" id="add-business-name" name="add-business-name" placeholder="Enter Business Name"> 

                    <label for="business-address">Business Address:</label>
                    <input type="text" name="add-business-address" id="add-business-address" placeholder="Enter Business Address">

                    <label for="branch-code">Branch Code:</label>
                    <input type="text" name="add-branch-code" id="add-branch-code" placeholder="Enter Branch Code">
                </div>

                <!-- Right Content -->
                <div class="right-content">
                    <!-- Add Button (Top Right) -->
                    <button class="addbusiness-btn" name="add-business" id="add-business">Add</button>

                    <!-- Category Dropdown -->
                    <label for="addbusiness-category">Category:</label>
                    <select name="addbusiness-category" id="addbusiness-category">
                        <option value="Micro Enterprises">Micro Enterprises</option>
                        <option value="Small Enterprises">Small Enterprises</option>
                        <option value="Medium Enterprises">Medium Enterprises</option>
                    </select>

                    <!-- TIN Dropdown -->
                    <label for="addbusiness-tin">TIN:</label>
                    <select name="addbusiness-tin" id="addbusiness-tin">
                        <option value="nonvat">NON-VAT REG TIN</option>
                        <option value="vat">VAT REG TIN</option>
                    </select>
                    <div id="tin-input-container" style="display: none;">
                        <input type="text" name="addbusiness-tin-value" id="addbusiness-tin-value" placeholder="Enter TIN">
                    </div>
                </div>
            </div>
        </form>
    </div>

<div class="main-cont">
<?php
        include("partials/nav.php");
    ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                   Clients
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="client-headers">

<div class="client-header-rights">
    <div class="searchbar">
        <input type="text" placeholder="Search..." name="client-search" id="client-search">
        <i class='bx bx-search'></i>
    </div>
</div>
</div>
    <div class="client-container">
        <h2>Clients List</h2>
        <div class="client-table-container">
        <table class="client-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Business</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="clients-data-filteration">
                <?php while ($row = $clientresult->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['ClientID']); ?></td>
                    <td><?php echo htmlspecialchars($row['Fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                    <td><?php echo htmlspecialchars($row['BusinessName']); ?></td>
                    <td><button class="client-showbtn" name="client-showbtn" id="client-showbtn"  onclick="openModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">View</button></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        </div>
    </div>

        <div id="modal" class="modal">
        <div class="modal-content">
        <form action="partials/clients/clientsf.php" method="POST">
            <div class="modal-header">
                <div class="button-container">
                <button type="submit" id="client-disablebtn" name="client-disablebtn">Disable</button>
                    <button type="button" id="edit-btn" onclick="enableEdit()">Edit</button>
                    
                    <button type="submit" id="update-btn" name="update-btn" style="display: none;">Update</button>
                    <button type="button" id="cancel-btn" style="display: none;" onclick="cancelEdit()">Cancel</button>
                </div>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
                <input type="hidden" name="clientsID" id="clientsID">
                <input type="hidden" name="bussID" id="bussID">
                <!-- First Row with Three Columns -->
                <div class = "client-details-row">
                <div class="modal-row">
                    <div class="client-avatar">
                    <img id="client-avatar-img" src="" alt="Client Avatar">
                        <div class="info-item tin-info">
                            <label>Tax ID:</label> 
                            <input type="text" name="modal-prof-tin" id="modal-prof-tin">
                        </div>
                    </div>
                    <div class="client-information-cont">
                        <h2>Client Details</h2>
                        <p><strong>Firstname:</strong> <span id="modal-firstname"></span></p>
                        <p><strong>Middlename:</strong> <span id="modal-middlename"></span></p>
                        <p><strong>Lastname:</strong> <span id="modal-lastname"></span></p>
                        <p><strong>Suffix:</strong> <span id="modal-suffix"></span></p>
                        <p><strong>Contact:</strong> <span id="modal-contact"></span></p>
                        <p><strong>Email:</strong> <span id="modal-email"></span></p>
                    </div>
                    <div class="profile-info-cont">
                        <h2>Contract Details</h2>
                        <p><strong>Date Start:</strong> <input type="date" name="dateStart" id="modal-dateStart"></p>
                        <p><strong>Date End:</strong> <input type="date" name="dateEnd" id="modal-dateEnd" readonly></p>
                        <input type="hidden" name="hiddenmodaldateEnd" id="hidden-modal-dateEnd">
                        <p><strong>Validity:</strong> <input type="text" name="validity" id="modal-validity"></p>
                    </div>
                </div>
                </div> 
                
                <!-- Business Info and Add Business Side by Side -->
                <div class="modal-row">
                    <div class="business-details-row">
                    <div class="business-info-cont">
                    <h2>Business Details</h2>
                        <p><strong>Business Name:</strong> <input type="text" name="businessName" id="modal-businessName"></p>
                        <p><strong>Branch Address:</strong> <input type="text" name="branchAddress" id="modal-branchAddress"></p>
                        <p><strong>Category:</strong> <select name="modal-category" id="modal-category">
                            <option value="Micro Enterprises">Micro Enterprises</option>
                            <option value="Small Enterprises">Small Enterprises</option>
                            <option value="Medium Enterprises">Medium Enterprises</option>
                        </select></p>
                        <p><strong>Branch Code:</strong> <input type="text" name="branchCode" id="modal-branchCode"></p>
                        <p><strong>Business TIN:</strong> <input type="text" name="businessTIN" id="modal-businessTIN"></p>
                    </div>
                    </div>
                    <div class="addbus-info-cont">
                        <button type="button" class="addbusiness-btn" id="addbusiness-btn" name="addbusiness-btn">
                        <i class='bx bx-plus-circle' id="addbusinessbtn"></i> Add Business</button>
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

<style>
    div.main-cont{
        display: grid;
        grid-template-rows: auto auto 1fr;
    }

    div.nav-cont.open {
        grid-row: 1 / 4;
    }
</style>