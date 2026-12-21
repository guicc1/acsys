<?php
session_start();

include "../partials/conn.php";

include "../admin/partials/actlog/actlogf.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Activity Logs</title>
    <?php include("partials/header.php"); ?>

    <link rel="stylesheet" href="resources/styles/actlogs/actlogs.css"/>
    <script src="resources/scripts/actlogs/actlogs.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        
/* Filter button styling */
.filter-button {
    display: inline-block;
    padding: 8px 16px;
    background-color: #f0f0f0;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    color: #333;
    margin-left: 10px;
}

.filter-button:hover {
    background-color: #e0e0e0;
}

/* Row selection styling */
.clickable-row {
    cursor: pointer;
}

.clickable-row:hover {
    background-color: #f5f5f5;
}

.clickable-row.selected {
    background-color: #e6f2ff;
}

/* Archive and Unarchive buttons */
.actarchivebtn, .actunarchivebtn {
    background-color: #ff9800;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
}

.actarchivebtn:hover, .actunarchivebtn:hover {
    background-color: #e68a00;
}

/* Archive Modal */
.archive-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
}

.archive-modal-content {
    background-color: white;
    margin: 15% auto;
    padding: 20px;
    border-radius: 5px;
    width: 400px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.archive-modal-buttons {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
    gap: 10px;
}

.archive-modal-buttons button {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.archive-modal-buttons button:first-child {
    background-color: #f0f0f0;
}

.archive-modal-buttons button:last-child {
    background-color: #ff9800;
    color: white;
}
    </style>
</head>
<body>
    
    <div class="admin-activitylogs-cont">

        <!-- ACTIVITY LOGS HEADER -->
        <div class="main-cont">
    <?php include("partials/nav.php"); ?>

            <div class="title-cont">
                <div class="page-title">
                    <span id="title">Activity Logs <?php echo $isArchiveView ? '- Archives' : ''; ?></span>
                    <span>
                    
                    </span>
                </div>
            </div>

            <div class="content-cont">
                <!-- FILTERS & SEARCH BAR -->
                <div class="activitylogs-filter-container">
                    <div class="activitylogs-filter-left">
                        <button onclick="sortTable(4)">Sort by Date</button>
                        <button onclick="sortTable(1)">Sort by Location</button>
                        <?php if ($isArchiveView): ?>
                            <a href="actlogs.php" class="filter-button">Show Active Logs</a>
                        <?php else: ?>
                            <a href="actlogs.php?view=archived" class="filter-button">Show Archives</a>
                        <?php endif; ?>
                    </div>

                    <div class="admin-activitylog-searchbar">
                        <input type="text" name="actlogs-search" id="actlogs-search" placeholder="Search...">
                        <i class='bx bx-search'></i>
                    </div>
                </div>

                <!-- TABLE -->
                <div class="adminactivity-table-container">
                    <table class="activitilogs-table" id="activityLogsTable">
                        <thead>
                            <tr>
                                <th>UsersID</th>
                                <th>Location</th>
                                <th>Action</th>
                                <th>Changes</th>
                                <th>Date</th>
                            </tr>
                        </thead>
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
                                            data-location='" . htmlspecialchars($row['Location']) . "' 
                                            data-action='" . htmlspecialchars($row['Action']) . "' 
                                            data-changes='" . htmlspecialchars($row['Changes']) . "' 
                                            data-date='" . htmlspecialchars($date->format('m-d-Y h:i:s A')) . "'
                                            data-status='" . htmlspecialchars($row['status']) . "'>
                                            
                                            <td>" . htmlspecialchars($row['UsersID']) . "</td>
                                            <td>" . htmlspecialchars($row['Location']) . "</td>
                                            <td>" . htmlspecialchars($row['Action']) . "</td>
                                            <td>" . htmlspecialchars($row['Changes']) . "</td>
                                            <td>" . htmlspecialchars($date->format('m-d-Y h:i:s A')) . "</td> 
                                        </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>No activity logs found</td></tr>";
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
                        <?php if ($isArchiveView): ?>
                            <button type="button" class="actunarchivebtn" name="actunarchivebtn" id="actunarchivebtn">Unarchive</button>
                        <?php else: ?>
                            <button type="button" class="actarchivebtn" name="actarchivebtn" id="actarchivebtn">Archive</button>
                        <?php endif; ?>
                    </div>
                </div>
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
                        <p name="Editorname" id="Editorname">Name: John Doe</p>
                        <p name="Editoremail" id="Editoremail">Email: john.doe@gmail.com</p>
                        <p name="Editorrole" id="Editorrole">Role: Client</p>
                    </div>

                    <!-- Right Section -->
                    <div class="actlogs-modal-section">
                        <h4>Changes Made</h4>
                        <p name="Editoract" id="Editoract">Action: <span style="color: black;">Changes Address, Name</span></p>
                        <p name="Editloc" id="Editloc">Location: Profile</p>
                        <p name="Editdate" id="Editdate">Date: November 9, 2024</p>
                        <p name="Edittime" id="Edittime">Time: 4:04 AM</p>
                    </div>
                </div>

                <!-- Changes Details -->
                <div class="actlogs-modal-changes">
                    <h4>Changes</h4>
                    <p name="changesmade" id="changesmade">#7 Artillery Rd. Holy Spirit, Guillmert Serrano</p>
                </div>
            </div>
        </div>

        <!-- Archive Confirmation Modal -->
        <div class="archive-modal" id="archiveModal" style="display: none;">
            <div class="archive-modal-content">
                <h3>Confirm Archive</h3>
                <p>Are you sure you want to archive this activity log?</p>
                <form method="post" id="archiveForm">
                    <input type="hidden" name="log_id" id="archive_log_id">
                    <input type="hidden" name="archive_log" value="1">
                    <div class="archive-modal-buttons">
                        <button type="button" onclick="closeArchiveModal()">Cancel</button>
                        <button type="submit">Archive</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Unarchive Confirmation Modal -->
        <div class="archive-modal" id="unarchiveModal" style="display: none;">
            <div class="archive-modal-content">
                <h3>Confirm Unarchive</h3>
                <p>Are you sure you want to restore this activity log?</p>
                <form method="post" id="unarchiveForm">
                    <input type="hidden" name="log_id" id="unarchive_log_id">
                    <input type="hidden" name="unarchive_log" value="1">
                    <div class="archive-modal-buttons">
                        <button type="button" onclick="closeUnarchiveModal()">Cancel</button>
                        <button type="submit">Restore</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include("partials/footer.php"); ?>

    <script>
        // Existing script content would be here

        // Add JavaScript functions for archive/unarchive
        document.addEventListener('DOMContentLoaded', function() {
            // Archive button click handler
            const archiveBtn = document.getElementById('actarchivebtn');
            if (archiveBtn) {
                archiveBtn.addEventListener('click', function() {
                    const selectedRow = document.querySelector('tr.selected');
                    if (selectedRow) {
                        const logId = selectedRow.getAttribute('data-logid');
                        document.getElementById('archive_log_id').value = logId;
                        document.getElementById('archiveModal').style.display = 'block';
                    } else {
                        alert('Please select a log to archive.');
                    }
                });
            }

            // Unarchive button click handler
            const unarchiveBtn = document.getElementById('actunarchivebtn');
            if (unarchiveBtn) {
                unarchiveBtn.addEventListener('click', function() {
                    const selectedRow = document.querySelector('tr.selected');
                    if (selectedRow) {
                        const logId = selectedRow.getAttribute('data-logid');
                        document.getElementById('unarchive_log_id').value = logId;
                        document.getElementById('unarchiveModal').style.display = 'block';
                    } else {
                        alert('Please select a log to unarchive.');
                    }
                });
            }

            // Row selection 
            const tableRows = document.querySelectorAll('.clickable-row');
            tableRows.forEach(row => {
                row.addEventListener('click', function() {
                    // Remove selected class from all rows
                    tableRows.forEach(r => r.classList.remove('selected'));
                    // Add selected class to clicked row
                    this.classList.add('selected');
                });
            });
        });

        // Close modals
        function closeArchiveModal() {
            document.getElementById('archiveModal').style.display = 'none';
        }

        function closeUnarchiveModal() {
            document.getElementById('unarchiveModal').style.display = 'none';
        }
    </script>