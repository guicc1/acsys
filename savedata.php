<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "../conn.php"; // Ensure correct path to your database connection file

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];

    // Prepare SQL statement using MySQLi
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $address);

    if ($stmt->execute()) {
        echo "Data saved successfully!";
    } else {
        echo "Error saving data: " . $conn->error;
    }

    $stmt->close();
}
?>