<?php
include "../acsys/partials/cactlogs/c_actlogs.php"
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Acsys - Activity Logs
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/actlogs/actlogs.css"/>
    <script src="resources/scripts/actlogs/actlogs.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

<!-- ACTIVITY LOGS HEADER -->
<div class="main-cont">
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Activity Logs
                </span>
            </div>
        </div>

<div class="content-cont">
<!-- FILTERS & SEARCH BAR -->
<div class="activitylogs-filter-container">
    <div class="activitylogs-filter-left">
    <button onclick="sortTable(4)">Sort by Date</button>
    <button onclick="sortTable(1)">Sort by Location</button>
    </div>

    <div class="admin-activitylog-searchbar">
        <input type="text" name="actlogs-search" id="actlogs-search" placeholder="Search...">
        <i class='bx bx-search'></i>
    </div>
</div>

<!-- TABLE -->
<div class="activitylogs-filter-container">
    <div class="activitylogs-filter-left">
       
    </div>
</div>


<div class="adminactivity-table-container">
            <table class="activitilogs-table" id="activityLogsTable">
                
                <thead>
                    <tr>
                        <th >UsersID</th>
                        <th >Location</th>
                        <th >Action</th>
                        <th >Changes</th>
                        <th >Date</th>
                    </tr>

                    </thead>
        </div>
        <tbody id="actlogs-data-filteration">
        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $date = new DateTime($row['Date'], new DateTimeZone('UTC'));
                    $date->setTimezone(new DateTimeZone('Asia/Manila'));

                    echo "<tr class='clickable-row' 
                            data-logid='" . htmlspecialchars($row['LogID']) . "' 
                            data-userid='" . htmlspecialchars($row['UsersID']) . "' 
                            data-fullname='" . htmlspecialchars($row['FullName']) . "' 
                            data-email='" . htmlspecialchars($row['Email']) . "' 
                            data-role='" . htmlspecialchars($row['user_role']) . "' 
                            data-brole='" . htmlspecialchars($row['Bkrole']) . "' 
                            data-bname='" . htmlspecialchars($row['Bkeepname']) . "' 
                            data-bemail='" . htmlspecialchars($row['Bkeepemail']) . "' 
                            data-location='" . htmlspecialchars($row['Location']) . "' 
                            data-action='" . htmlspecialchars($row['Action']) . "' 
                            data-changes='" . htmlspecialchars($row['Changes']) . "' 
                            data-date='" . htmlspecialchars($date->format('m-d-Y h:i:s A')) . "'>
                            
                            <td>" . htmlspecialchars($row['UsersID']) . "</td>
                            <td>" . htmlspecialchars($row['Location']) . "</td>
                            <td>" . htmlspecialchars($row['Action']) . "</td>
                            <td>" . htmlspecialchars($row['Changes']) . "</td>
                            <td>" . htmlspecialchars($date->format('m-d-Y h:i:s A')) . "</td> 
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No activity logs found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>


<!-- ACTION BUTTONS -->
<div class="activitylogBtn-right">
    <button class="viewbtn">View</button>

    <div class="right-buttons">
        <button type="button" class="printbtn" name="printbtn" id="printbtn">Print</button>
        <button type="button" class="actdeletebtn" name="actdeletebtn" id="actdeletebtn">Delete</button>
    </div>
</div>




<!-- Modal Overlay (Always Visible) -->
<div class="actlogs-modal-overlay">
        <div class="actlogs-modal-container">
            
            <!-- Header -->
            <div class="actlogs-modal-header">
                <h3>Changes Information</h3>
            </div>

            <!-- Body -->
            <div class="actlogs-modal-body">
                
                <!-- Left Section -->
                <div class="actlogs-modal-section">
                    <h4>Editor Information</h4>
                    <p name="Editoruser" id="Editoruser">User ID: 024</p>
                    <p name="Editorname" id="Editorname" >Name: John Doe</p>
                    <p name="Editoremail" id="Editoremail">Email: john.doe@gmail.com</p>
                    <p name="Editorrole" id="Editorrole">Role: Client</p>
                </div>

                <!-- Right Section -->
                <div class="actlogs-modal-section">
                    <h4>Changes Made</h4>
                    <p name="Editoract" id="Editoract">Action: <span style="color: black;">Changes Address, Name</span></p>
                    <p name="Editloc" id="Editloc">Location: Profile</p>
                    <p name="Editdate" id="Editdate" >Date: November 9, 2024</p>
                    <p name="Edittime" id="Edittime" >Time: 4:04 AM</p>
                </div>

            </div>

            <!-- Changes Details -->
            <div class="actlogs-modal-changes">
                <h4>Changes</h4>
                <p name="changesmade" id="changesmade">#7 Artillery Rd. Holy Spirit, Guillmert Serrano</p>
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