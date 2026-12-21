<?php
    $server = "localhost";

    // $username = "root";
    // $password = "";
    // $database = "acsys";

    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn){
        die("Error". mysqli_connect_error());
    }else{
        
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
?>
