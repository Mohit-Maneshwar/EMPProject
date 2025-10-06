<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS city (
    stateCode VARCHAR(20) NOT NULL,
    cityCode VARCHAR(20) PRIMARY KEY,
    cityName VARCHAR(100) NOT NULL,
    CONSTRAINT fk_city_state FOREIGN KEY (stateCode) REFERENCES state1(stateCode) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "city table created or already exists.<br>";
} else {
    echo "Error creating city table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
