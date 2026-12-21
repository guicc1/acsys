<?php
include("partials/bkeepadm/adminbkp.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Admin - Bookkeepers
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/bkeep/bkeep.css"/>
    <script src="resources/scripts/bkeep/bkeep.js"></script>
</head>
<body>


    <div class="main-cont">
    <?php
        include("partials/nav.php");
    ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Bookkeepers
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont">
        <div class="content">

            <div class="bookinfo-container">
                <form action="bkeep.php" method="POST" id="BkeepForm">
                    <div class="Book-Title">
                        <h2>Bookkeeper Information</h2>
                    </div>
                    <div class="input-box">
                        <input type="hidden" name="bkeep_id" id="bkeep_id" > 
                        <input type="hidden" name="bclient_id" id="bclient_id" > 
                        <label for="bookkeeper-name">Name:</label>
                        <input type="text" id="bookkeeper-name" name="bookkeeper_name" placeholder="Client Bookkeeper" disabled>
                    </div>
                    <div class="input-box">
                        <label for="bkeeper_email">Email:</label>
                        <input type="text" id="bkeeper_email" name="bkeeper_email" placeholder="juan@gmail.com" disabled>
                        <input type="hidden" id="bkeeper_email_hidden" name="bkeeper_email_hidden">
                    </div>
                    <!-- <div class="input-box">
                        <label for="password">Password:</label>
                        <span id="bkeep-passfield">
                            <input type="password" id="bkeeper-password" name="bkeeper-password" placeholder="Generated automatically" readonly>
                            <img src="/admin/assets/see.png" id="see">
                        </span>
                        <input type="hidden" id="bkeeper_pass_hidden" name="bkeeper_pass_hidden">
                    </div> -->
                    <div class="button-container">
                        <button type="submit" class="disable" name="disable" id="disable">Disable</button>
                        <input type="hidden" id="is_verified" name="is_verified" value="0">
    
                    </div>
                </form>
            </div>
<div class="addlink-table-container">
<a href="" class="add-link" id="disabled-acc-bkeep">View Disabled Accounts</a>
<div class="table-container"> 
    <div class="table-wrapper">
        <div class="client-tables">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>No. of Bookkeepers</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($bkeepcountresult->num_rows > 0) {
                        while ($row = $bkeepcountresult->fetch_assoc()) {
                            echo "<tr class='clickable-row-client' data-clientid='{$row['ClientID']}'>
                                    <td>{$row['ClientFullName']}</td>
                                    <td>{$row['TotalBookkeepers']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>No clients found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>


<div class="search-form-container">
    <!-- Search Bar Container -->
        <input type="text" class="search-bar-bkeeps" placeholder="Search Bookkeeper">
    <!-- Form Container -->
    <div class="form-container">
    <div class="table-wrapper">
        <div class="bkeeper-tables">
            <table>
                <thead>
                    <tr>
                        <th>Bookkeeper</th>
                        <th>Status</th>
                    </tr>
                </thead>    
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($bkeeper = $result->fetch_assoc()): ?>
                            <tr class="clickable-row-bkeeper" 
                                data-id="<?= htmlspecialchars($bkeeper['UserID'], ENT_QUOTES) ?>" 
                                data-name="<?= htmlspecialchars($bkeeper['Bkeepname'], ENT_QUOTES) ?>" 
                                data-email="<?= htmlspecialchars($bkeeper['Bkeepemail'], ENT_QUOTES) ?>"    
                                data-status="<?= htmlspecialchars($bkeeper['BkpStat'], ENT_QUOTES) ?>"
                                data-client-id="<?= htmlspecialchars($bkeeper['ClientID'], ENT_QUOTES) ?>" 
                                data-business-id="<?= htmlspecialchars($bkeeper['BusinessID'] ?? '', ENT_QUOTES) ?>"> 
                                <td><?= htmlspecialchars($bkeeper['Bkeepname']) ?></td> 
                                <td><?= htmlspecialchars($bkeeper['BkpStat']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2">No bookkeepers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>





<div class="content">
<div class="bookinfos-container">
    <form action="/admin/partials/bkeepadm/adminasgn.php" method="POST" id="BusinessForm">
        <div class="Book-Title">
            <h2>Assign Business</h2>
            <button type="submit" class="savebtn" name="bkeepsave"  id="bkeepsave">Save</button>
        </div>

        <div class="select-box">
    <input type="hidden" name="bkeep-business" id="bkeep-business">
    <input type="hidden" name="bkeeperids" id="bkeeperids">
    <input type="hidden" name="bclientids" id="bclientids">

    <label for="business-names">Business:</label>
    <select name="business-names" id="business-names" onchange="updateBusinessInfo()">
    <option value="">Choose Business</option>
    </select>
    </div>

        <div class="select-box">
            <label for="business-branches">Branch:</label>
            <select name="business-branches" id="business-branches">
                <option value="">Choose Branch</option>
                <!-- Branch options will be dynamically populated here -->
            </select>
        </div>

    </form>
</div>
<div class="tablers-containers">
<div class="business-table-wrapper">
<div class="bkeeper-tables">
                <table>
            <thead>
                <tr>
                    <th>BookKeeper</th>
                    <th>Business</th>
                    <th>Branch</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($bkeepresult->num_rows > 0) {
                while ($row = $bkeepresult->fetch_assoc()) {
                    if (!empty($row['BusinessID'])) { // Ensure BusinessID is not empty
                        echo "<tr class='clickable-row-bkeeper' 
                                data-id='" . htmlspecialchars($row['UserID'], ENT_QUOTES) . "' 
                                data-name='" . htmlspecialchars($row['Bkeepname'], ENT_QUOTES) . "' 
                                data-email='" . htmlspecialchars($row['Bkeepemail'] ?? '', ENT_QUOTES) . "' 
                                data-status='" . htmlspecialchars($row['BkpStat'] ?? '', ENT_QUOTES) . "' 
                                data-business-id='" . htmlspecialchars($row['BusinessID'] ?? '', ENT_QUOTES) . "'> 
                            <td>" . htmlspecialchars($row['Bkeepname']) . "</td>
                            <td>" . htmlspecialchars($row['BusinessName']) . "</td>
                            <td>" . htmlspecialchars($row['BranchAddress']) . "</td>
                            <td>
                                <form method='POST' action='/admin/bkeep.php'>
                                    <input type='hidden' name='users_id' value='" . htmlspecialchars($row['UserID'], ENT_QUOTES) . "'>
                                    <button type='submit' class='busnbtn-delete' name='busnbtn-delete'></button>
                                </form>
                            </td>
                            </tr>";
                                    }
                                }
                            } else {
                                echo "<tr class='no-data'><td colspan='4'>No bookkeepers found</td></tr>";
                            }
                    ?>
            </tbody>
        </table>
    </div>
    </div>
</div>
</div>
</div>

<div class="disable-modal-overlay" id="disabledAccountModal">
            <div class="disable-modal">
                <div class="disable-modal-header">
                    <span>Bookkeeper</span>
                    <button onclick="closeModal()">&times;</button>
                </div>
                <div class="disable-modal-content">
                <div class="search-filter-container">
                <select id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="Client">Client</option>
                    <option value="Admin">Admin</option>
                </select>
                <input type="text" id="disabled-search-input"  name="disabled-search-input" placeholder="Search by name or email">
    
            </div>
            <div class="table-wrapper">
            <div class="disabled-table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>BkpStat</th>
                                </tr>
                            </thead>
                            <tbody id="disableddatafilteration">
                            <?php
                                if ($result_disabled && $result_disabled->num_rows > 0) {
                                    while ($row = $result_disabled->fetch_assoc()) {
                                        echo "<tr class='clickable-rows' data-email='" . htmlspecialchars($row['Bkeepemail']) . "'>
                                                <td>" . htmlspecialchars($row['Bkeepname']) . "</td>
                                                <td>" . htmlspecialchars($row['Bkeepemail']) . "</td>
                                                <td>" . htmlspecialchars($row['BkpStat']) . "</td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No disabled users found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="disable-modal-footer">
                    <button type="submit" class="footerbtn accbtn-delete" name="accbtn-delete" id="accbtn-delete">Delete</button>
                    <button type="submit" class="footerbtn accbtn-enable" name="accbtn-enable" id="accbtn-enable">Enable</button>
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