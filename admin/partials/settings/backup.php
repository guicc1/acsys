<?php
include(__DIR__ . "../../conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['doBackup']) && $_POST['doBackup'] === 'true') {
    $backup_filename = "backup_" . date("Y-m-d_H-i-s") . ".sql";
    $backup_dir = __DIR__ . "/backups/";
    $backup_path = $backup_dir . $backup_filename;

    if (!is_dir($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }

    $tables = [];
    $result = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    $sqlScript = "";

    // Backup each table
    foreach ($tables as $table) {
        // Get CREATE TABLE statement
        $result = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
        $row = mysqli_fetch_row($result);
        $sqlScript .= "\n\n" . $row[1] . ";\n\n";  // Adding the CREATE TABLE query

        // Get table data
        $result = mysqli_query($conn, "SELECT * FROM `$table`");
        while ($row = mysqli_fetch_assoc($result)) {
            $columns = array_keys($row);
            $values = array_map(function ($v) use ($conn) {
                return "'" . mysqli_real_escape_string($conn, $v) . "'";
            }, array_values($row));

            // Generate INSERT ON DUPLICATE KEY UPDATE to ensure existing rows are updated
            $sqlScript .= "INSERT INTO `$table` (" . implode(", ", $columns) . ") VALUES(" . implode(", ", $values) . ")
                            ON DUPLICATE KEY UPDATE " . implode(", ", array_map(function($col) {
                                return "`$col` = VALUES(`$col`)";
                            }, $columns)) . ";\n";
        }
    }

    // Write the backup script to file
    if (file_put_contents($backup_path, $sqlScript) !== false) {
        // Optional: log into backups table
        $stmt = $conn->prepare("INSERT INTO backups (bfilenames) VALUES (?)");
        $stmt->bind_param("s", $backup_filename);
        $stmt->execute();
        $stmt->close();

        echo json_encode([
            "status" => "4",
            "message" => "Backup successful! File saved as: $backup_filename"
        ]);
    } else {
        echo json_encode([
            "status" => "2",
            "message" => "Failed to write backup file."
        ]);
    }
}
?>
