<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!--BOXICONS-->
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>



    <title>
        Acsys - Reports
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/reports/reports.css"/>
    <script src="resources/scripts/reports/reports.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

<div class="main-cont">
    <div class="title-cont">
        <div class="page-title">
            <span id="title">Financial Reports</span>
        </div>
    </div>

    <div class="content-cont">
        <div class="grid">
            <!-- Left Side: Form + Buttons -->
            <div class="left-section">
                <!-- Form Container -->
                <div class="container">
                    <div class="space-y-4">
                    <div class="relative">
                        <select id="clientSelect" class="select" onchange="loadBusinesses()" style="display: none;">
                            
                            <?php
                               $loggedInUser = $_SESSION['ClientID']; // Siguraduhin na ito ay naka-set sa login process

                               $select = "SELECT * FROM `accounts` WHERE `ClientID` = '$loggedInUser'";
                               $result = mysqli_query($conn, $select);
                               
                               if ($result) {
                                   while ($row = mysqli_fetch_assoc($result)) {
                                       $clientID = $row["ClientID"];
                                       $name = $row["Lastname"] . ", " . $row["Firstname"] . " " . ($row["Middlename"] ? $row["Middlename"][0] . "." : "");
                                       echo "<option value='$clientID'>$clientID - $name</option>";
                                   }
                               }
                            ?>
                        </select>
                    </div>

                    <!-- Business Dropdown -->
                    <div class="relative">
                    <select id="businessSelect" class="select" onchange="updateBusinessTitle()">
                        <option value="">Select Business</option>
                    </select>
                    </div>
                    <div class="relative">
                        <input type="month" class="input" id="monthPicker" onchange="updateBusinessTitle()" placeholder="MONTH - YEAR">
                        <i class="fas fa-calendar-alt calendar-icon"></i>
                    </div>



                    </div>
                </div>

                <!-- Buttons Container -->
                <div class="containerbutton">
                    <div class="space-y-2">
                        <button class="report-button">Balance Sheet</button>
                        <button class="report-button">Statement of Cash Flow</button>
                        <button class="report-button">Income Statement</button>
                        <button class="report-button">Statement of Changes in Equity</button>
                        <button class="report-button">General Journal</button>
                        <button class="report-button">General Ledger</button>
                    </div>
                </div>
            </div>

            <!-- Right Side: Report Viewer (Full Width & Height) -->
            <div class="report-viewer">
                <div class="report-box">
                    <p>Select a Client to View Reports</p>
                </div>
                
                <div class="action-buttons">
                    <button class="download-button">Download</button>
                    <button class="print-button">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>