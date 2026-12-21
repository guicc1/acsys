<?php
include(__DIR__ . "../../conn.php");

$files = glob("backups/*.sql");

if (empty($files)) {
    echo json_encode(["status" => "error", "message" => "No backups found.", "hasBackup" => false]);
    exit();
}

usort($files, function($a, $b) {
    return filemtime($b) - filemtime($a);
});

$latest_backup_file = $files[0];
$sql = file_get_contents($latest_backup_file);

if (!$sql) {
    echo json_encode(["status" => "error", "message" => "Could not read backup file.", "hasBackup" => true]);
    exit();
}

// Split SQL by semicolons (statements)
$queries = array_filter(array_map('trim', explode(";\n", $sql)), function($q) {
    return stripos($q, "INSERT INTO") === 0 || stripos($q, "CREATE TABLE") === 0;
});

$success = true;
foreach ($queries as $query) {
    if (stripos($query, "CREATE TABLE") === 0) {
        // Skip CREATE TABLE statements to avoid modifying table structures
        continue;
    }

    // For each INSERT INTO, execute it
    if (!mysqli_query($conn, $query)) {
        $success = false;
        break;
    }
}

if ($success) {
    echo json_encode(["status" => "success", "message" => "Data restored successfully from $latest_backup_file", "hasBackup" => true]);
} else {
    echo json_encode(["status" => "error", "message" => "Data restoration failed. Check SQL INSERT queries for errors.", "hasBackup" => true]);
}
exit();
?>
