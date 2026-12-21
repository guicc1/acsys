<?php
    include(__DIR__ . "../../conn.php");

    $backupquery = "SELECT backupid, bfilenames, backupdate FROM backups ORDER BY backupid ASC";
    $backupresult = mysqli_query($conn, $backupquery);

    clearstatcache();
?>

<div class="settings">
        <div class="backup set">
        <button id="backupBtn">Back-up Data</button>
        <button id="retrieveBtn">Retrieve Data</button>
        </div> 

    <div class="backup-container">
    <div class="backup-wrapper">
    <table class="backup-table">
    <thead>
        <tr>
            <th>Backup ID</th>
            <th>Filename</th>
            <th>Backup Date</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($backupresult && mysqli_num_rows($backupresult) > 0) {
            while ($row = mysqli_fetch_assoc($backupresult)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['backupid']) . "</td>";
                echo "<td>" . htmlspecialchars($row['bfilenames']) . "</td>";
                echo "<td>" . htmlspecialchars($row['backupdate']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No backup records found.</td></tr>";
        }
        ?>
    </tbody>
</table>
    </div>
    </div>
</div>