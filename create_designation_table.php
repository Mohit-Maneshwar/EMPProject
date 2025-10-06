<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS designation (
    desigCode VARCHAR(20) PRIMARY KEY,
    desigName VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "designation table created or already exists.<br>";
} else {
    echo "Error creating designation table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
