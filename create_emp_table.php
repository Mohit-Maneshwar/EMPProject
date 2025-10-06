<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS emp (
    empNo VARCHAR(20) PRIMARY KEY,
    empName VARCHAR(200) NOT NULL,
    deptCode VARCHAR(20) NOT NULL,
    desigCode VARCHAR(20) NOT NULL,
    stateCode VARCHAR(20) NOT NULL,
    cityCode VARCHAR(20) NOT NULL,
    locationCode VARCHAR(20) NOT NULL,
    address TEXT,
    mobileNo VARCHAR(50),
    emailID VARCHAR(150),
    dob DATE,
    doj DATE,
    basicSalary DECIMAL(12,2),
    retirementDate DATE,
    CONSTRAINT fk_emp_dept FOREIGN KEY (deptCode) REFERENCES department(deptCode) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_emp_desig FOREIGN KEY (desigCode) REFERENCES designation(desigCode) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_emp_state FOREIGN KEY (stateCode) REFERENCES state1(stateCode) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_emp_city FOREIGN KEY (cityCode) REFERENCES city(cityCode) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_emp_location FOREIGN KEY (locationCode) REFERENCES location1(locationCode) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "emp table created or already exists.<br>";
} else {
    echo "Error creating emp table: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
