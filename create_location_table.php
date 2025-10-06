<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS location1 (
    locationCode VARCHAR(20) PRIMARY KEY,
    locationName VARCHAR(150) NOT NULL,
    stateCode VARCHAR(20) NOT NULL,
    cityCode VARCHAR(20) NOT NULL,
    CONSTRAINT fk_location_state FOREIGN KEY (stateCode) REFERENCES state1(stateCode) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_location_city FOREIGN KEY (cityCode) REFERENCES city(cityCode) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "location1 table created or already exists.<br>";
} else {
    echo "Error creating location1 table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
